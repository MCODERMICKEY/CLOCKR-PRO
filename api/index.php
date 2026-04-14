<?php
// ══════════════════════════════════════════
//  CLOCKR PRO — api/index.php
//  All API endpoints — fully corrected
// ══════════════════════════════════════════

// Turn off PHP's own error display so it never outputs HTML into our JSON
ini_set('display_errors', 0);
error_reporting(E_ALL);

// Start output buffering so any stray PHP warning/notice is captured, not sent
ob_start();

require_once dirname(__DIR__) . '/config.php';

startAppSession();

// Register a shutdown handler that catches fatal errors and returns JSON
register_shutdown_function(function () {
    $err = error_get_last();
    if ($err && in_array($err['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
        if (ob_get_level()) ob_clean();
        http_response_code(500);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['error' => 'PHP Fatal: ' . $err['message'] . ' in ' . $err['file'] . ':' . $err['line']]);
    }
});

$action = trim($_REQUEST['action'] ?? '');

try {

    switch ($action) {

    // ── SETUP CHECK ──────────────────────────────────────────────────
    case 'check_setup':
        jsonResponse(['setup_complete' => getSetting('setup_complete', '0') === '1']);

    case 'get_public_config':
    case 'public_config':
        $co = getSetting('company_name', '');
        $lg = getSetting('company_logo', '');
        jsonResponse([
            'setup_complete' => getSetting('setup_complete', '0') === '1',
            'company'        => $co,
            'logo'           => $lg,
            'company_name'   => $co,
            'company_logo'   => $lg,
        ]);

    // ── FIRST-RUN SETUP ──────────────────────────────────────────────
    case 'setup':
        $d       = json_decode(file_get_contents('php://input'), true) ?? [];
        $name    = trim($d['adminName']  ?? $d['admin_name']  ?? '');
        $pass    = trim($d['pass']       ?? $d['admin_pass'] ?? '');
        $company = trim($d['company']    ?? '');
        $ot      = (float)($d['ot'] ?? $d['overtime_hours'] ?? 8);
        $depts   = $d['depts']  ?? $d['departments'] ?? ['General','Sales','Operations','Warehouse'];
        $email   = trim($d['email']      ?? $d['admin_email'] ?? '');
        $ejsKey  = trim($d['ejsKey']     ?? $d['emailjs_key'] ?? '');
        $ejsSvc  = trim($d['ejsSvc']     ?? $d['emailjs_svc'] ?? '');
        $ejsTpl  = trim($d['ejsTpl']     ?? $d['emailjs_tpl'] ?? '');
        $sq      = $d['sq'] ?? $d['security_questions'] ?? [];  // questions plaintext
        $sa      = $d['sa'] ?? $d['security_answers']   ?? [];  // answers already hashed by JS djb2

        if (!$name || strlen($pass) < 4) {
            jsonResponse(['error' => 'Admin name and password (min 4 chars) are required'], 400);
        }

        // Hash password properly on server
        setSetting('admin_name',         $name);
        setSetting('admin_pass',         password_hash($pass, PASSWORD_DEFAULT));
        setSetting('company_name',       $company);
        setSetting('overtime_hours',     (string)$ot);
        setSetting('departments',        json_encode(array_values($depts)));
        setSetting('admin_email',        $email);
        setSetting('emailjs_key',        $ejsKey);
        setSetting('emailjs_svc',        $ejsSvc);
        setSetting('emailjs_tpl',        $ejsTpl);
        setSetting('security_questions', json_encode(array_values($sq)));
        setSetting('security_answers',   json_encode(array_values($sa)));
        setSetting('setup_complete',     '1');
        jsonResponse(['ok' => true]);

    // ── LOGIN ────────────────────────────────────────────────────────
    case 'login':
        $d    = json_decode(file_get_contents('php://input'), true) ?? [];
        $role = trim($d['role'] ?? '');
        $name = trim($d['name'] ?? '');
        $pass = $d['pass'] ?? '';

        if (!$name) {
            jsonResponse(['error' => 'Please enter your name.'], 400);
        }

        if ($role === 'admin') {
            $adminName = getSetting('admin_name');
            $adminHash = getSetting('admin_pass');

            if ($adminName === '' || $adminHash === '') {
                jsonResponse(['error' => 'Admin account not set up yet.'], 400);
            }
            if (strtolower($name) !== strtolower($adminName)) {
                jsonResponse(['error' => 'Admin name not recognised.'], 401);
            }
            if (!password_verify($pass, $adminHash)) {
                jsonResponse(['error' => 'Incorrect password. Please try again.'], 401);
            }
            $_SESSION['role'] = 'admin';
            $_SESSION['name'] = $adminName;
            jsonResponse(['ok' => true, 'role' => 'admin', 'name' => $adminName]);

        } else {
            // ── Worker login ─────────────────────────────────────────
            $pdo  = getDB();
            $stmt = $pdo->prepare('SELECT * FROM workers WHERE LOWER(name) = LOWER(?) LIMIT 1');
            $stmt->execute([$name]);
            $worker  = $stmt->fetch();
            $openReg = getSetting('open_registration', '1') === '1';

            // Block if registration is closed and worker is not in roster
            if (!$worker && !$openReg) {
                jsonResponse(['error' => 'Access denied. Please see the administrator or contact<br><strong>0500639478 / 0599230475</strong>.'], 403);
            }
            // Block disabled workers
            if ($worker && $worker['status'] === 'disabled') {
                jsonResponse(['error' => 'Access denied. Please see the administrator or contact<br><strong>0500639478 / 0599230475</strong>.'], 403);
            }

            // Face data sent from browser (may be a data:image base64 URI)
            $facePost = trim((string)($d['face_data'] ?? $d['faceData'] ?? ''));

            // If registered worker has a stored face, require a face capture to log in
            if ($worker && !empty($worker['face_data']) && strlen((string)$worker['face_data']) > 80) {
                if (strlen($facePost) < 80) {
                    jsonResponse(['error' => 'Please capture your face to verify identity.'], 400);
                }
            }

            // ── AUTO-REGISTER new worker (open registration path) ────
            // If the worker is NOT in the workers table yet, insert them now so
            // they appear immediately on the Admin Team dashboard.
            // If the worker sent a face photo at login, save that too (Face ID).
            $workerId      = 0;
            $storedFace    = '';
            $isNewWorker   = false;

            if (!$worker) {
                // Store the face image if provided
                if ($facePost !== '') {
                    $storedFace = clockr_store_image_data($facePost, 'faces', 'w');
                }
                // Determine default dept from POST or fallback to 'General'
                $dept = trim($d['dept'] ?? $d['department'] ?? 'General');

                // Insert the new worker record
                $ins = $pdo->prepare(
                    'INSERT INTO workers (name, role_title, dept, phone, email, face_data, status)
                     VALUES (?, ?, ?, ?, ?, ?, ?)'
                );
                $ins->execute([
                    $name,
                    '',          // role_title — blank; admin can edit later
                    $dept,
                    '',          // phone
                    '',          // email
                    $storedFace,
                    'active',
                ]);
                $workerId    = (int)$pdo->lastInsertId();
                $isNewWorker = true;

            } else {
                // Existing worker — if they sent a face photo and don't have one
                // stored yet, save it so Face ID works on future logins.
                $workerId   = (int)$worker['id'];
                $storedFace = (string)$worker['face_data'];

                if ($facePost !== '' && strlen($storedFace) < 80) {
                    $newFace = clockr_store_image_data($facePost, 'faces', 'w');
                    if ($newFace !== '') {
                        $pdo->prepare('UPDATE workers SET face_data=? WHERE id=?')
                            ->execute([$newFace, $workerId]);
                        $storedFace = $newFace;
                    }
                }
            }

            $_SESSION['role'] = 'worker';
            $_SESSION['name'] = $name;
            jsonResponse([
                'ok'          => true,
                'role'        => 'worker',
                'name'        => $name,
                'workerId'    => $workerId,
                'isNewWorker' => $isNewWorker,
                'faceData'    => $storedFace,
                // Alias for older front-end builds
                'face_data'   => $storedFace,
            ]);
        }

    // ── LOGOUT ───────────────────────────────────────────────────────
    case 'logout':
        $_SESSION = [];
        session_destroy();
        jsonResponse(['ok' => true]);

    // ── SESSION CHECK ────────────────────────────────────────────────
    case 'get_session':
        jsonResponse([
            'role' => $_SESSION['role'] ?? null,
            'name' => $_SESSION['name'] ?? null,
        ]);

    // ── WORKER FACE (public — used at login page) ─────────────────────
    case 'worker_face':
        $name = trim($_GET['name'] ?? '');
        if (!$name) { jsonResponse(['faceData' => '']); }
        $stmt = getDB()->prepare(
            "SELECT face_data FROM workers WHERE LOWER(name)=LOWER(?) AND status='active' LIMIT 1"
        );
        $stmt->execute([$name]);
        $row = $stmt->fetch();
        $fd = $row ? (string)$row['face_data'] : '';
        jsonResponse(['faceData' => $fd, 'face_data' => $fd]);

    // ── CONFIG (read — logged-in users need depts, lateOn etc.) ──────
    case 'get_settings':
    case 'get_config':
        requireSession();
        $lateDays = json_decode(getSetting('late_days', '{}'), true);
        if (!is_array($lateDays)) $lateDays = (object)[];
        jsonResponse([
            'company'    => getSetting('company_name', ''),
            'logo'       => getSetting('company_logo', ''),
            'ot'         => (float)getSetting('overtime_hours', '8'),
            'autoLogout' => (int)getSetting('auto_logout_mins', '5'),
            'openReg'    => getSetting('open_registration', '1') === '1',
            'lateOn'     => getSetting('late_on', '0') === '1',
            'lateTime'   => getSetting('late_time', '09:00'),
            'lateGrace'  => (int)getSetting('late_grace', '10'),
            'lateDays'   => $lateDays,
            'depts'      => json_decode(getSetting('departments', '["General","Sales","Operations","Warehouse"]'), true) ?? ['General'],
            'adminName'  => getSetting('admin_name', ''),
            'email'      => getSetting('admin_email', ''),
            'ejsKey'     => getSetting('emailjs_key', ''),
            'ejsSvc'     => getSetting('emailjs_svc', ''),
            'ejsTpl'     => getSetting('emailjs_tpl', ''),
            'sq'         => json_decode(getSetting('security_questions', '[]'), true) ?? [],
            // Aliases for older front-end field names
            'company_name'       => getSetting('company_name', ''),
            'company_logo'       => getSetting('company_logo', ''),
            'overtime_hours'     => getSetting('overtime_hours', '8'),
            'auto_logout_mins'   => getSetting('auto_logout_mins', '5'),
            'open_registration'  => getSetting('open_registration', '1'),
            'late_tracking_on'   => getSetting('late_on', '0'),
            'late_time'          => getSetting('late_time', '09:00'),
            'late_grace_mins'    => getSetting('late_grace', '10'),
            'late_days'          => $lateDays,
            'departments'        => json_decode(getSetting('departments', '["General","Sales","Operations","Warehouse"]'), true) ?? ['General'],
            'admin_email'        => getSetting('admin_email', ''),
            'emailjs_key'        => getSetting('emailjs_key', ''),
            'emailjs_svc'        => getSetting('emailjs_svc', ''),
            'emailjs_tpl'        => getSetting('emailjs_tpl', ''),
            'security_questions' => json_decode(getSetting('security_questions', '[]'), true) ?? [],
        ]);

    // ── SAVE CONFIG ──────────────────────────────────────────────────
    case 'save_settings':
    case 'save_config':
        requireAdmin();
        $d = json_decode(file_get_contents('php://input'), true) ?? [];

        // Map JS keys → DB keys
        $map = [
            'company'    => 'company_name',
            'ot'         => 'overtime_hours',
            'autoLogout' => 'auto_logout_mins',
            'openReg'    => 'open_registration',
            'lateOn'     => 'late_on',
            'lateTime'   => 'late_time',
            'lateGrace'  => 'late_grace',
            'lateDays'   => 'late_days',
            'depts'      => 'departments',
            'email'      => 'admin_email',
            'ejsKey'     => 'emailjs_key',
            'ejsSvc'     => 'emailjs_svc',
            'ejsTpl'     => 'emailjs_tpl',
        ];
        $legacyMap = [
            'company_name'       => 'company_name',
            'overtime_hours'     => 'overtime_hours',
            'auto_logout_mins'   => 'auto_logout_mins',
            'open_registration'  => 'open_registration',
            'late_tracking_on'   => 'late_on',
            'late_time'          => 'late_time',
            'late_grace_mins'    => 'late_grace',
            'late_days'          => 'late_days',
            'departments'        => 'departments',
            'admin_email'        => 'admin_email',
            'emailjs_key'        => 'emailjs_key',
            'emailjs_svc'        => 'emailjs_svc',
            'emailjs_tpl'        => 'emailjs_tpl',
        ];
        $encodeArray = static function (array $v, string $dbKey): string {
            if ($dbKey === 'late_days') {
                return json_encode($v, JSON_UNESCAPED_UNICODE);
            }
            return json_encode(array_values($v), JSON_UNESCAPED_UNICODE);
        };
        foreach ($map as $jsKey => $dbKey) {
            if (array_key_exists($jsKey, $d)) {
                $v = $d[$jsKey];
                if (is_bool($v))  $v = $v ? '1' : '0';
                elseif (is_array($v)) $v = $encodeArray($v, $dbKey);
                else $v = (string)$v;
                setSetting($dbKey, $v);
            }
        }
        foreach ($legacyMap as $legacyKey => $dbKey) {
            if (array_key_exists($legacyKey, $d)) {
                $v = $d[$legacyKey];
                if (is_bool($v)) {
                    $v = $v ? '1' : '0';
                } elseif (is_array($v)) {
                    $v = $encodeArray($v, $dbKey);
                } else {
                    $v = (string)$v;
                }
                setSetting($dbKey, $v);
            }
        }
        jsonResponse(['ok' => true]);

    // ── ADMIN NAME ───────────────────────────────────────────────────
    case 'save_admin_name':
        requireAdmin();
        $d = json_decode(file_get_contents('php://input'), true) ?? [];
        $n = trim($d['adminName'] ?? $d['admin_name'] ?? '');
        if (!$n) { jsonResponse(['error' => 'Name required'], 400); }
        setSetting('admin_name', $n);
        $_SESSION['name'] = $n;
        jsonResponse(['ok' => true]);

    // ── CHANGE PASSWORD ──────────────────────────────────────────────
    case 'change_pass':
    case 'change_password':
        requireAdmin();
        $d   = json_decode(file_get_contents('php://input'), true) ?? [];
        $cur = $d['cur'] ?? $d['current'] ?? '';
        $np  = $d['np']  ?? $d['new']      ?? '';
        $cn  = $d['cn']  ?? $d['confirm'] ?? '';
        if (!password_verify($cur, getSetting('admin_pass'))) {
            jsonResponse(['error' => 'Current password is incorrect.'], 400);
        }
        if (strlen($np) < 4) { jsonResponse(['error' => 'Password must be at least 4 characters.'], 400); }
        if ($np !== $cn)     { jsonResponse(['error' => 'Passwords do not match.'], 400); }
        setSetting('admin_pass', password_hash($np, PASSWORD_DEFAULT));
        jsonResponse(['ok' => true]);

    // ── SECURITY QUESTIONS ───────────────────────────────────────────
    // Answers arrive pre-hashed with the same djb2 used in the demo JS
    case 'save_security_questions':
        requireAdmin();
        $d  = json_decode(file_get_contents('php://input'), true) ?? [];
        $sq = $d['sq'] ?? $d['questions'] ?? [];
        $sa = $d['sa'] ?? [];
        if (count($sq) !== 3 || count($sa) !== 3) {
            jsonResponse(['error' => 'Please provide all 3 questions and answers'], 400);
        }
        setSetting('security_questions', json_encode(array_values($sq)));
        setSetting('security_answers',   json_encode(array_values($sa)));
        jsonResponse(['ok' => true]);

    // ── LOGO UPLOAD (saved under uploads/logos — not in DB as base64) ─
    case 'upload_logo':
        requireAdmin();
        if (empty($_FILES['logo']) || $_FILES['logo']['error'] === UPLOAD_ERR_NO_FILE) {
            jsonResponse(['error' => 'No file uploaded'], 400);
        }
        $f = $_FILES['logo'];
        if ($f['error'] !== UPLOAD_ERR_OK) {
            jsonResponse(['error' => 'Upload error code: ' . $f['error']], 400);
        }
        $allowed = ['image/png','image/jpeg','image/webp','image/svg+xml'];
        if (!in_array($f['type'], $allowed, true)) {
            jsonResponse(['error' => 'Invalid file type. Use PNG, JPG, WEBP, or SVG.'], 400);
        }
        if ($f['size'] > 2 * 1024 * 1024) {
            jsonResponse(['error' => 'File too large (max 2 MB)'], 400);
        }
        $old = getSetting('company_logo', '');
        clockr_unlink_upload($old);

        $ext = 'png';
        if ($f['type'] === 'image/jpeg') {
            $ext = 'jpg';
        } elseif ($f['type'] === 'image/webp') {
            $ext = 'webp';
        } elseif ($f['type'] === 'image/svg+xml') {
            $ext = 'svg';
        }
        $dir = clockr_uploads_dir() . DIRECTORY_SEPARATOR . 'logos';
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
        $fn  = 'company_' . bin2hex(random_bytes(6)) . '.' . $ext;
        $dest = $dir . DIRECTORY_SEPARATOR . $fn;
        if (!move_uploaded_file($f['tmp_name'], $dest)) {
            jsonResponse(['error' => 'Could not save file on server'], 500);
        }
        $rel = 'uploads/logos/' . $fn;
        setSetting('company_logo', $rel);
        jsonResponse(['ok' => true, 'logo' => $rel]);

    case 'remove_logo':
        requireAdmin();
        clockr_unlink_upload(getSetting('company_logo', ''));
        setSetting('company_logo', '');
        jsonResponse(['ok' => true]);

    // ── WORKERS ──────────────────────────────────────────────────────
    case 'get_workers':
        requireSession();
        $rows = getDB()->query(
            'SELECT id, name, role_title, dept AS department, dept, phone, email, face_data, status
             FROM workers ORDER BY name'
        )->fetchAll();
        jsonResponse($rows);

    case 'add_worker':
        requireAdmin();
        $d    = json_decode(file_get_contents('php://input'), true) ?? [];
        $name = trim($d['name'] ?? '');
        if (!$name) { jsonResponse(['error' => 'Name required'], 400); }
        $pdo = getDB();
        $chk = $pdo->prepare('SELECT id FROM workers WHERE LOWER(name)=LOWER(?) LIMIT 1');
        $chk->execute([$name]);
        if ($chk->fetch()) { jsonResponse(['error' => 'Worker already exists.'], 409); }
        $role = trim($d['role'] ?? $d['role_title'] ?? '');
        $dept = trim($d['dept'] ?? $d['department'] ?? 'General');
        $faceRaw = $d['faceData'] ?? $d['face_data'] ?? '';
        $faceStored = clockr_store_image_data((string)$faceRaw, 'faces', 'w');
        $pdo->prepare(
            'INSERT INTO workers (name, role_title, dept, phone, email, face_data)
             VALUES (?, ?, ?, ?, ?, ?)'
        )->execute([
            $name,
            $role,
            $dept,
            trim($d['phone']    ?? ''),
            trim($d['email']    ?? ''),
            $faceStored,
        ]);
        jsonResponse(['ok' => true, 'id' => (int)$pdo->lastInsertId()]);

    case 'update_worker':
        requireAdmin();
        $d  = json_decode(file_get_contents('php://input'), true) ?? [];
        $id = (int)($d['id'] ?? 0);
        if (!$id) { jsonResponse(['error' => 'ID required'], 400); }
        $pdo    = getDB();
        $prev   = $pdo->prepare('SELECT name, face_data FROM workers WHERE id=? LIMIT 1');
        $prev->execute([$id]);
        $prevRow = $prev->fetch(PDO::FETCH_ASSOC) ?: [];

        $cols   = [];
        $params = [];
        $map2   = [
            'name'        => 'name',
            'role'        => 'role_title',
            'role_title'  => 'role_title',
            'dept'        => 'dept',
            'department'  => 'dept',
            'phone'       => 'phone',
            'email'       => 'email',
            'status'      => 'status',
        ];
        foreach ($map2 as $jk => $dbk) {
            if (isset($d[$jk])) {
                $cols[] = "$dbk=?";
                $params[] = trim((string)$d[$jk]);
            }
        }
        if (array_key_exists('faceData', $d) || array_key_exists('face_data', $d)) {
            $fd = $d['faceData'] ?? $d['face_data'] ?? '';
            if ($fd === '' || $fd === null) {
                if (!empty($prevRow['face_data'])) {
                    clockr_unlink_upload((string)$prevRow['face_data']);
                }
                $cols[]    = 'face_data=?';
                $params[] = '';
            } else {
                $stored = clockr_store_image_data((string)$fd, 'faces', 'w');
                if ($stored !== '') {
                    if (!empty($prevRow['face_data']) && $prevRow['face_data'] !== $stored) {
                        clockr_unlink_upload((string)$prevRow['face_data']);
                    }
                    $cols[]    = 'face_data=?';
                    $params[] = $stored;
                }
            }
        }
        if (!$cols) { jsonResponse(['error' => 'Nothing to update'], 400); }
        $params[] = $id;
        $pdo->prepare('UPDATE workers SET ' . implode(',', $cols) . ' WHERE id=?')->execute($params);
        // If name changed, update log entries too
        if (!empty($d['oldName']) && !empty($d['name']) && $d['oldName'] !== $d['name']) {
            $pdo->prepare('UPDATE clock_logs SET worker_name=? WHERE LOWER(worker_name)=LOWER(?)')
                ->execute([$d['name'], $d['oldName']]);
        }
        jsonResponse(['ok' => true]);

    case 'delete_worker':
        requireAdmin();
        $id = (int)(json_decode(file_get_contents('php://input'), true)['id'] ?? 0);
        if (!$id) { jsonResponse(['error' => 'ID required'], 400); }
        getDB()->prepare('DELETE FROM workers WHERE id=?')->execute([$id]);
        jsonResponse(['ok' => true]);

    // ── CLOCK PUNCH ──────────────────────────────────────────────────
    case 'punch':
        requireSession();
        $d    = json_decode(file_get_contents('php://input'), true) ?? [];
        $type = $d['type'] ?? '';
        if (!in_array($type, ['in','out','break','resume'])) {
            jsonResponse(['error' => 'Invalid punch type'], 400);
        }
        $name = $_SESSION['name'];
        $dept = trim($d['dept'] ?? 'General');
        $note = trim($d['note'] ?? '');
        $ts   = (int)round(microtime(true) * 1000);
        $pdo  = getDB();

        // ── Ensure worker row exists (safety net for auto-registered workers) ─
        // If this worker somehow isn't in the workers table yet (e.g. login
        // happened before this fix), create their record now on first punch.
        $chk = $pdo->prepare('SELECT id, face_data FROM workers WHERE LOWER(name)=LOWER(?) LIMIT 1');
        $chk->execute([$name]);
        $existing = $chk->fetch();

        $facePost = trim((string)($d['face_data'] ?? $d['faceData'] ?? ''));

        if (!$existing) {
            // Auto-register on first punch
            $storedFace = '';
            if ($facePost !== '') {
                $storedFace = clockr_store_image_data($facePost, 'faces', 'w');
            }
            $pdo->prepare(
                'INSERT INTO workers (name, role_title, dept, phone, email, face_data, status)
                 VALUES (?, ?, ?, ?, ?, ?, ?)'
            )->execute([$name, '', $dept, '', '', $storedFace, 'active']);

        } else {
            // Worker exists — if no face stored yet and a face was sent, save it
            if ($facePost !== '' && strlen((string)$existing['face_data']) < 80) {
                $newFace = clockr_store_image_data($facePost, 'faces', 'w');
                if ($newFace !== '') {
                    $pdo->prepare('UPDATE workers SET face_data=? WHERE id=?')
                        ->execute([$newFace, (int)$existing['id']]);
                }
            }
            // Update their dept if it was sent and is non-empty
            if ($dept !== '' && $dept !== 'General') {
                $pdo->prepare('UPDATE workers SET dept=? WHERE id=? AND dept=?')
                    ->execute([$dept, (int)$existing['id'], 'General']);
            }
        }

        // Insert the clock log entry
        $st = $pdo->prepare(
            'INSERT INTO clock_logs (worker_name, log_type, log_ts, dept, note) VALUES (?, ?, ?, ?, ?)'
        );
        $st->execute([$name, $type, $ts, $dept, $note]);
        // Auto clock-in after resume (mirrors demo behaviour)
        if ($type === 'resume') {
            $st->execute([$name, 'in', $ts + 1, $dept, 'Auto clock-in after break']);
        }
        jsonResponse(['ok' => true, 'ts' => $ts]);

    // ── GET LOGS ─────────────────────────────────────────────────────
    case 'get_my_logs':
    case 'get_logs':
        requireSession();
        $pdo    = getDB();
        $where  = ['1=1'];
        $params = [];

        // Workers only see their own logs; admin sees all
        if ($_SESSION['role'] === 'worker') {
            $where[]  = 'LOWER(worker_name) = LOWER(?)';
            $params[] = $_SESSION['name'];
        } else {
            if (!empty($_GET['name'])) {
                $where[]  = 'LOWER(worker_name) LIKE ?';
                $params[] = '%' . strtolower($_GET['name']) . '%';
            }
            if (!empty($_GET['dept'])) { $where[] = 'dept=?';     $params[] = $_GET['dept']; }
            if (!empty($_GET['type'])) { $where[] = 'log_type=?'; $params[] = $_GET['type']; }
            if (!empty($_GET['date'])) {
                $from = strtotime($_GET['date'] . ' 00:00:00') * 1000;
                $to   = strtotime($_GET['date'] . ' 23:59:59') * 1000;
                $where[] = 'log_ts BETWEEN ? AND ?';
                $params[] = $from; $params[] = $to;
            }
        }

        $sql  = 'SELECT id,
                        worker_name AS worker_name,
                        log_type    AS log_type,
                        log_ts      AS log_ts,
                        dept        AS department,
                        note
                 FROM clock_logs
                 WHERE ' . implode(' AND ', $where) . '
                 ORDER BY log_ts DESC
                 LIMIT 2000';
        $st   = $pdo->prepare($sql);
        $st->execute($params);
        $rows = $st->fetchAll();
        foreach ($rows as &$r) {
            $r['log_ts'] = (int)$r['log_ts'];
        }
        jsonResponse($rows);

    // ── CLEAR ALL LOGS ───────────────────────────────────────────────
    case 'clear_logs':
        requireAdmin();
        getDB()->exec('TRUNCATE TABLE clock_logs');
        jsonResponse(['ok' => true]);

    // ── CSV EXPORT ───────────────────────────────────────────────────
    case 'export_csv':
        requireAdmin();
        $pdo    = getDB();
        $where  = ['1=1'];
        $params = [];
        if (!empty($_GET['name'])) { $where[] = 'LOWER(worker_name) LIKE ?'; $params[] = '%'.strtolower($_GET['name']).'%'; }
        if (!empty($_GET['dept'])) { $where[] = 'dept=?';     $params[] = $_GET['dept']; }
        if (!empty($_GET['type'])) { $where[] = 'log_type=?'; $params[] = $_GET['type']; }
        if (!empty($_GET['date'])) {
            $from = strtotime($_GET['date'].' 00:00:00')*1000;
            $to   = strtotime($_GET['date'].' 23:59:59')*1000;
            $where[] = 'log_ts BETWEEN ? AND ?'; $params[] = $from; $params[] = $to;
        }
        $sql  = 'SELECT worker_name, log_type, log_ts, dept, note FROM clock_logs WHERE '
              . implode(' AND ', $where) . ' ORDER BY log_ts DESC';
        $st   = $pdo->prepare($sql);
        $st->execute($params);
        $rows = $st->fetchAll();

        if (ob_get_level()) ob_clean();
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="clockr_export_' . date('Y-m-d') . '.csv"');
        $out = fopen('php://output', 'w');
        fputcsv($out, ['Name','Type','Time','Date','Dept','Note']);
        foreach ($rows as $r) {
            $dt = new DateTime('@' . (int)($r['log_ts'] / 1000));
            $dt->setTimezone(new DateTimeZone(date_default_timezone_get()));
            fputcsv($out, [$r['worker_name'], $r['log_type'], $dt->format('H:i:s'), $dt->format('d M Y'), $r['dept'], $r['note']]);
        }
        fclose($out);
        exit;

    // ── FORGOT PASSWORD ──────────────────────────────────────────────
    case 'fp_verify_name':
        $d    = json_decode(file_get_contents('php://input'), true) ?? [];
        $name = trim($d['name'] ?? '');
        if (strtolower($name) !== strtolower(getSetting('admin_name'))) {
            jsonResponse(['error' => 'Name not recognised. This must match your admin account name exactly.'], 400);
        }
        $sq = json_decode(getSetting('security_questions', '[]'), true) ?? [];
        if (count($sq) !== 3) {
            jsonResponse(['error' => 'No security questions found for this account.'], 400);
        }
        jsonResponse(['ok' => true, 'questions' => $sq]);

    // Answers arrive pre-hashed with JS djb2 — compare directly (same hash used on save)
    case 'fp_verify_answers':
        $d         = json_decode(file_get_contents('php://input'), true) ?? [];
        $sa_input  = $d['sa'] ?? [];
        $sa_stored = json_decode(getSetting('security_answers', '[]'), true) ?? [];
        if (count($sa_input) !== 3 || count($sa_stored) !== 3) {
            jsonResponse(['error' => 'Invalid data'], 400);
        }
        for ($i = 0; $i < 3; $i++) {
            if ((string)$sa_input[$i] !== (string)$sa_stored[$i]) {
                jsonResponse(['error' => 'One or more answers are incorrect.'], 400);
            }
        }
        $_SESSION['fp_ok'] = true;
        jsonResponse(['ok' => true]);

    case 'fp_reset_pass':
    case 'fp_reset_password':
        startAppSession();
        if (empty($_SESSION['fp_ok'])) {
            jsonResponse(['error' => 'Not verified. Please complete the security questions first.'], 403);
        }
        $d  = json_decode(file_get_contents('php://input'), true) ?? [];
        $np = trim($d['np'] ?? $d['new_pass'] ?? '');
        $cn = trim($d['cn'] ?? $d['confirm'] ?? '');
        if (strlen($np) < 4) { jsonResponse(['error' => 'Password must be at least 4 characters.'], 400); }
        if ($np !== $cn)     { jsonResponse(['error' => 'Passwords do not match.'], 400); }
        setSetting('admin_pass', password_hash($np, PASSWORD_DEFAULT));
        unset($_SESSION['fp_ok']);
        jsonResponse(['ok' => true]);

    // ── NOTIFICATION LOG ─────────────────────────────────────────────
    case 'log_notif':
        requireSession();
        $d = json_decode(file_get_contents('php://input'), true) ?? [];
        getDB()->prepare(
            'INSERT INTO notif_log (worker_name, event_type, sent, log_ts) VALUES (?, ?, ?, ?)'
        )->execute([
            $d['worker'] ?? '',
            $d['event']  ?? '',
            ($d['sent']  ?? false) ? 1 : 0,
            (int)round(microtime(true) * 1000),
        ]);
        jsonResponse(['ok' => true]);

    case 'get_notif_log':
        requireAdmin();
        $rows = getDB()->query(
            'SELECT worker_name AS worker, event_type AS event, sent,
                    log_ts AS ts
             FROM notif_log ORDER BY log_ts DESC LIMIT 50'
        )->fetchAll();
        foreach ($rows as &$r) { $r['ts'] = (int)$r['ts']; $r['sent'] = (bool)$r['sent']; }
        jsonResponse($rows);

    // ── FALLBACK ─────────────────────────────────────────────────────
    default:
        jsonResponse(['error' => 'Unknown action: ' . htmlspecialchars($action)], 404);

    } // end switch

} catch (PDOException $e) {
    jsonResponse(['error' => 'Database error: ' . $e->getMessage()], 500);
} catch (Throwable $e) {
    jsonResponse(['error' => $e->getMessage()], 500);
}
