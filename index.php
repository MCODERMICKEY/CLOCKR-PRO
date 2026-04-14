<?php // Serve the app shell — all logic is JS + API calls ?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="theme-color" content="#1d4ed8"><meta name="apple-mobile-web-app-capable" content="yes">
<title>CLOCKR PRO</title>
<style>
*{box-sizing:border-box;margin:0;padding:0}
:root{--bg:#f4f4f8;--card:#fff;--border:#e0e0ec;--ink:#1a1a2e;--ink2:#5a5a7a;--ink3:#9898b8;--green:#16a34a;--gbg:#f0fdf4;--gbr:#86efac;--red:#dc2626;--rbg:#fef2f2;--rbr:#fca5a5;--blue:#1d4ed8;--bbg:#eff6ff;--bbr:#93c5fd;--amber:#b45309;--abg:#fffbeb;--abr:#fcd34d;--purple:#7c3aed;--pbg:#f5f3ff;--pbr:#c4b5fd;--radius:10px;--mono:'Courier New',monospace;}
@media(prefers-color-scheme:dark){:root{--bg:#0f0f1c;--card:#1a1a2e;--border:#2a2a44;--ink:#e8e8f8;--ink2:#a8a8c8;--ink3:#6868a8;--green:#22c55e;--gbg:#052e16;--gbr:#166534;--red:#f87171;--rbg:#2d0707;--rbr:#7f1d1d;--blue:#60a5fa;--bbg:#1e3a5f;--bbr:#1e40af;--amber:#fbbf24;--abg:#2d1b02;--abr:#92400e;--purple:#a78bfa;--pbg:#2e1065;--pbr:#6d28d9;}}
body{font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif;background:var(--bg);color:var(--ink);min-height:100vh;font-size:14px}
.screen{display:none;min-height:100vh;flex-direction:column}.screen.on{display:flex}
#scr-login{align-items:center;justify-content:center;padding:24px;background:var(--bg)}
.lbox{background:var(--card);border:1px solid var(--border);border-radius:16px;padding:36px 30px;width:100%;max-width:420px}
.llogo{font-family:var(--mono);font-size:24px;font-weight:700;color:var(--blue);letter-spacing:-1px;text-align:center;margin-bottom:4px}
.lsub{font-size:13px;color:var(--ink2);text-align:center;margin-bottom:26px}
.role-grid{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:22px}
.rtab{padding:14px 8px;border-radius:10px;border:1.5px solid var(--border);background:var(--bg);cursor:pointer;transition:.15s;text-align:center}.rtab:hover{border-color:var(--blue)}.rtab.sel{border-color:var(--blue);background:var(--bbg)}
.rtab .ri{font-size:26px;margin-bottom:5px}.rtab .rn{font-size:13px;font-weight:700;color:var(--ink)}.rtab .rd{font-size:11px;color:var(--ink2)}
.lf{margin-bottom:12px}.lf label{display:block;font-size:11px;font-weight:700;color:var(--ink2);text-transform:uppercase;letter-spacing:.06em;margin-bottom:5px}
.lf input{width:100%;background:var(--bg);border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:14px;font-family:inherit;color:var(--ink);outline:none;transition:.15s}
.lf input:focus{border-color:var(--blue);box-shadow:0 0 0 2px rgba(29,78,216,.1)}
.lbtn{width:100%;padding:12px;border-radius:8px;border:none;background:var(--blue);color:#fff;font-size:14px;font-weight:700;cursor:pointer;margin-top:8px;font-family:inherit;transition:.15s}
.lbtn:hover{opacity:.88}.lbtn:active{transform:scale(.98)}.lbtn:disabled{opacity:.5;cursor:not-allowed}
.lerr{font-size:12px;color:var(--red);margin-top:8px;min-height:18px;text-align:center}
.co-logo-wrap{text-align:center;margin-bottom:14px}.co-logo-img{width:90px;height:90px;object-fit:cover;border-radius:50%;border:3px solid var(--blue);box-shadow:0 2px 14px rgba(29,78,216,.18);background:var(--card)}
.logo-upload-zone{border:2px dashed var(--border);border-radius:10px;padding:14px;text-align:center;cursor:pointer;transition:.15s;margin-bottom:12px;background:var(--bg)}.logo-upload-zone:hover{border-color:var(--blue);background:var(--bbg)}.logo-upload-zone .lu-icon{font-size:26px;margin-bottom:5px}.logo-upload-zone .lu-txt{font-size:12px;color:var(--ink2)}
.logo-circle-preview{width:80px;height:80px;object-fit:cover;border-radius:50%;border:3px solid var(--blue);box-shadow:0 2px 10px rgba(29,78,216,.15);background:var(--card);display:block;margin:0 auto 8px}
.cam-wrap{position:relative;border-radius:12px;overflow:hidden;background:#000;margin-bottom:12px}.cam-wrap video,.cam-wrap canvas{width:100%;display:block;border-radius:12px}
.cam-overlay{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;pointer-events:none}.cam-ring{width:120px;height:120px;border-radius:50%;border:3px solid rgba(255,255,255,.6)}
.face-preview{width:80px;height:80px;border-radius:50%;object-fit:cover;border:2px solid var(--blue);margin:0 auto 8px;display:block}
.hdr{background:var(--card);border-bottom:1px solid var(--border);padding:11px 20px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;position:sticky;top:0;z-index:100}
.logo{font-family:var(--mono);font-size:15px;font-weight:700;color:var(--blue);letter-spacing:-1px}.logo span{opacity:.4;font-weight:400}
.hdr-r{display:flex;align-items:center;gap:10px;flex-wrap:wrap}.lv{font-family:var(--mono);font-size:12px;color:var(--ink2)}
.rbadge{padding:3px 9px;border-radius:20px;font-size:11px;font-weight:700}.rbw{background:var(--gbg);color:var(--green);border:1px solid var(--gbr)}.rba{background:var(--bbg);color:var(--blue);border:1px solid var(--bbr)}
.signout{padding:5px 11px;border-radius:7px;border:1px solid var(--border);background:transparent;color:var(--ink2);font-size:12px;font-weight:600;cursor:pointer;font-family:inherit;transition:.15s}.signout:hover{background:var(--rbg);color:var(--red);border-color:var(--rbr)}
.nav{display:flex;gap:2px;background:var(--bg);border-radius:8px;padding:3px;border:1px solid var(--border);flex-wrap:wrap}
.nb{padding:5px 11px;border-radius:6px;border:none;background:transparent;color:var(--ink2);font-size:12px;font-weight:600;cursor:pointer;transition:.15s;font-family:inherit}.nb:hover{color:var(--ink)}.nb.on{background:var(--card);color:var(--ink);box-shadow:0 1px 3px rgba(0,0,0,.08)}
.auto-timer{font-size:11px;color:var(--amber);font-family:var(--mono);font-weight:700}
.main{flex:1;overflow-y:auto}.page{display:none;padding:20px;max-width:960px;margin:0 auto}.page.on{display:block}
.card{background:var(--card);border:1px solid var(--border);border-radius:var(--radius);padding:15px 17px;margin-bottom:13px}
.card-np{background:var(--card);border:1px solid var(--border);border-radius:var(--radius);overflow:hidden;margin-bottom:13px}
.rg{display:grid;grid-template-columns:repeat(auto-fit,minmax(130px,1fr));gap:9px;margin-bottom:13px}
.sb{background:var(--bg);border-radius:8px;padding:12px 14px;border:1px solid var(--border)}.slbl{font-size:10px;color:var(--ink3);text-transform:uppercase;letter-spacing:.08em;font-weight:700;margin-bottom:3px}.sval{font-family:var(--mono);font-size:21px;font-weight:700;color:var(--ink)}
.irow{display:flex;gap:8px;margin-bottom:11px;flex-wrap:wrap}.irow>*{flex:1;min-width:115px}
input,select,textarea{width:100%;background:var(--bg);border:1px solid var(--border);border-radius:8px;padding:8px 11px;font-family:inherit;font-size:13px;color:var(--ink);outline:none;transition:.15s}
input:focus,select:focus,textarea:focus{border-color:var(--blue);box-shadow:0 0 0 2px rgba(29,78,216,.1)}
.btn{display:inline-flex;align-items:center;gap:5px;padding:8px 13px;border-radius:8px;border:1px solid var(--border);background:var(--card);color:var(--ink);font-size:13px;font-weight:600;cursor:pointer;transition:.15s;font-family:inherit;white-space:nowrap}.btn:hover{background:var(--bg);transform:translateY(-1px)}.btn:active{transform:scale(.98)}
.bg2{background:var(--gbg);border-color:var(--gbr);color:var(--green)}.br2{background:var(--rbg);border-color:var(--rbr);color:var(--red)}.bb2{background:var(--bbg);border-color:var(--bbr);color:var(--blue)}.ba2{background:var(--abg);border-color:var(--abr);color:var(--amber)}.bp2{background:var(--pbg);border-color:var(--pbr);color:var(--purple)}
.brow{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:13px}
.bge{display:inline-block;padding:2px 8px;border-radius:20px;font-size:11px;font-weight:700}.ge{background:var(--gbg);color:var(--green);border:1px solid var(--gbr)}.re{background:var(--rbg);color:var(--red);border:1px solid var(--rbr)}.be{background:var(--bbg);color:var(--blue);border:1px solid var(--bbr)}.ae{background:var(--abg);color:var(--amber);border:1px solid var(--abr)}.pe{background:var(--pbg);color:var(--purple);border:1px solid var(--pbr)}.ne{background:var(--bg);color:var(--ink2);border:1px solid var(--border)}
table{width:100%;border-collapse:collapse;font-size:13px}th{text-align:left;font-size:10px;color:var(--ink3);text-transform:uppercase;letter-spacing:.06em;padding:9px 12px;border-bottom:1px solid var(--border);font-weight:700;background:var(--bg)}td{padding:9px 12px;border-bottom:1px solid var(--border);overflow:hidden;text-overflow:ellipsis;white-space:nowrap}tr:last-child td{border-bottom:none}tr:hover td{background:var(--bg)}
.mn{font-family:var(--mono);font-size:12px}.av{width:28px;height:28px;border-radius:50%;background:var(--bbg);display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;color:var(--blue);flex-shrink:0;font-family:var(--mono)}.av-img{width:28px;height:28px;border-radius:50%;object-fit:cover;flex-shrink:0;border:1px solid var(--border)}
.nc{display:flex;align-items:center;gap:8px;overflow:hidden}.nc span{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.pill{display:inline-flex;align-items:center;padding:4px 10px;border-radius:20px;font-size:12px;font-weight:700;font-family:var(--mono);gap:5px}.p-in{background:var(--gbg);color:var(--green)}.p-out{background:var(--bg);color:var(--ink3)}.p-br{background:var(--abg);color:var(--amber)}
.dot{width:7px;height:7px;border-radius:50%;background:currentColor;display:inline-block}
.stbar{display:flex;align-items:center;gap:10px;margin-bottom:13px;padding:10px 13px;background:var(--bg);border-radius:8px;border:1px solid var(--border);flex-wrap:wrap}
.empty{text-align:center;padding:30px;color:var(--ink3);font-size:13px}
.notif{padding:10px 15px;border-radius:8px;margin-bottom:13px;font-size:13px;font-weight:500;animation:si .2s ease;display:flex;align-items:center;gap:8px}@keyframes si{from{opacity:0;transform:translateY(-6px)}to{opacity:1;transform:translateY(0)}}
.ns{background:var(--gbg);color:var(--green);border:1px solid var(--gbr)}.nd{background:var(--rbg);color:var(--red);border:1px solid var(--rbr)}.ni{background:var(--bbg);color:var(--blue);border:1px solid var(--bbr)}.nw{background:var(--abg);color:var(--amber);border:1px solid var(--abr)}
.sec{font-size:10px;font-weight:700;color:var(--ink3);text-transform:uppercase;letter-spacing:.08em;margin-bottom:7px}
.tabs{display:flex;gap:2px;background:var(--bg);border-radius:8px;padding:3px;margin-bottom:13px;border:1px solid var(--border);width:fit-content;flex-wrap:wrap}.tab{padding:5px 12px;border-radius:6px;border:none;background:transparent;color:var(--ink2);font-size:12px;font-weight:600;cursor:pointer;font-family:inherit;transition:.15s}.tab.on{background:var(--card);color:var(--ink);box-shadow:0 1px 3px rgba(0,0,0,.08)}
.bwrap{display:flex;align-items:flex-end;gap:5px;height:100px;margin-bottom:8px}.bcol{flex:1;display:flex;flex-direction:column;align-items:center;gap:3px;min-width:0}.bar{width:100%;border-radius:3px 3px 0 0;background:var(--blue);min-height:2px;transition:height .4s;opacity:.8}.bv{font-size:10px;color:var(--ink2);font-family:var(--mono)}.bl{font-size:10px;color:var(--ink3);font-family:var(--mono);white-space:nowrap;overflow:hidden;max-width:52px;text-overflow:ellipsis}
.ot{color:var(--red)}.sr{display:flex;gap:8px;margin-bottom:11px;flex-wrap:wrap}.sr input,.sr select{flex:1;min-width:110px;max-width:185px}
.wg{display:grid;grid-template-columns:repeat(auto-fill,minmax(190px,1fr));gap:9px;margin-bottom:13px}.wcard{background:var(--card);border:1px solid var(--border);border-radius:var(--radius);padding:13px;position:relative}.wcard .del-btn{position:absolute;top:10px;right:10px;background:none;border:none;cursor:pointer;font-size:16px;opacity:.4;transition:.15s;padding:2px}.wcard .del-btn:hover{opacity:1;color:var(--red)}
.dtag{display:inline-flex;align-items:center;gap:5px;background:var(--bg);border:1px solid var(--border);border-radius:20px;padding:3px 10px;font-size:12px;margin:3px 2px}.dtag button{background:none;border:none;cursor:pointer;color:var(--ink3);font-size:14px;padding:0;line-height:1}.dtag button:hover{color:var(--red)}
.prog{height:5px;border-radius:3px;background:var(--border);overflow:hidden;margin-top:5px}.progf{height:100%;border-radius:3px;background:var(--blue);transition:width .4s}
.bigclk{font-family:var(--mono);font-size:44px;font-weight:700;color:var(--ink);text-align:center;padding:18px 0 6px;letter-spacing:2px}.bigdate{text-align:center;font-size:13px;color:var(--ink2);margin-bottom:18px}
.srow{display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-bottom:1px solid var(--border)}.srow:last-child{border-bottom:none}
.setup-banner{background:var(--abg);border:1px solid var(--abr);border-radius:10px;padding:14px 16px;margin-bottom:16px;font-size:13px;color:var(--amber);line-height:1.6}
.install-steps{background:var(--bg);border:1px solid var(--border);border-radius:10px;padding:16px;margin-bottom:13px;font-size:13px;line-height:1.9}.install-steps code{background:var(--card);border:1px solid var(--border);padding:2px 7px;border-radius:5px;font-family:var(--mono);font-size:12px}
.reset-screen{align-items:center;justify-content:center;padding:24px;background:var(--bg)}.rbox{background:var(--card);border:1px solid var(--border);border-radius:16px;padding:36px 30px;width:100%;max-width:460px}
.step-dots{display:flex;gap:6px;justify-content:center;margin-bottom:22px}.step-dot{width:9px;height:9px;border-radius:50%;background:var(--border);transition:.2s}.step-dot.on{background:var(--blue);transform:scale(1.2)}.step-dot.done{background:var(--green)}
.qcard{background:var(--bg);border:1px solid var(--border);border-radius:10px;padding:14px 16px;margin-bottom:12px}.qcard label{display:block;font-size:11px;font-weight:700;color:var(--ink2);text-transform:uppercase;letter-spacing:.06em;margin-bottom:5px}.q-text{font-size:13px;color:var(--ink);font-weight:600;margin-bottom:8px}
.reset-success{text-align:center;padding:18px 0}.reset-success .icon{font-size:48px;margin-bottom:12px}.reset-success h3{font-size:18px;font-weight:700;color:var(--ink);margin-bottom:6px}.reset-success p{font-size:13px;color:var(--ink2)}
#loading-overlay{position:fixed;inset:0;background:var(--bg);display:flex;align-items:center;justify-content:center;z-index:9999;flex-direction:column;gap:14px}
.spinner{width:36px;height:36px;border:3px solid var(--border);border-top-color:var(--blue);border-radius:50%;animation:spin .7s linear infinite}@keyframes spin{to{transform:rotate(360deg)}}
footer{text-align:center;padding:14px;color:var(--ink3);font-size:11px;border-top:1px solid var(--border)}
@media(max-width:580px){.page{padding:13px}.hdr{padding:9px 13px}.nb{padding:4px 8px;font-size:11px}.bigclk{font-size:30px}}
</style>
</head>
<body>
<div id="loading-overlay"><div class="spinner"></div><div style="font-family:var(--mono);font-size:13px;color:var(--ink2)">CLOCKR PRO loading…</div></div>

<!-- SETUP WIZARD -->
<div id="scr-setup" class="screen">
  <div style="display:flex;align-items:center;justify-content:center;min-height:100vh;padding:24px">
    <div class="lbox" style="max-width:480px">
      <div class="llogo">CLOCKR PRO</div><div class="lsub">First-time setup — takes 2 minutes</div>
      <div id="setup-step-1">
        <div class="sec">Step 1 of 4 — Admin account</div>
        <div class="lf"><label>Admin Full Name</label><input id="su-name" placeholder="e.g. John Mensah" autocomplete="off" oninput="blockNumbers(this)"></div>
        <div class="lf"><label>Admin Password (min 4 chars)</label><input id="su-pass" type="password" placeholder="Choose a strong password"></div>
        <div class="lf"><label>Confirm Password</label><input id="su-pass2" type="password" placeholder="Repeat password"></div>
        <div class="lerr" id="su-err1"></div><button class="lbtn" onclick="setupStep2()">Next →</button>
      </div>
      <div id="setup-step-2" style="display:none">
        <div class="sec">Step 2 of 4 — Email notifications (optional)</div>
        <div class="setup-banner">⚠ Email notifications use <strong>EmailJS</strong> (free). <a href="https://emailjs.com" target="_blank" style="color:var(--amber)">Sign up free at emailjs.com</a>. Skip and configure later in Settings.</div>
        <div class="lf"><label>Your email address</label><input id="su-email" type="email" placeholder="admin@yourcompany.com"></div>
        <div class="lf"><label>EmailJS Public Key</label><input id="su-ejskey" placeholder="e.g. AbcXYZ_123..."></div>
        <div class="lf"><label>EmailJS Service ID</label><input id="su-ejssvc" placeholder="e.g. service_abc123"></div>
        <div class="lf"><label>EmailJS Template ID</label><input id="su-ejstpl" placeholder="e.g. template_xyz789"></div>
        <div class="lerr" id="su-err2"></div>
        <div style="display:flex;gap:8px;margin-top:8px"><button class="btn" onclick="showSetupStep(1)">← Back</button><button class="lbtn" style="flex:1" onclick="setupStep3()">Next →</button></div>
        <div style="text-align:center;margin-top:10px"><button class="btn" style="width:100%" onclick="setupStep3()">Skip email setup for now</button></div>
      </div>
      <div id="setup-step-3" style="display:none">
        <div class="sec">Step 3 of 4 — Company info</div>
        <div class="lf"><label>Company Name</label><input id="su-co" placeholder="e.g. Acme Ltd" oninput="blockNumbers(this)"></div>
        <div class="lf"><label>Overtime threshold (hours/day)</label><input id="su-ot" type="number" value="8" min="1" max="24" step="0.5" inputmode="decimal" oninput="this.value=this.value.replace(/[^0-9.]/g,'')"></div>
        <div class="lf"><label>Departments (comma separated)</label><input id="su-depts" value="General, Sales, Operations, Warehouse"></div>
        <div class="lerr" id="su-err3"></div>
        <div style="display:flex;gap:8px;margin-top:8px"><button class="btn" onclick="showSetupStep(2)">← Back</button><button class="lbtn" style="flex:1" onclick="setupStep4()">Next →</button></div>
      </div>
      <div id="setup-step-4" style="display:none">
        <div class="sec">Step 4 of 4 — Password recovery questions</div>
        <div class="setup-banner" style="margin-bottom:14px">🔒 These questions let you reset your password if you forget it. Answers are case-insensitive.</div>
        <div class="lf"><label>Security Question 1</label>
          <select id="su-q1" style="margin-bottom:6px"><option value="">-- Choose a question --</option><option>What was the name of your first pet?</option><option>What is your mother's maiden name?</option><option>What city were you born in?</option><option>What was the name of your primary school?</option><option>What is the name of the street you grew up on?</option><option>What was your childhood nickname?</option><option>What is your oldest sibling's middle name?</option><option>What was the make of your first car?</option></select>
          <input id="su-a1" placeholder="Your answer" autocomplete="off"></div>
        <div class="lf"><label>Security Question 2</label>
          <select id="su-q2" style="margin-bottom:6px"><option value="">-- Choose a question --</option><option>What was your favourite subject in school?</option><option>In what town did you meet your spouse/best friend?</option><option>What is the name of your favourite childhood friend?</option><option>What was the name of your first employer?</option><option>What was your childhood hero's name?</option><option>What is your paternal grandmother's maiden name?</option><option>What was the name of your first mobile phone network?</option><option>What was the name of the hospital where you were born?</option></select>
          <input id="su-a2" placeholder="Your answer" autocomplete="off"></div>
        <div class="lf"><label>Security Question 3</label>
          <select id="su-q3" style="margin-bottom:6px"><option value="">-- Choose a question --</option><option>What is the middle name of your youngest child?</option><option>What was the first concert you attended?</option><option>What is the name of the town your mother grew up in?</option><option>What was your childhood dream job?</option><option>What was the name of your first teacher?</option><option>What is the name of your favourite sports team?</option><option>What was your grandfather's occupation?</option><option>What was the first dish you ever learned to cook?</option></select>
          <input id="su-a3" placeholder="Your answer" autocomplete="off"></div>
        <div class="lerr" id="su-err4"></div>
        <div style="display:flex;gap:8px;margin-top:8px"><button class="btn" onclick="showSetupStep(3)">← Back</button><button class="lbtn" style="flex:1" id="su-finish-btn" onclick="finishSetup()">✓ Finish Setup</button></div>
        <div style="text-align:center;margin-top:10px"><button class="btn" style="width:100%" onclick="finishSetup(true)">Skip security questions (not recommended)</button></div>
      </div>
    </div>
  </div>
</div>

<!-- LOGIN -->
<div id="scr-login" class="screen">
  <div style="display:flex;align-items:center;justify-content:center;min-height:100vh;padding:24px">
    <div class="lbox">
      <div class="co-logo-wrap" id="l-logo-wrap" style="display:none"><img id="l-logo-img" class="co-logo-img" src="" alt="Company Logo"></div>
      <div class="llogo">CLOCKR PRO</div><div class="lsub" id="l-coname">Worker &amp; Admin Portal</div>
      <div class="role-grid">
        <div class="rtab sel" id="rt-w" onclick="pickRole('worker')"><div class="ri">👷</div><div class="rn">Worker</div><div class="rd">Clock in &amp; out</div></div>
        <div class="rtab" id="rt-a" onclick="pickRole('admin')"><div class="ri">🔐</div><div class="rn">Admin</div><div class="rd">Reports &amp; manage</div></div>
      </div>
      <div class="lf"><label>Your Name</label><input id="li-n" type="text" placeholder="Enter your full name" autocomplete="off" oninput="blockNumbers(this)" onblur="onNameBlur()" onkeydown="if(event.key==='Enter')doLogin()"></div>
      <div id="li-face-area" style="display:none">
        <div class="lf" style="margin-bottom:8px"><label>Face Verification</label>
          <div class="cam-wrap" id="li-cam-wrap" style="max-height:200px"><video id="li-video" autoplay playsinline muted style="max-height:200px;object-fit:cover"></video><div class="cam-overlay"><div class="cam-ring"></div></div></div>
          <canvas id="li-canvas" style="display:none"></canvas></div>
        <button class="btn bb2" style="width:100%;margin-bottom:8px" onclick="captureLoginFace()">📷 Capture Face to Verify</button>
        <div id="li-face-status" style="font-size:12px;color:var(--ink2);text-align:center;margin-bottom:8px"></div>
      </div>
      <div class="lf" id="li-pw-wrap" style="display:none"><label>Admin Password</label><input id="li-p" type="password" placeholder="Enter admin password" onkeydown="if(event.key==='Enter')doLogin()"></div>
      <button class="lbtn" id="li-btn" onclick="doLogin()">Enter</button>
      <div class="lerr" id="li-err"></div>
      <div id="li-forgot-wrap" style="display:none;text-align:center;margin-top:10px"><button onclick="startForgotPassword()" style="background:none;border:none;cursor:pointer;font-size:12px;color:var(--blue);text-decoration:underline;font-family:inherit">Forgot password? Answer security questions to reset</button></div>
    </div>
  </div>
</div>

<!-- WORKER SCREEN -->
<div id="scr-worker" class="screen">
  <div class="hdr"><div class="logo">CLOCKR <span>PRO</span></div><div class="hdr-r"><div class="lv" id="wlv">--:--:--</div><div class="rbadge rbw">WORKER</div><div style="font-size:12px;font-weight:600;color:var(--ink2)" id="w-uname"></div><div class="auto-timer" id="w-autologout" style="display:none"></div><button class="signout" onclick="logout()">Sign out</button></div></div>
  <div id="wn-area" style="padding:0 20px;max-width:960px;margin:0 auto"></div>
  <div class="main"><div class="page on">
    <div class="bigclk" id="w-bigclk">--:--:--</div><div class="bigdate" id="w-bigdate"></div>
    <div class="stbar" style="justify-content:center"><div class="pill p-out" id="w-pill"><span class="dot"></span>NOT CLOCKED IN</div><div id="w-stxt" style="font-size:13px;color:var(--ink2)">You are not clocked in.</div></div>
    <div class="irow"><select id="w-dept"><option value="">-- Department --</option></select><input id="w-note" type="text" placeholder="Shift note (optional)"></div>
    <div class="brow" style="justify-content:center">
      <button class="btn bg2" style="padding:11px 22px;font-size:14px" onclick="wPunch('in')"><span class="dot"></span> Clock In</button>
      <button class="btn br2" style="padding:11px 22px;font-size:14px" onclick="wPunch('out')">■ Clock Out</button>
      <button class="btn ba2" onclick="wPunch('break')">✈ Break</button>
      <button class="btn bb2" onclick="wPunch('resume')">▶ Resume</button>
    </div>
    <div style="height:1px;background:var(--border);margin:16px 0"></div>
    <div class="sec">My recent activity</div><div class="card-np" id="w-hist"></div>
  </div></div>
  <footer>CLOCKR PRO — Worker Portal · Auto-logout after 5 min inactivity</footer>
</div>

<!-- ADMIN SCREEN -->
<div id="scr-admin" class="screen">
  <div class="hdr"><div class="logo">CLOCKR <span>PRO</span></div><div class="hdr-r"><div class="lv" id="alv">--:--:--</div><div class="rbadge rba">ADMIN</div><div style="font-size:12px;font-weight:600;color:var(--ink2)" id="a-uname"></div>
    <div class="nav"><button class="nb on" onclick="showAPg('dash',this)">Dashboard</button><button class="nb" onclick="showAPg('log',this)">Log</button><button class="nb" onclick="showAPg('analytics',this)">Analytics</button><button class="nb" onclick="showAPg('team',this)">Team</button><button class="nb" onclick="showAPg('settings',this)">Settings</button><button class="nb" onclick="showAPg('install',this)">🚀 Install</button></div>
    <button class="signout" onclick="logout()">Sign out</button></div></div>
  <div id="an-area" style="padding:0 20px;max-width:960px;margin:0 auto"></div>
  <div class="main">
    <!-- DASHBOARD -->
    <div id="apg-dash" class="page on">
      <div class="rg"><div class="sb"><div class="slbl">Active now</div><div class="sval" id="s-act">0</div></div><div class="sb"><div class="slbl">On break</div><div class="sval" id="s-brk">0</div></div><div class="sb"><div class="slbl">Hours today</div><div class="sval" id="s-hrs">0.0</div></div><div class="sb"><div class="slbl">Total workers</div><div class="sval" id="s-wks">0</div></div><div class="sb"><div class="slbl">Late today</div><div class="sval" style="color:var(--amber)" id="s-late">—</div></div></div>
      <div class="sec">Currently clocked in</div>
      <div class="card-np"><table style="table-layout:fixed"><thead><tr><th style="width:26%">Worker</th><th style="width:14%">In at</th><th style="width:16%">Department</th><th style="width:14%">Duration</th><th style="width:16%">Status</th><th style="width:14%">Late?</th></tr></thead><tbody id="a-act"></tbody></table></div>
      <div class="sec" style="margin-top:6px">Recent notifications sent</div>
      <div class="card-np" id="a-notif-log" style="max-height:200px;overflow-y:auto"><div class="empty">No email notifications sent yet.</div></div>
    </div>
    <!-- LOG -->
    <div id="apg-log" class="page">
      <div class="sr"><input id="sr-n" placeholder="Search name..." oninput="renderLog()"><select id="sr-d" onchange="renderLog()"><option value="">All depts</option></select><select id="sr-t" onchange="renderLog()"><option value="">All types</option><option value="in">Clock in</option><option value="out">Clock out</option><option value="break">Break</option><option value="resume">Resume</option></select><input id="sr-dt" type="date" onchange="renderLog()" style="max-width:145px"><a id="csv-link" class="btn bb2" href="api/?action=export_csv" target="_blank">⬇ CSV</a><button class="btn br2" onclick="clrAll()">🗑 Clear All</button></div>
      <div class="card-np"><table style="table-layout:fixed"><thead><tr><th style="width:19%">Worker</th><th style="width:8%">Type</th><th style="width:12%">Time</th><th style="width:9%">Date</th><th style="width:11%">Dept</th><th style="width:9%">Hours</th><th style="width:10%">Late</th><th style="width:22%">Note</th></tr></thead><tbody id="a-log"></tbody></table></div>
      <div id="a-logmeta" style="font-size:12px;color:var(--ink2);padding:4px 0"></div>
    </div>
    <!-- ANALYTICS -->
    <div id="apg-analytics" class="page">
      <div class="rg"><div class="sb"><div class="slbl">Total entries</div><div class="sval" id="an-e">0</div></div><div class="sb"><div class="slbl">Hours logged</div><div class="sval" id="an-h">0.0</div></div><div class="sb"><div class="slbl">Avg shift</div><div class="sval" id="an-a">0.0h</div></div><div class="sb"><div class="slbl">Overtime flags</div><div class="sval ot" id="an-o">0</div></div></div>
      <div class="tabs"><button class="tab on" onclick="showATab('dept',this)">By department</button><button class="tab" onclick="showATab('leader',this)">Leaderboard</button><button class="tab" onclick="showATab('week',this)">This week</button></div>
      <div id="at-dept" class="card"></div><div id="at-leader" class="card-np" style="display:none"></div><div id="at-week" class="card" style="display:none"></div>
    </div>
    <!-- TEAM -->
    <div id="apg-team" class="page">
      <div class="sec">Team overview</div><div class="wg" id="a-wcards"></div>
      <div class="sec">Register worker</div>
      <div class="card">
        <div class="irow"><input id="wr-n" placeholder="Full name" autocomplete="off" oninput="blockNumbers(this)"><input id="wr-r" placeholder="Role / title" oninput="blockNumbers(this)"><select id="wr-d"></select></div>
        <div class="irow"><input id="wr-phone" type="tel" placeholder="Phone (optional, e.g. +233 24 000 0000)" inputmode="tel" oninput="blockLetters(this)"><input id="wr-email" type="email" placeholder="Worker email (optional)"></div>
        <div class="sec" style="margin-top:4px">Worker face photo (for login verification)</div>
        <div style="display:flex;gap:10px;align-items:flex-start;flex-wrap:wrap;margin-bottom:12px">
          <div style="flex:1;min-width:200px"><div class="cam-wrap" id="reg-cam-wrap" style="max-height:180px"><video id="reg-video" autoplay playsinline muted style="max-height:180px;object-fit:cover"></video><div class="cam-overlay"><div class="cam-ring"></div></div></div><canvas id="reg-canvas" style="display:none"></canvas></div>
          <div style="flex:1;min-width:140px"><button class="btn bb2" style="width:100%;margin-bottom:8px" onclick="startRegCam()">📷 Open Camera</button><button class="btn bg2" style="width:100%;margin-bottom:8px" id="reg-capture-btn" onclick="captureRegFace()" disabled>Capture Photo</button><div style="text-align:center;margin-bottom:8px;font-size:11px;color:var(--ink2)">— or —</div><label style="display:block;cursor:pointer"><div class="btn bb2" style="width:100%;justify-content:center">💾 Upload Photo</div><input type="file" accept="image/*" onchange="uploadRegFace(event)" style="display:none"></label><div id="reg-face-preview" style="margin-top:8px;text-align:center"></div></div>
        </div>
        <button class="btn bb2" onclick="addWorker()">+ Add Worker</button>
      </div>
    </div>
    <!-- SETTINGS -->
    <div id="apg-settings" class="page">
      <div class="sec">Company Logo</div>
      <div class="card">
        <div style="font-size:13px;color:var(--ink2);margin-bottom:12px;line-height:1.6">Upload your company logo. It will appear above the company name on the login page.</div>
        <div id="logo-preview-wrap" style="display:none;margin-bottom:12px;text-align:center"><img id="logo-preview-img" src="" alt="Logo" class="logo-circle-preview"><div style="font-size:11px;color:var(--green);margin-top:5px">✓ Logo set</div></div>
        <label style="cursor:pointer;display:block"><div class="logo-upload-zone"><div class="lu-icon">🏢</div><div class="lu-txt">Click to upload logo (PNG, JPG, SVG · max 2 MB)</div></div><input type="file" id="logo-file-input" accept="image/png,image/jpeg,image/svg+xml,image/webp" onchange="handleLogoUpload(event)" style="display:none"></label>
        <button class="btn br2" onclick="removeLogo()" style="margin-top:8px">🗑 Remove Logo</button>
        <div class="lerr" id="logo-err" style="min-height:14px;margin-top:6px"></div>
      </div>
      <div class="sec">Company</div>
      <div class="card"><div class="irow"><div style="flex:1"><div class="sec">Company name</div><input id="cfg-co" placeholder="My Company" oninput="blockNumbers(this)"></div><div style="flex:1"><div class="sec">Overtime threshold (hrs/day)</div><input id="cfg-ot" type="number" value="8" min="1" max="24" step="0.5" inputmode="decimal" oninput="this.value=this.value.replace(/[^0-9.]/g,'')"></div></div><button class="btn bb2" onclick="saveCompanySettings()">Save Company Settings</button></div>
      <div class="sec">Admin profile</div>
      <div class="card"><div class="irow"><div style="flex:1"><div class="sec">Admin display name</div><input id="cfg-adminname" placeholder="Admin name" oninput="blockNumbers(this)"></div></div><button class="btn bb2" onclick="saveAdminName()">Save name</button></div>
      <div class="sec">Late tracking</div>
      <div class="card">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;flex-wrap:wrap"><label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:13px;font-weight:600"><input type="checkbox" id="cfg-late-on" onchange="saveLate()" style="width:16px;height:16px;accent-color:var(--blue)">Enable late arrival tracking</label><span style="font-size:12px;color:var(--ink2)">(off by default)</span></div>
        <div style="font-size:12px;color:var(--ink2);margin-bottom:10px">Workers clocking in after expected time + grace period are flagged <span style="color:var(--amber);font-weight:600">LATE</span>.</div>
        <div class="irow"><div style="flex:1"><div class="sec">Default start time</div><input type="time" id="cfg-late-time" value="09:00" onchange="saveLate()"></div><div style="flex:1"><div class="sec">Grace period (minutes)</div><input type="number" id="cfg-late-grace" value="10" min="0" max="60" inputmode="numeric" oninput="this.value=this.value.replace(/[^0-9]/g,'');saveLate()"></div></div>
        <div class="sec">Per-day start time overrides (leave blank = use default above)</div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(120px,1fr));gap:8px;margin-bottom:8px">
          <div><div style="font-size:11px;color:var(--ink2);margin-bottom:3px">Monday</div><input type="time" id="cfg-late-1" onchange="saveLate()"></div>
          <div><div style="font-size:11px;color:var(--ink2);margin-bottom:3px">Tuesday</div><input type="time" id="cfg-late-2" onchange="saveLate()"></div>
          <div><div style="font-size:11px;color:var(--ink2);margin-bottom:3px">Wednesday</div><input type="time" id="cfg-late-3" onchange="saveLate()"></div>
          <div><div style="font-size:11px;color:var(--ink2);margin-bottom:3px">Thursday</div><input type="time" id="cfg-late-4" onchange="saveLate()"></div>
          <div><div style="font-size:11px;color:var(--ink2);margin-bottom:3px">Friday</div><input type="time" id="cfg-late-5" onchange="saveLate()"></div>
          <div><div style="font-size:11px;color:var(--ink2);margin-bottom:3px">Saturday</div><input type="time" id="cfg-late-6" onchange="saveLate()"></div>
          <div><div style="font-size:11px;color:var(--ink2);margin-bottom:3px">Sunday</div><input type="time" id="cfg-late-0" onchange="saveLate()"></div>
        </div>
      </div>
      <div class="sec">Email notifications (EmailJS)</div>
      <div class="card">
        <div class="setup-banner" style="margin-bottom:12px">✉ Notifications sent when workers clock in/out. Requires a free <a href="https://emailjs.com" target="_blank" style="color:var(--amber)">EmailJS</a> account.<br>Template variables: <code>{{worker_name}}</code>, <code>{{worker_phone}}</code>, <code>{{worker_email}}</code>, <code>{{event_type}}</code>, <code>{{event_time}}</code>, <code>{{department}}</code>, <code>{{note}}</code></div>
        <div class="irow"><div style="flex:1"><div class="sec">Admin email address</div><input id="cfg-email" type="email" placeholder="admin@company.com"></div><div style="flex:1"><div class="sec">EmailJS Public Key</div><input id="cfg-ejskey" placeholder="Your public key"></div></div>
        <div class="irow"><div style="flex:1"><div class="sec">Service ID</div><input id="cfg-ejssvc" placeholder="service_xxxxxx"></div><div style="flex:1"><div class="sec">Template ID</div><input id="cfg-ejstpl" placeholder="template_xxxxxx"></div></div>
        <div style="display:flex;gap:8px;flex-wrap:wrap"><button class="btn bb2" onclick="saveEmailSettings()">Save Email Settings</button><button class="btn ba2" onclick="testEmail()">✉ Send test email</button></div>
      </div>
      <div class="sec">Password recovery questions</div>
      <div class="card">
        <div style="font-size:13px;color:var(--ink2);margin-bottom:12px;line-height:1.6">Set or update your 3 security questions for password recovery. <span id="sq-status-badge" style="margin-left:6px"></span></div>
        <div class="lf"><label>Question 1</label><select id="sq-q1" style="margin-bottom:6px"><option value="">-- Choose --</option><option>What was the name of your first pet?</option><option>What is your mother's maiden name?</option><option>What city were you born in?</option><option>What was the name of your primary school?</option><option>What is the name of the street you grew up on?</option><option>What was your childhood nickname?</option><option>What is your oldest sibling's middle name?</option><option>What was the make of your first car?</option></select><input id="sq-a1" placeholder="Your answer" autocomplete="off"></div>
        <div class="lf"><label>Question 2</label><select id="sq-q2" style="margin-bottom:6px"><option value="">-- Choose --</option><option>What was your favourite subject in school?</option><option>In what town did you meet your spouse/best friend?</option><option>What is the name of your favourite childhood friend?</option><option>What was the name of your first employer?</option><option>What was your childhood hero's name?</option><option>What is your paternal grandmother's maiden name?</option><option>What was the name of your first mobile phone network?</option><option>What was the name of the hospital where you were born?</option></select><input id="sq-a2" placeholder="Your answer" autocomplete="off"></div>
        <div class="lf"><label>Question 3</label><select id="sq-q3" style="margin-bottom:6px"><option value="">-- Choose --</option><option>What is the middle name of your youngest child?</option><option>What was the first concert you attended?</option><option>What is the name of the town your mother grew up in?</option><option>What was your childhood dream job?</option><option>What was the name of your first teacher?</option><option>What is the name of your favourite sports team?</option><option>What was your grandfather's occupation?</option><option>What was the first dish you ever learned to cook?</option></select><input id="sq-a3" placeholder="Your answer" autocomplete="off"></div>
        <div class="lerr" id="sq-err" style="min-height:14px"></div>
        <button class="btn bb2" onclick="saveSecurityQuestions()">🔒 Save Security Questions</button>
      </div>
      <div class="sec">Change admin password</div>
      <div class="card"><div class="irow"><div style="flex:1"><div class="sec">Current password</div><input id="cp-cur" type="password" placeholder="Current password"></div><div style="flex:1"><div class="sec">New password</div><input id="cp-new" type="password" placeholder="New password"></div><div style="flex:1"><div class="sec">Confirm</div><input id="cp-con" type="password" placeholder="Confirm new password"></div></div><button class="btn bb2" onclick="changePass()">Update password</button></div>
      <div class="sec">Departments</div>
      <div class="card"><div class="irow"><input id="d-new" placeholder="New department name" oninput="blockNumbers(this)" onkeydown="if(event.key==='Enter')addDept()"><button class="btn bb2" onclick="addDept()">Add</button></div><div id="d-list" style="display:flex;flex-wrap:wrap;gap:4px;margin-top:4px"></div></div>
      <div class="sec">Worker Registration</div>
      <div class="card"><div style="display:flex;align-items:center;gap:10px;margin-bottom:10px;flex-wrap:wrap"><label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:13px;font-weight:600"><input type="checkbox" id="cfg-openreg" onchange="saveOpenReg()" style="width:16px;height:16px;accent-color:var(--blue)">Allow new workers to register &amp; log in</label></div><div style="font-size:12px;color:var(--ink2);line-height:1.6"><strong>Enabled:</strong> Any name typed at login can clock in (open registration).<br><strong>Disabled:</strong> Only workers already in the Team roster can log in. Disable once all team members are set up.</div></div>
      <div class="sec">Auto-logout (workers)</div>
      <div class="card"><div class="irow"><div style="flex:2"><div class="sec">Auto-logout workers after (minutes of inactivity)</div><input id="cfg-alout" type="number" value="5" min="1" max="60" inputmode="numeric" oninput="this.value=this.value.replace(/[^0-9]/g,'')"></div><div style="flex:1;font-size:12px;color:var(--ink2);padding-top:20px">Workers are automatically signed out after inactivity.</div></div><button class="btn bb2" onclick="saveAutoLogout()">Save</button></div>
      <div class="sec">Data</div>
      <div class="card"><div style="display:flex;gap:8px;flex-wrap:wrap"><a class="btn bb2" href="api/?action=export_csv" target="_blank">⬇ Export CSV</a><button class="btn br2" onclick="clrAll()">🗑 Clear all records</button></div></div>
    </div>
    <!-- INSTALL -->
    <div id="apg-install" class="page">
      <div class="sec">Install as desktop / mobile app</div>
      <div class="card"><p style="font-size:13px;color:var(--ink2);margin-bottom:14px">CLOCKR PRO can be pinned as a desktop or home-screen shortcut so it opens like a native app.</p>
        <div class="install-steps"><strong>Chrome / Edge (Windows &amp; Mac):</strong><br>1. Open this page in Chrome or Edge<br>2. Click the <code>⋮</code> menu (top right)<br>3. Select <code>Save and share</code> → <code>Create shortcut…</code><br>4. Tick <code>Open as window</code> → click <code>Create</code><br>5. A desktop icon is created — double-click to launch<br><br><strong>Safari (Mac):</strong><br>1. Open in Safari → <code>File</code> → <code>Add to Dock</code><br><br><strong>iPhone / Android:</strong><br>1. Open in Safari / Chrome<br>2. Tap Share → <code>Add to Home Screen</code><br>3. Tap <code>Add</code> — icon appears on your home screen</div>
      </div>
      <div class="sec">About data storage</div>
      <div class="card install-steps">All data is stored securely in your <strong>MySQL database</strong> on the server. This means:<br>✓ Data is accessible from any device or browser<br>✓ Data persists even if browser cache is cleared<br>✓ Multiple devices can use the system simultaneously<br>⚠ Regular database backups are strongly recommended<br>⚠ Export CSV regularly as an additional human-readable backup</div>
    </div>
  </div>
  <footer>CLOCKR PRO — Admin Panel · Data stored securely in MySQL</footer>
</div>

<!-- Worker Edit Modal -->
<div id="edit-modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:999;align-items:center;justify-content:center;padding:20px">
  <div style="background:var(--card);border:1px solid var(--border);border-radius:16px;padding:28px 24px;width:100%;max-width:460px;max-height:90vh;overflow-y:auto">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px"><div style="font-size:16px;font-weight:700;color:var(--ink)">✏ Edit Worker Profile</div><button onclick="closeEditModal()" style="background:none;border:none;font-size:20px;cursor:pointer;color:var(--ink2);line-height:1">×</button></div>
    <div class="lf"><label>Full Name</label><input id="em-name" type="text" placeholder="Full name" oninput="blockNumbers(this)"></div>
    <div class="lf"><label>Role / Title</label><input id="em-role" type="text" placeholder="Role / title" oninput="blockNumbers(this)"></div>
    <div class="lf"><label>Department</label><select id="em-dept"></select></div>
    <div class="lf"><label>Phone Number</label><input id="em-phone" type="tel" placeholder="+233 24 000 0000" inputmode="tel" oninput="blockLetters(this)"></div>
    <div class="lf"><label>Email Address</label><input id="em-email" type="email" placeholder="worker@email.com"></div>
    <div class="lf"><label>Status</label><select id="em-status"><option value="active">Active — can log in</option><option value="disabled">Disabled — cannot log in</option></select></div>
    <div class="lf"><label>Update Face Photo (optional)</label>
      <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:4px"><button class="btn bb2" onclick="startEditCam()" style="flex:1">📷 Camera</button><label style="flex:1;cursor:pointer"><div class="btn bb2" style="justify-content:center">💾 Upload</div><input type="file" accept="image/*" onchange="uploadEditFace(event)" style="display:none"></label></div>
      <div class="cam-wrap" id="em-cam-wrap" style="max-height:160px;margin-top:8px;display:none"><video id="em-video" autoplay playsinline muted style="max-height:160px;object-fit:cover"></video></div>
      <canvas id="em-canvas" style="display:none"></canvas>
      <div id="em-face-preview" style="text-align:center;margin-top:6px"></div>
      <button id="em-capture-btn" class="btn bg2" onclick="captureEditFace()" style="width:100%;margin-top:6px;display:none">Capture Photo</button>
    </div>
    <div style="display:flex;gap:8px;margin-top:6px"><button class="btn" onclick="closeEditModal()" style="flex:1">Cancel</button><button class="btn bb2" onclick="saveWorkerEdit()" style="flex:2">✓ Save Changes</button></div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js"></script>

<!-- Forgot Password Screens -->
<div id="scr-forgot1" class="screen reset-screen">
  <div class="rbox"><div class="llogo">CLOCKR PRO</div><div class="lsub">Password Recovery — Step 1 of 3</div><div class="step-dots"><div class="step-dot on"></div><div class="step-dot"></div><div class="step-dot"></div></div>
    <div class="sec">Confirm your identity</div><div style="font-size:13px;color:var(--ink2);margin-bottom:16px;line-height:1.6">Enter your admin name exactly as you set it up.</div>
    <div class="lf"><label>Admin Full Name</label><input id="fp-name" type="text" placeholder="Enter your admin name" autocomplete="off" oninput="blockNumbers(this)" onkeydown="if(event.key==='Enter')fpStep1Next()"></div>
    <div class="lerr" id="fp-err1"></div><button class="lbtn" onclick="fpStep1Next()">Continue →</button>
    <div style="text-align:center;margin-top:12px"><button onclick="showScr('scr-login');pickRole('admin')" style="background:none;border:none;cursor:pointer;font-size:12px;color:var(--ink2);font-family:inherit">← Back to login</button></div>
    <div id="fp-no-questions-msg" style="display:none;margin-top:14px;background:var(--abg);border:1px solid var(--abr);border-radius:9px;padding:13px 15px;font-size:13px;color:var(--amber);line-height:1.6">⚠ No security questions were set up. Contact your server administrator to reset the password directly in the database.</div>
  </div>
</div>
<div id="scr-forgot2" class="screen reset-screen">
  <div class="rbox"><div class="llogo">CLOCKR PRO</div><div class="lsub">Password Recovery — Step 2 of 3</div><div class="step-dots"><div class="step-dot done"></div><div class="step-dot on"></div><div class="step-dot"></div></div>
    <div class="sec">Answer your security questions</div><div style="font-size:13px;color:var(--ink2);margin-bottom:16px;line-height:1.6">Answer all three questions correctly. Answers are not case-sensitive.</div>
    <div id="fp-questions-area"></div>
    <div id="fp-attempts-msg" style="display:none;font-size:12px;color:var(--amber);text-align:center;margin-bottom:8px"></div>
    <div class="lerr" id="fp-err2"></div><button class="lbtn" onclick="fpStep2Check()">Verify Answers →</button>
    <div style="text-align:center;margin-top:12px"><button onclick="showScr('scr-forgot1')" style="background:none;border:none;cursor:pointer;font-size:12px;color:var(--ink2);font-family:inherit">← Back</button></div>
  </div>
</div>
<div id="scr-forgot3" class="screen reset-screen">
  <div class="rbox"><div class="llogo">CLOCKR PRO</div><div class="lsub">Password Recovery — Step 3 of 3</div><div class="step-dots"><div class="step-dot done"></div><div class="step-dot done"></div><div class="step-dot on"></div></div>
    <div class="sec">Set a new password</div><div style="font-size:13px;color:var(--ink2);margin-bottom:16px;line-height:1.6">Your identity has been verified. Choose a strong new password.</div>
    <div class="lf"><label>New Password (min 4 chars)</label><input id="fp-np" type="password" placeholder="New password" onkeydown="if(event.key==='Enter')fpStep3Save()"></div>
    <div class="lf"><label>Confirm New Password</label><input id="fp-np2" type="password" placeholder="Repeat new password" onkeydown="if(event.key==='Enter')fpStep3Save()"></div>
    <div class="lerr" id="fp-err3"></div><button class="lbtn" onclick="fpStep3Save()">✓ Save New Password</button>
    <div style="text-align:center;margin-top:12px"><button onclick="showScr('scr-forgot2')" style="background:none;border:none;cursor:pointer;font-size:12px;color:var(--ink2);font-family:inherit">← Back</button></div>
  </div>
</div>
<div id="scr-forgot-ok" class="screen reset-screen">
  <div class="rbox"><div class="reset-success"><div class="icon">🔓</div><h3>Password Reset!</h3><p>Your admin password has been successfully changed.<br>You can now log in with your new password.</p><button class="lbtn" style="margin-top:22px" onclick="showScr('scr-login');pickRole('admin')">Go to Login →</button></div></div>
</div>
<script>
const API='api/';
/** Same djb2-style hash as the original CLOCKR demo (answers stored hashed). */
function hashAnswer(str){
  let h=0;
  const s=(str||'').toLowerCase().replace(/\s+/g,' ').trim();
  for(let i=0;i<s.length;i++){h=((h<<5)-h)+s.charCodeAt(i);h|=0;}
  return h.toString(36);
}
async function api(action,data={},method='POST'){
  try{
    let url=API+'?action='+action;
    const opts={method,headers:{'Content-Type':'application/json'},credentials:'same-origin'};
    if(method==='POST')opts.body=JSON.stringify(data);
    else if(Object.keys(data).length)url+='&'+new URLSearchParams(data).toString();
    const r=await fetch(url,opts);const j=await r.json();
    if(!r.ok)throw new Error(j.error||'Server error');return j;
  }catch(e){throw e;}
}
let appCfg={company:'',ot:8,autoLogout:5,openReg:true,lateOn:false,lateTime:'09:00',lateGrace:10,lateDays:{},depts:['General'],logo:'',ejsKey:'',ejsSvc:'',ejsTpl:'',adminEmail:'',secQ:[]};
let logs=[],workers=[],notifLog=[];
let user='',role='',selRole='worker';
let camStream=null,regCamStream=null,editCamStream=null;
let regFaceData='',loginFaceData='',editFaceData=null;
let autoLogoutTimer=null,autoLogoutSeconds=0;
let curATab='dept',editingWorkerId=-1,fpQuestions=[],fpAttempts=0;

async function init(){
  try{
    const pub=await api('get_public_config',{},'GET');
    if(!pub.setup_complete){hideLoader();showScr('scr-setup');return;}
    updateLoginUI(pub);
    const sess=await api('get_session',{},'GET');
    if(sess.role){user=sess.name;role=sess.role;if(role==='admin'){hideLoader();enterAdmin();}else{hideLoader();enterWorker();}}
    else{hideLoader();showScr('scr-login');}
  }catch(e){hideLoader();showScr('scr-login');}
}
function hideLoader(){document.getElementById('loading-overlay').style.display='none';}
function showScr(id){document.querySelectorAll('.screen').forEach(s=>s.classList.remove('on'));const el=document.getElementById(id);if(el)el.classList.add('on');}

function updateLoginUI(pub){
  const cname=pub.company_name||pub.company||'';
  const clogo=pub.company_logo||pub.logo||'';
  const co=document.getElementById('l-coname');if(co&&cname)co.textContent=cname+' — Staff Portal';
  const lw=document.getElementById('l-logo-wrap'),li=document.getElementById('l-logo-img');
  if(lw&&li){if(clogo){li.src=clogo;lw.style.display='block';}else lw.style.display='none';}
}
function pickRole(r){
  selRole=r;
  document.getElementById('rt-w').classList.toggle('sel',r==='worker');
  document.getElementById('rt-a').classList.toggle('sel',r==='admin');
  document.getElementById('li-pw-wrap').style.display=r==='admin'?'block':'none';
  document.getElementById('li-forgot-wrap').style.display=r==='admin'?'block':'none';
  document.getElementById('li-face-area').style.display='none';
  document.getElementById('li-err').textContent='';loginFaceData='';
  if(r==='worker')stopLoginCam();
}
async function onNameBlur(){
  if(selRole!=='worker')return;const name=document.getElementById('li-n').value.trim();if(!name)return;
  try{const r=await fetch(API+'?action=worker_face&name='+encodeURIComponent(name),{credentials:'same-origin'});const j=await r.json();const fd=j.faceData||j.face_data;if(fd&&String(fd).length>50){document.getElementById('li-face-area').style.display='block';startLoginCam();document.getElementById('li-face-status').textContent='Position your face in the circle and capture.';}else document.getElementById('li-face-area').style.display='none';}catch(e){}
}
async function doLogin(){
  const name=document.getElementById('li-n').value.trim(),pass=document.getElementById('li-p').value;
  const err=document.getElementById('li-err'),btn=document.getElementById('li-btn');
  if(!name){err.textContent='Please enter your name.';return;}
  btn.disabled=true;btn.textContent='Please wait…';err.textContent='';
  try{
    const res=await api('login',{role:selRole,name,pass,faceData:loginFaceData||'',face_data:loginFaceData||''});
    user=res.name;role=res.role;document.getElementById('li-p').value='';stopLoginCam();loginFaceData='';
    if(role==='admin')enterAdmin();else enterWorker();
  }catch(e){err.innerHTML=e.message||'Login failed.';document.getElementById('li-p').value='';loginFaceData='';}
  finally{btn.disabled=false;btn.textContent='Enter';}
}
async function logout(){
  stopLoginCam();stopRegCam();stopEditCam();clearAutoLogout();
  await api('logout').catch(()=>{});user='';role='';loginFaceData='';
  try{const pub=await api('get_public_config',{},'GET');updateLoginUI(pub);}catch(e){}
  showScr('scr-login');pickRole('worker');
}
function startForgotPassword(){document.getElementById('fp-name').value='';document.getElementById('fp-err1').textContent='';document.getElementById('fp-no-questions-msg').style.display='none';showScr('scr-forgot1');}

async function enterAdmin(){showScr('scr-admin');document.getElementById('a-uname').textContent=user;await loadAdminData();adminRefresh();}
async function loadAdminData(){
  try{
    const[s,w,l,n]=await Promise.all([api('get_settings',{},'GET'),api('get_workers',{},'GET'),api('get_logs',{},'GET'),api('get_notif_log',{},'GET')]);
    appCfg.company=s.company_name||s.company||'';appCfg.ot=parseFloat(s.overtime_hours||s.ot)||8;appCfg.autoLogout=parseInt(s.auto_logout_mins||s.autoLogout)||5;
    appCfg.openReg=s.openReg===true||s.open_registration==='1'||s.open_registration===1||s.open_registration===true;
    appCfg.lateOn=s.lateOn===true||s.late_tracking_on==='1'||s.late_tracking_on===1||s.late_tracking_on===true;
    appCfg.lateTime=s.late_time||s.lateTime||'09:00';appCfg.lateGrace=parseInt(s.late_grace_mins||s.lateGrace)||10;appCfg.lateDays=s.late_days||s.lateDays||{};
    appCfg.depts=s.departments||s.depts||['General'];appCfg.logo=s.company_logo||s.logo||'';
    appCfg.ejsKey=s.emailjs_key||s.ejsKey||'';appCfg.ejsSvc=s.emailjs_svc||s.ejsSvc||'';appCfg.ejsTpl=s.emailjs_tpl||s.ejsTpl||'';appCfg.adminEmail=s.admin_email||s.email||'';
    appCfg.secQ=s.security_questions||s.sq||[];workers=w;logs=l;notifLog=n;popDepts();initEmailJS();
  }catch(e){console.error(e);}
}
async function enterWorker(){
  showScr('scr-worker');document.getElementById('w-uname').textContent=user;
  try{const r=await fetch(API+'?action=get_settings',{credentials:'same-origin'});const s=await r.json();appCfg.depts=s.departments||s.depts||['General'];appCfg.lateOn=s.lateOn===true||s.late_tracking_on==='1';appCfg.lateTime=s.late_time||s.lateTime||'09:00';appCfg.lateGrace=parseInt(s.late_grace_mins||s.lateGrace)||10;appCfg.lateDays=s.late_days||s.lateDays||{};appCfg.autoLogout=parseInt(s.auto_logout_mins||s.autoLogout)||5;appCfg.ejsKey=s.emailjs_key||s.ejsKey||'';appCfg.ejsSvc=s.emailjs_svc||s.ejsSvc||'';appCfg.ejsTpl=s.emailjs_tpl||s.ejsTpl||'';appCfg.adminEmail=s.admin_email||s.email||'';appCfg.company=s.company_name||s.company||'';initEmailJS();}catch(e){}
  popDepts(['w-dept']);wRefresh();startAutoLogout();
}

function initEmailJS(){if(appCfg.ejsKey&&typeof emailjs!=='undefined'){try{emailjs.init({publicKey:appCfg.ejsKey});}catch(e){}}}
function sendEmail(workerName,eventType,dept,note){
  if(!appCfg.ejsKey||!appCfg.ejsSvc||!appCfg.ejsTpl||!appCfg.adminEmail)return;
  const wkr=workers.find(x=>x.name.toLowerCase()===workerName.toLowerCase());
  const params={to_email:appCfg.adminEmail,admin_name:user||'Admin',worker_name:workerName,worker_phone:wkr&&wkr.phone?wkr.phone:'—',worker_email:wkr&&wkr.email?wkr.email:'—',event_type:eventType,event_time:new Date().toLocaleString(),department:dept||'—',note:note||'—',company:appCfg.company||'Your Company'};
  try{emailjs.send(appCfg.ejsSvc,appCfg.ejsTpl,params).then(()=>logNotif(workerName,eventType,true)).catch(()=>logNotif(workerName,eventType,false));}catch(e){}
}
function logNotif(worker,event,sent){api('log_notif',{worker,event,sent}).catch(()=>{});if(role==='admin')api('get_notif_log',{},'GET').then(n=>{notifLog=n;rdrNotifLog();}).catch(()=>{});}
async function testEmail(){if(!appCfg.ejsKey||!appCfg.ejsSvc||!appCfg.ejsTpl||!appCfg.adminEmail){aN('Please fill in all EmailJS fields and save them first.','d');return;}initEmailJS();sendEmail('Test Worker','clock-in (TEST)','General','This is a test notification from CLOCKR PRO');aN('Test email sent! Check your inbox (may take a minute).','i');}

async function startLoginCam(){stopLoginCam();try{camStream=await navigator.mediaDevices.getUserMedia({video:{facingMode:'user'}});const v=document.getElementById('li-video');if(v)v.srcObject=camStream;}catch(e){document.getElementById('li-face-status').textContent='Camera unavailable — login without face verification.';}}
function stopLoginCam(){if(camStream){camStream.getTracks().forEach(t=>t.stop());camStream=null;}const v=document.getElementById('li-video');if(v)v.srcObject=null;}
function captureLoginFace(){const v=document.getElementById('li-video'),c=document.getElementById('li-canvas');if(!v||!v.srcObject){document.getElementById('li-face-status').textContent='Camera not running.';return;}c.width=v.videoWidth||320;c.height=v.videoHeight||240;c.getContext('2d').drawImage(v,0,0);loginFaceData=c.toDataURL('image/jpeg',0.7);document.getElementById('li-face-status').textContent='✓ Photo captured. Ready to login.';}
async function startRegCam(){stopRegCam();try{regCamStream=await navigator.mediaDevices.getUserMedia({video:{facingMode:'user'}});const v=document.getElementById('reg-video');if(v)v.srcObject=regCamStream;document.getElementById('reg-capture-btn').disabled=false;}catch(e){aN('Camera unavailable. Please upload a photo instead.','d');}}
function stopRegCam(){if(regCamStream){regCamStream.getTracks().forEach(t=>t.stop());regCamStream=null;}const v=document.getElementById('reg-video');if(v)v.srcObject=null;const b=document.getElementById('reg-capture-btn');if(b)b.disabled=true;}
function captureRegFace(){const v=document.getElementById('reg-video'),c=document.getElementById('reg-canvas');if(!v||!v.srcObject){aN('Camera not running.','d');return;}c.width=v.videoWidth||320;c.height=v.videoHeight||240;c.getContext('2d').drawImage(v,0,0);regFaceData=c.toDataURL('image/jpeg',0.7);showRegPreview(regFaceData);stopRegCam();}
function uploadRegFace(e){const f=e.target.files[0];if(!f)return;const r=new FileReader();r.onload=ev=>{regFaceData=ev.target.result;showRegPreview(regFaceData);};r.readAsDataURL(f);}
function showRegPreview(data){const el=document.getElementById('reg-face-preview');if(el)el.innerHTML=`<img src="${data}" class="face-preview"><div style="font-size:11px;color:var(--green);margin-top:4px">✓ Photo ready</div>`;}
async function startEditCam(){stopEditCam();const wrap=document.getElementById('em-cam-wrap'),btn=document.getElementById('em-capture-btn');try{editCamStream=await navigator.mediaDevices.getUserMedia({video:{facingMode:'user'}});const v=document.getElementById('em-video');if(v)v.srcObject=editCamStream;if(wrap)wrap.style.display='block';if(btn)btn.style.display='';}catch(e){aN('Camera unavailable.','d');}}
function stopEditCam(){if(editCamStream){editCamStream.getTracks().forEach(t=>t.stop());editCamStream=null;}const v=document.getElementById('em-video');if(v)v.srcObject=null;const wrap=document.getElementById('em-cam-wrap');if(wrap)wrap.style.display='none';const btn=document.getElementById('em-capture-btn');if(btn)btn.style.display='none';}
function captureEditFace(){const v=document.getElementById('em-video'),c=document.getElementById('em-canvas');if(!v||!v.srcObject){aN('Camera not running.','d');return;}c.width=v.videoWidth||320;c.height=v.videoHeight||240;c.getContext('2d').drawImage(v,0,0);editFaceData=c.toDataURL('image/jpeg',0.7);const prev=document.getElementById('em-face-preview');if(prev)prev.innerHTML=`<img src="${editFaceData}" class="face-preview"><div style="font-size:11px;color:var(--green)">✓ New photo ready</div>`;stopEditCam();}
function uploadEditFace(e){const f=e.target.files[0];if(!f)return;const r=new FileReader();r.onload=ev=>{editFaceData=ev.target.result;const prev=document.getElementById('em-face-preview');if(prev)prev.innerHTML=`<img src="${editFaceData}" class="face-preview"><div style="font-size:11px;color:var(--green)">✓ Photo ready</div>`;};r.readAsDataURL(f);}

function getExpectedStart(ts){if(!appCfg.lateOn)return null;const d=new Date(parseInt(ts)),dow=d.getDay();const timeStr=(appCfg.lateDays&&appCfg.lateDays[dow])||appCfg.lateTime||'09:00';const[hh,mm]=timeStr.split(':').map(Number);const exp=new Date(d);exp.setHours(hh,mm+(appCfg.lateGrace||10),0,0);return exp.getTime();}
function isLate(ts){const exp=getExpectedStart(ts);return exp?parseInt(ts)>exp:false;}
function lateMin(ts){const exp=getExpectedStart(ts);return exp&&parseInt(ts)>exp?Math.round((parseInt(ts)-exp)/60000):0;}

function fmt(ts){return new Date(parseInt(ts)).toLocaleTimeString([],{hour:'2-digit',minute:'2-digit',second:'2-digit',hour12:false});}
function fmtD(ts){return new Date(parseInt(ts)).toLocaleDateString([],{day:'2-digit',month:'short',year:'2-digit'});}
function ini(n){return(n||'').trim().split(' ').map(w=>w[0]||'').join('').toUpperCase().slice(0,2)||'?';}
function hrs(ms){return(ms/3600000).toFixed(1);}
function hrsF(ms){const h=Math.floor(ms/3600000),m=Math.floor((ms%3600000)/60000);return h+'h '+m+'m';}
function calcH(entries){
  const byN={};entries.forEach(l=>{const k=l.worker_name.toLowerCase();if(!byN[k])byN[k]=[];byN[k].push(l);});
  let t=0;Object.values(byN).forEach(ents=>{ents.sort((a,b)=>parseInt(a.log_ts)-parseInt(b.log_ts));let li=null;ents.forEach(e=>{if(e.log_type==='in')li=parseInt(e.log_ts);else if((e.log_type==='out'||e.log_type==='break')&&li){t+=parseInt(e.log_ts)-li;li=null;}});});return t/3600000;
}
function wkSt(name){const lc=name.toLowerCase();const e=logs.find(l=>l.worker_name.toLowerCase()===lc);return e?e.log_type:'out';}

async function wPunch(type){
  const dept=document.getElementById('w-dept').value||'General',note=document.getElementById('w-note').value.trim();
  try{
    const res=await api('punch',{type,dept,note});document.getElementById('w-note').value='';
    let msg={in:'Clocked in. Have a great shift!',out:'Clocked out. See you next time!',break:'Break started. Your shift continues when you resume.',resume:'Welcome back! You are clocked in and your shift has resumed.'}[type]||'Done.';
    let tone='s';
    if(type==='in'&&isLate(res.ts)){const m2=lateMin(res.ts);msg='Clocked in — you are '+m2+' minute'+(m2!==1?'s':'')+' late today.';tone='w';}
    wN(msg,tone);initEmailJS();sendEmail(user,type,dept,note);wRefresh();
  }catch(e){wN(e.message||'Error.','d');}
}
async function wRefresh(){
  try{
    const myLogs=await api('get_my_logs',{},'GET');
    const st=myLogs.length?myLogs[0].log_type:'out';
    const pill=document.getElementById('w-pill'),txt=document.getElementById('w-stxt');
    if(st==='in'){const elapsed=Date.now()-parseInt(myLogs[0].log_ts);pill.className='pill p-in';pill.innerHTML='<span class="dot"></span>CLOCKED IN';txt.textContent='Clocked in at '+fmt(myLogs[0].log_ts)+' ('+hrsF(elapsed)+' elapsed)';}
    else if(st==='break'){pill.className='pill p-br';pill.innerHTML='<span class="dot"></span>ON BREAK';txt.textContent='Break started at '+fmt(myLogs[0].log_ts)+'.';}
    else{pill.className='pill p-out';pill.innerHTML='<span class="dot"></span>NOT CLOCKED IN';txt.textContent=myLogs.length?'Last activity: '+fmtD(myLogs[0].log_ts):'No shifts recorded yet.';}
    const el=document.getElementById('w-hist');
    if(!myLogs.length){el.innerHTML='<div class="empty">No shift history yet.</div>';return;}
    const tb={in:'<span class="bge ge">in</span>',out:'<span class="bge ne">out</span>',break:'<span class="bge ae">break</span>',resume:'<span class="bge be">resume</span>'};
    el.innerHTML='<div style="padding:0 16px">'+myLogs.map((l,idx)=>{
      let extra='';if(l.log_type==='out'||l.log_type==='break'){for(let i=idx+1;i<myLogs.length;i++){if(myLogs[i].log_type==='in'){extra=`<span class="bge ne mn">${hrs(parseInt(l.log_ts)-parseInt(myLogs[i].log_ts))}h</span>`;break;}}}
      return`<div class="srow"><div style="display:flex;align-items:center;gap:8px">${tb[l.log_type]||l.log_type}<span class="mn" style="color:var(--ink2)">${fmt(l.log_ts)}</span><span style="color:var(--ink3);font-size:12px">${fmtD(l.log_ts)}</span>${l.department?`<span class="bge be">${l.department}</span>`:''}</div><div style="display:flex;align-items:center;gap:6px">${extra}${l.note?`<span style="font-size:11px;color:var(--ink3)">${l.note}</span>`:''}</div></div>`;
    }).join('')+'</div>';
  }catch(e){}
}

function adminRefresh(){rdrDash();renderLog();renderAnalytics();renderTeam();rdrNotifLog();initAdminSettings();}

function rdrDash(){
  const today=new Date().toDateString();const seen=new Set(),active=new Set(),onBrk=new Set();
  logs.forEach(l=>seen.add(l.worker_name.toLowerCase()));
  seen.forEach(n=>{const s=wkSt(n);if(s==='in')active.add(n);if(s==='break')onBrk.add(n);});
  document.getElementById('s-act').textContent=active.size;document.getElementById('s-brk').textContent=onBrk.size;
  document.getElementById('s-hrs').textContent=calcH(logs.filter(l=>new Date(parseInt(l.log_ts)).toDateString()===today)).toFixed(1);
  document.getElementById('s-wks').textContent=seen.size;
  if(appCfg.lateOn){const todayIns=logs.filter(l=>l.log_type==='in'&&new Date(parseInt(l.log_ts)).toDateString()===today);const seenLate=new Set();let lc=0;todayIns.forEach(l=>{const k=l.worker_name.toLowerCase();if(!seenLate.has(k)){seenLate.add(k);if(isLate(l.log_ts))lc++;}});document.getElementById('s-late').textContent=lc;}
  else{document.getElementById('s-late').textContent='OFF';}
  const body=document.getElementById('a-act'),actL=[],seenA=new Set();
  logs.forEach(l=>{const n=l.worker_name.toLowerCase();if(!seenA.has(n)){seenA.add(n);if(l.log_type==='in'||l.log_type==='break')actL.push(l);}});
  if(!actL.length){body.innerHTML='<tr><td colspan="6"><div class="empty">No workers currently clocked in.</div></td></tr>';return;}
  body.innerHTML=actL.map(l=>{
    const d=parseFloat(((Date.now()-parseInt(l.log_ts))/3600000).toFixed(1)),isOT=d>=appCfg.ot;
    const w=workers.find(x=>x.name.toLowerCase()===l.worker_name.toLowerCase());
    const avEl=w&&w.face_data?`<img src="${w.face_data}" class="av-img">`:`<div class="av">${ini(l.worker_name)}</div>`;
    const sb=l.log_type==='break'?'<span class="bge ae">Break</span>':'<span class="bge ge">Active</span>';
    const lateBadge=appCfg.lateOn?(isLate(l.log_ts)?`<span class="bge ae">+${lateMin(l.log_ts)}m late</span>`:'<span class="bge ge">On time</span>'):'<span class="bge ne">N/A</span>';
    return`<tr><td><div class="nc">${avEl}<span>${l.worker_name}</span></div></td><td class="mn">${fmt(l.log_ts)}</td><td><span class="bge be">${l.department||'—'}</span></td><td class="mn ${isOT?'ot':''}">${d}h${isOT?' ⚠':''}</td><td>${sb}</td><td>${lateBadge}</td></tr>`;
  }).join('');
}

function renderLog(){
  const body=document.getElementById('a-log');
  const sn=(document.getElementById('sr-n').value||'').toLowerCase(),sd=document.getElementById('sr-d').value||'',st=document.getElementById('sr-t').value||'',sdt=document.getElementById('sr-dt').value||'';
  const f=logs.filter(l=>{if(sn&&!l.worker_name.toLowerCase().includes(sn))return false;if(sd&&l.department!==sd)return false;if(st&&l.log_type!==st)return false;if(sdt){const d=new Date(parseInt(l.log_ts)).toISOString().slice(0,10);if(d!==sdt)return false;}return true;});
  const csvLink=document.getElementById('csv-link');if(csvLink){let p='api/?action=export_csv';if(sn)p+='&name='+encodeURIComponent(sn);if(sd)p+='&dept='+encodeURIComponent(sd);if(st)p+='&type='+encodeURIComponent(st);if(sdt)p+='&date='+encodeURIComponent(sdt);csvLink.href=p;}
  const meta=document.getElementById('a-logmeta');if(meta)meta.textContent=f.length+' record'+(f.length!==1?'s':'')+' shown'+(f.length<logs.length?' (filtered from '+logs.length+')':'');
  if(!f.length){body.innerHTML='<tr><td colspan="8"><div class="empty">No records match.</div></td></tr>';return;}
  const tb={in:'<span class="bge ge">in</span>',out:'<span class="bge ne">out</span>',break:'<span class="bge ae">break</span>',resume:'<span class="bge be">resume</span>'};
  body.innerHTML=f.map(l=>{
    let hc='—';if(l.log_type==='out'||l.log_type==='break'){const idx=logs.indexOf(l);for(let i=idx+1;i<logs.length;i++){if(logs[i].worker_name.toLowerCase()===l.worker_name.toLowerCase()&&logs[i].log_type==='in'){hc=hrs(parseInt(l.log_ts)-parseInt(logs[i].log_ts))+'h';break;}}}
    const lateCell=l.log_type==='in'?(appCfg.lateOn?(isLate(l.log_ts)?`<span class="bge ae">+${lateMin(l.log_ts)}m</span>`:'<span class="bge ge">✓</span>'):'<span class="bge ne">—</span>'):'';
    return`<tr><td><div class="nc"><div class="av">${ini(l.worker_name)}</div><span>${l.worker_name}</span></div></td><td>${tb[l.log_type]||l.log_type}</td><td class="mn">${fmt(l.log_ts)}</td><td class="mn">${fmtD(l.log_ts)}</td><td>${l.department||'—'}</td><td class="mn">${hc}</td><td>${lateCell}</td><td style="color:var(--ink2)">${l.note||''}</td></tr>`;
  }).join('');
}

function renderAnalytics(){
  document.getElementById('an-e').textContent=logs.length;document.getElementById('an-h').textContent=calcH(logs).toFixed(1);
  const outs=logs.filter(l=>l.log_type==='out');let sc=0,st2=0,ot=0;
  outs.forEach(o=>{const idx=logs.indexOf(o);for(let i=idx+1;i<logs.length;i++){if(logs[i].worker_name.toLowerCase()===o.worker_name.toLowerCase()&&logs[i].log_type==='in'){sc++;const sh=(parseInt(o.log_ts)-parseInt(logs[i].log_ts))/3600000;st2+=sh;if(sh>appCfg.ot)ot++;break;}}});
  document.getElementById('an-a').textContent=sc?(st2/sc).toFixed(1)+'h':'0.0h';document.getElementById('an-o').textContent=ot;
  if(curATab==='dept')rdrDept();else if(curATab==='leader')rdrLeader();else rdrWeek();
}
function rdrDept(){
  const el=document.getElementById('at-dept');if(!el)return;const dh={};appCfg.depts.forEach(d=>dh[d]=0);
  const bk={};logs.forEach(l=>{const k=l.worker_name+'|'+(l.department||'General');if(!bk[k])bk[k]=[];bk[k].push(l);});
  Object.entries(bk).forEach(([k,ents])=>{const d=k.split('|')[1];ents.sort((a,b)=>parseInt(a.log_ts)-parseInt(b.log_ts));let li=null;ents.forEach(e=>{if(e.log_type==='in')li=parseInt(e.log_ts);else if((e.log_type==='out'||e.log_type==='break')&&li){dh[d]=(dh[d]||0)+(parseInt(e.log_ts)-li)/3600000;li=null;}});});
  const mx=Math.max(...Object.values(dh),0.1);
  el.innerHTML='<div class="sec" style="margin-bottom:10px">Hours by department</div><div class="bwrap">'+Object.entries(dh).map(([d,h])=>`<div class="bcol"><div class="bv">${h.toFixed(1)}h</div><div class="bar" style="height:${Math.max(3,Math.round(h/mx*82))}px"></div><div class="bl">${d}</div></div>`).join('')+'</div>';
}
function rdrLeader(){
  const el=document.getElementById('at-leader');if(!el)return;const bw={};
  logs.forEach(l=>{if(!bw[l.worker_name])bw[l.worker_name]={name:l.worker_name,hrs:0,shifts:0,dept:l.department};});
  logs.filter(l=>l.log_type==='out').forEach(o=>{const idx=logs.indexOf(o);for(let i=idx+1;i<logs.length;i++){if(logs[i].worker_name.toLowerCase()===o.worker_name.toLowerCase()&&logs[i].log_type==='in'){if(bw[o.worker_name]){bw[o.worker_name].hrs+=(parseInt(o.log_ts)-parseInt(logs[i].log_ts))/3600000;bw[o.worker_name].shifts++;}break;}}});
  const sorted=Object.values(bw).sort((a,b)=>b.hrs-a.hrs).slice(0,15);if(!sorted.length){el.innerHTML='<div class="empty">No completed shifts yet.</div>';return;}
  const md=['🥇','🥈','🥉'];
  el.innerHTML='<table style="table-layout:fixed"><thead><tr><th style="width:8%">#</th><th style="width:30%">Worker</th><th style="width:22%">Dept</th><th style="width:20%">Hours</th><th style="width:20%">Shifts</th></tr></thead><tbody>'+sorted.map((w,i)=>{const wk=workers.find(x=>x.name.toLowerCase()===w.name.toLowerCase());const avEl=wk&&wk.face_data?`<img src="${wk.face_data}" class="av-img">`:`<div class="av">${ini(w.name)}</div>`;return`<tr><td style="font-size:14px">${md[i]||'#'+(i+1)}</td><td><div class="nc">${avEl}<span>${w.name}</span></div></td><td><span class="bge be">${w.dept||'—'}</span></td><td class="mn">${w.hrs.toFixed(1)}h</td><td class="mn">${w.shifts}</td></tr>`;}).join('')+'</tbody></table>';
}
function rdrWeek(){
  const el=document.getElementById('at-week');if(!el)return;const days=['Sun','Mon','Tue','Wed','Thu','Fri','Sat'];
  const now=new Date(),ws=new Date(now);ws.setDate(now.getDate()-now.getDay());ws.setHours(0,0,0,0);const dh=[0,0,0,0,0,0,0];
  logs.filter(l=>l.log_type==='out'&&parseInt(l.log_ts)>=ws.getTime()).forEach(o=>{const idx=logs.indexOf(o);for(let i=idx+1;i<logs.length;i++){if(logs[i].worker_name.toLowerCase()===o.worker_name.toLowerCase()&&logs[i].log_type==='in'){dh[new Date(parseInt(o.log_ts)).getDay()]+=(parseInt(o.log_ts)-parseInt(logs[i].log_ts))/3600000;break;}}});
  const mx=Math.max(...dh,0.1);el.innerHTML='<div class="sec" style="margin-bottom:10px">Shift hours this week</div><div class="bwrap">'+days.map((d,i)=>`<div class="bcol"><div class="bv">${dh[i].toFixed(1)}h</div><div class="bar" style="height:${Math.max(3,Math.round(dh[i]/mx*82))}px"></div><div class="bl">${d}</div></div>`).join('')+'</div>';
}
function showATab(tab,btn){curATab=tab;document.querySelectorAll('.tab').forEach(b=>b.classList.remove('on'));btn.classList.add('on');['dept','leader','week'].forEach(t=>{const e=document.getElementById('at-'+t);if(e)e.style.display=t===tab?'':'none';});renderAnalytics();}

function renderTeam(){
  const c=document.getElementById('a-wcards');if(!c)return;
  if(!workers.length){c.innerHTML='<div class="empty" style="grid-column:1/-1">No workers registered yet.</div>';return;}
  c.innerHTML=workers.map(w=>{
    const st=wkSt(w.name);const sb=st==='in'?'<span class="bge ge">Active</span>':st==='break'?'<span class="bge ae">Break</span>':'<span class="bge ne">Off</span>';
    const outs=logs.filter(l=>l.worker_name.toLowerCase()===w.name.toLowerCase()&&l.log_type==='out');let th=0,sh=0;
    outs.forEach(o=>{const idx=logs.indexOf(o);for(let i=idx+1;i<logs.length;i++){if(logs[i].worker_name.toLowerCase()===o.worker_name.toLowerCase()&&logs[i].log_type==='in'){th+=(parseInt(o.log_ts)-parseInt(logs[i].log_ts))/3600000;sh++;break;}}});
    const avEl=w.face_data?`<img src="${w.face_data}" style="width:40px;height:40px;border-radius:50%;object-fit:cover;border:2px solid var(--blue);flex-shrink:0">`:`<div class="av" style="width:40px;height:40px;font-size:13px">${ini(w.name)}</div>`;
    return`<div class="wcard"><button class="del-btn" onclick="deleteWorker(${w.id})" title="Remove worker">🗑</button><button onclick="openEditModal(${w.id})" title="Edit profile" style="position:absolute;top:10px;left:10px;background:none;border:none;cursor:pointer;font-size:15px;opacity:.45;transition:.15s;padding:2px" onmouseover="this.style.opacity=1" onmouseout="this.style.opacity=.45">✏</button>
      <div style="display:flex;align-items:center;gap:9px;margin-bottom:9px">${avEl}<div style="overflow:hidden;flex:1"><div style="font-size:14px;font-weight:600;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">${w.name}</div><div style="font-size:11px;color:var(--ink2)">${w.role_title||'Team member'}</div></div></div>
      <div style="display:flex;gap:5px;flex-wrap:wrap;margin-bottom:7px">${sb}${w.department?`<span class="bge be">${w.department}</span>`:''}${w.face_data?'<span class="bge pe">📷 Face ID</span>':''}${w.status==='disabled'?'<span class="bge re">🚫 Disabled</span>':''}</div>
      <div style="font-size:12px;color:var(--ink2)">Shifts: <strong>${sh}</strong> &nbsp;•&nbsp; Hours: <strong>${th.toFixed(1)}h</strong></div>
      ${w.phone?`<div style="font-size:11px;color:var(--ink2);margin-top:3px">📞 ${w.phone}</div>`:''}${w.email?`<div style="font-size:11px;color:var(--blue);margin-top:2px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">✉ ${w.email}</div>`:''}
      <div class="prog"><div class="progf" style="width:${Math.min(100,th/40*100).toFixed(0)}%"></div></div></div>`;
  }).join('');
}
async function addWorker(){
  const name=document.getElementById('wr-n').value.trim();if(!name){aN('Please enter a name.','d');return;}
  try{await api('add_worker',{name,role:document.getElementById('wr-r').value.trim(),dept:document.getElementById('wr-d').value||'General',phone:document.getElementById('wr-phone').value.trim(),email:document.getElementById('wr-email').value.trim(),faceData:regFaceData||''});document.getElementById('wr-n').value='';document.getElementById('wr-r').value='';document.getElementById('wr-phone').value='';document.getElementById('wr-email').value='';regFaceData='';const prev=document.getElementById('reg-face-preview');if(prev)prev.innerHTML='';stopRegCam();workers=await api('get_workers',{},'GET');renderTeam();aN(name+' added.','s');}catch(e){aN(e.message||'Error.','d');}
}
async function deleteWorker(id){const w=workers.find(x=>x.id==id);if(!w||!confirm('Remove "'+w.name+'"? Their shift records will be kept.'))return;await api('delete_worker',{id});workers=await api('get_workers',{},'GET');renderTeam();aN(w.name+' removed from team.','i');}
function openEditModal(id){
  editingWorkerId=id;editFaceData=null;const w=workers.find(x=>x.id==id);if(!w)return;
  document.getElementById('em-name').value=w.name||'';document.getElementById('em-role').value=w.role_title||'';document.getElementById('em-phone').value=w.phone||'';document.getElementById('em-email').value=w.email||'';document.getElementById('em-status').value=w.status||'active';
  const ds=document.getElementById('em-dept');ds.innerHTML=appCfg.depts.map(d=>`<option value="${d}">${d}</option>`).join('');ds.value=w.department||w.dept||'';
  const prev=document.getElementById('em-face-preview');if(prev)prev.innerHTML=w.face_data?`<img src="${w.face_data}" class="face-preview"><div style="font-size:11px;color:var(--ink2);margin-top:2px">Current photo</div>`:'<div style="font-size:11px;color:var(--ink3);margin-top:2px">No face photo</div>';
  document.getElementById('em-cam-wrap').style.display='none';document.getElementById('em-capture-btn').style.display='none';document.getElementById('edit-modal').style.display='flex';
}
function closeEditModal(){document.getElementById('edit-modal').style.display='none';stopEditCam();editFaceData=null;editingWorkerId=-1;}
async function saveWorkerEdit(){
  const w0=workers.find(x=>x.id===editingWorkerId);
  const oldName=w0?w0.name:'';
  const newName=document.getElementById('em-name').value.trim();
  const data={id:editingWorkerId,name:newName,role:document.getElementById('em-role').value.trim(),dept:document.getElementById('em-dept').value,phone:document.getElementById('em-phone').value.trim(),email:document.getElementById('em-email').value.trim(),status:document.getElementById('em-status').value};
  if(oldName&&newName&&oldName!==newName)data.oldName=oldName;
  if(editFaceData!==null)data.faceData=editFaceData;
  try{await api('update_worker',data);workers=await api('get_workers',{},'GET');renderTeam();closeEditModal();adminRefresh();aN('Worker updated successfully.','s');}catch(e){aN(e.message||'Error.','d');}
}
document.getElementById('edit-modal').addEventListener('click',function(e){if(e.target===this)closeEditModal();});

function popDepts(ids){const targets=ids||['w-dept','sr-d','wr-d'];targets.forEach(id=>{const el=document.getElementById(id);if(!el)return;const cur=el.value;el.innerHTML=(id==='sr-d'?'<option value="">All depts</option>':'<option value="">-- Dept --</option>')+appCfg.depts.map(d=>`<option value="${d}">${d}</option>`).join('');if(cur)el.value=cur;});}
function rdrDeptList(){const el=document.getElementById('d-list');if(!el)return;el.innerHTML=appCfg.depts.map((d,i)=>`<span class="dtag">${d}<button onclick="rmDept(${i})">×</button></span>`).join('');}
async function addDept(){const n=document.getElementById('d-new').value.trim();if(!n||appCfg.depts.includes(n))return;appCfg.depts.push(n);document.getElementById('d-new').value='';await api('save_settings',{departments:appCfg.depts});popDepts();rdrDeptList();aN('Department "'+n+'" added.','i');}
async function rmDept(i){appCfg.depts.splice(i,1);await api('save_settings',{departments:appCfg.depts});popDepts();rdrDeptList();}

function initAdminSettings(){
  document.getElementById('cfg-co').value=appCfg.company||'';document.getElementById('cfg-ot').value=appCfg.ot||8;document.getElementById('cfg-alout').value=appCfg.autoLogout||5;
  document.getElementById('cfg-email').value=appCfg.adminEmail||'';document.getElementById('cfg-ejskey').value=appCfg.ejsKey||'';document.getElementById('cfg-ejssvc').value=appCfg.ejsSvc||'';document.getElementById('cfg-ejstpl').value=appCfg.ejsTpl||'';document.getElementById('cfg-adminname').value=user||'';
  const cb=document.getElementById('cfg-late-on');if(cb)cb.checked=appCfg.lateOn;
  document.getElementById('cfg-late-time').value=appCfg.lateTime||'09:00';document.getElementById('cfg-late-grace').value=appCfg.lateGrace||10;
  [0,1,2,3,4,5,6].forEach(d=>{const el=document.getElementById('cfg-late-'+d);if(el)el.value=(appCfg.lateDays&&appCfg.lateDays[d])||'';});
  const oreg=document.getElementById('cfg-openreg');if(oreg)oreg.checked=appCfg.openReg;rdrDeptList();
  const lpw=document.getElementById('logo-preview-wrap'),lpi=document.getElementById('logo-preview-img');if(lpw&&lpi){if(appCfg.logo){lpi.src=appCfg.logo;lpw.style.display='block';}else lpw.style.display='none';}
  const badge=document.getElementById('sq-status-badge');if(badge){if(appCfg.secQ&&appCfg.secQ.length===3){badge.innerHTML='<span class="bge ge">✓ Questions set</span>';if(appCfg.secQ[0])document.getElementById('sq-q1').value=appCfg.secQ[0];if(appCfg.secQ[1])document.getElementById('sq-q2').value=appCfg.secQ[1];if(appCfg.secQ[2])document.getElementById('sq-q3').value=appCfg.secQ[2];}else{badge.innerHTML='<span class="bge ae">⚠ Not set — please add questions</span>';}}
}
async function saveCompanySettings(){const co=document.getElementById('cfg-co').value.trim(),ot=parseFloat(document.getElementById('cfg-ot').value)||8;await api('save_settings',{company_name:co,overtime_hours:ot});appCfg.company=co;appCfg.ot=ot;aN('Company settings saved.','s');}
async function saveAdminName(){const n=document.getElementById('cfg-adminname').value.trim();if(!n){aN('Please enter a name.','d');return;}await api('save_admin_name',{adminName:n});user=n;document.getElementById('a-uname').textContent=n;aN('Admin name updated to "'+n+'".','s');}
async function changePass(){const cur=document.getElementById('cp-cur').value,np=document.getElementById('cp-new').value,cn=document.getElementById('cp-con').value;try{await api('change_pass',{cur,np,cn});document.getElementById('cp-cur').value='';document.getElementById('cp-new').value='';document.getElementById('cp-con').value='';aN('Password updated.','s');}catch(e){aN(e.message||'Error.','d');}}
async function saveLate(){const on=document.getElementById('cfg-late-on').checked,lt=document.getElementById('cfg-late-time').value||'09:00',lg=parseInt(document.getElementById('cfg-late-grace').value)||10;const lateDays={};[0,1,2,3,4,5,6].forEach(d=>{const v=document.getElementById('cfg-late-'+d).value;if(v)lateDays[d]=v;});appCfg.lateOn=on;appCfg.lateTime=lt;appCfg.lateGrace=lg;appCfg.lateDays=lateDays;await api('save_settings',{late_tracking_on:on?'1':'0',late_time:lt,late_grace_mins:lg,late_days:lateDays});}
async function saveOpenReg(){const v=document.getElementById('cfg-openreg').checked;appCfg.openReg=v;await api('save_settings',{open_registration:v?'1':'0'});aN(v?'Registration OPEN — any new name can log in.':'Registration LOCKED — only roster workers can log in.','i');}
async function saveAutoLogout(){const v=parseInt(document.getElementById('cfg-alout').value)||5;appCfg.autoLogout=v;await api('save_settings',{auto_logout_mins:v});aN('Auto-logout saved.','s');}
async function saveEmailSettings(){const s={admin_email:document.getElementById('cfg-email').value.trim(),emailjs_key:document.getElementById('cfg-ejskey').value.trim(),emailjs_svc:document.getElementById('cfg-ejssvc').value.trim(),emailjs_tpl:document.getElementById('cfg-ejstpl').value.trim()};await api('save_settings',s);appCfg.adminEmail=s.admin_email;appCfg.ejsKey=s.emailjs_key;appCfg.ejsSvc=s.emailjs_svc;appCfg.ejsTpl=s.emailjs_tpl;initEmailJS();aN('Email settings saved.','s');}
async function saveSecurityQuestions(){
  const q1=document.getElementById('sq-q1').value,a1=document.getElementById('sq-a1').value.trim(),q2=document.getElementById('sq-q2').value,a2=document.getElementById('sq-a2').value.trim(),q3=document.getElementById('sq-q3').value,a3=document.getElementById('sq-a3').value.trim();
  const err=document.getElementById('sq-err');if(!q1||!a1||!q2||!a2||!q3||!a3){err.textContent='Please select and answer all 3 questions.';return;}if(q1===q2||q1===q3||q2===q3){err.textContent='Please choose 3 different questions.';return;}err.textContent='';
  try{await api('save_security_questions',{sq:[q1,q2,q3],sa:[hashAnswer(a1),hashAnswer(a2),hashAnswer(a3)]});document.getElementById('sq-a1').value='';document.getElementById('sq-a2').value='';document.getElementById('sq-a3').value='';appCfg.secQ=[q1,q2,q3];const badge=document.getElementById('sq-status-badge');if(badge)badge.innerHTML='<span class="bge ge">✓ Questions set</span>';aN('Security questions saved successfully.','s');}catch(e){err.textContent=e.message||'Error.';}
}

async function handleLogoUpload(e){
  const file=e.target.files[0];const errEl=document.getElementById('logo-err');if(errEl)errEl.textContent='';if(!file)return;
  if(file.size>2*1024*1024){if(errEl)errEl.textContent='File too large. Please use an image under 2 MB.';e.target.value='';return;}
  const fd=new FormData();fd.append('logo',file);
  try{const r=await fetch(API+'?action=upload_logo',{method:'POST',body:fd,credentials:'same-origin'});const j=await r.json();if(!r.ok)throw new Error(j.error||'Upload failed');appCfg.logo=j.logo;const lpw=document.getElementById('logo-preview-wrap'),lpi=document.getElementById('logo-preview-img');if(lpi)lpi.src=j.logo;if(lpw)lpw.style.display='block';const li=document.getElementById('l-logo-img'),lw=document.getElementById('l-logo-wrap');if(li)li.src=j.logo;if(lw)lw.style.display='block';aN('Company logo uploaded and saved.','s');}catch(ex){if(errEl)errEl.textContent=ex.message||'Upload failed.';}
  e.target.value='';
}
async function removeLogo(){if(!appCfg.logo){aN('No logo is currently set.','w');return;}if(!confirm('Remove the company logo?'))return;await api('remove_logo',{});appCfg.logo='';const lpw=document.getElementById('logo-preview-wrap');if(lpw)lpw.style.display='none';const lw=document.getElementById('l-logo-wrap');if(lw)lw.style.display='none';aN('Company logo removed.','i');}

async function fpStep1Next(){
  const name=document.getElementById('fp-name').value.trim(),err=document.getElementById('fp-err1');err.textContent='';if(!name){err.textContent='Please enter your admin name.';return;}
  try{const res=await api('fp_verify_name',{name});fpQuestions=res.questions;fpAttempts=0;const area=document.getElementById('fp-questions-area');area.innerHTML=fpQuestions.map((q,i)=>`<div class="qcard"><label>Question ${i+1}</label><div class="q-text">${q}</div><input id="fp-qa${i+1}" type="text" placeholder="Your answer" autocomplete="off"></div>`).join('');document.getElementById('fp-err2').textContent='';document.getElementById('fp-attempts-msg').style.display='none';showScr('scr-forgot2');}
  catch(e){err.textContent=e.message||'Error.';if(e.message&&e.message.includes('No security'))document.getElementById('fp-no-questions-msg').style.display='';}
}
async function fpStep2Check(){
  const err=document.getElementById('fp-err2');err.textContent='';const a1=document.getElementById('fp-qa1').value.trim(),a2=document.getElementById('fp-qa2').value.trim(),a3=document.getElementById('fp-qa3').value.trim();
  if(!a1||!a2||!a3){err.textContent='Please answer all three questions.';return;}
  try{await api('fp_verify_answers',{sa:[hashAnswer(a1),hashAnswer(a2),hashAnswer(a3)]});document.getElementById('fp-np').value='';document.getElementById('fp-np2').value='';document.getElementById('fp-err3').textContent='';showScr('scr-forgot3');}
  catch(e){fpAttempts++;const remaining=5-fpAttempts;const atEl=document.getElementById('fp-attempts-msg');err.textContent=e.message||'Incorrect answers.';if(fpAttempts>=5){err.textContent='Too many failed attempts. Please try again later.';if(atEl)atEl.style.display='none';const btn=document.querySelector('#scr-forgot2 .lbtn');if(btn){btn.disabled=true;btn.textContent='Locked for 60s…';}setTimeout(()=>{fpAttempts=0;const b=document.querySelector('#scr-forgot2 .lbtn');if(b){b.disabled=false;b.textContent='Verify Answers →';}err.textContent='';},60000);}else{if(atEl){atEl.style.display='';atEl.textContent=remaining+' attempt'+(remaining!==1?'s':'')+' remaining before temporary lockout.';}}}
}
async function fpStep3Save(){const np=document.getElementById('fp-np').value,cn=document.getElementById('fp-np2').value,err=document.getElementById('fp-err3');err.textContent='';try{await api('fp_reset_pass',{np,cn});showScr('scr-forgot-ok');}catch(e){err.textContent=e.message||'Error.';}}

let suData={};
function showSetupStep(n){[1,2,3,4].forEach(i=>document.getElementById('setup-step-'+i).style.display=i===n?'':'none');}
function setupStep2(){const n=document.getElementById('su-name').value.trim(),p=document.getElementById('su-pass').value,p2=document.getElementById('su-pass2').value,err=document.getElementById('su-err1');if(!n){err.textContent='Please enter admin name.';return;}if(p.length<4){err.textContent='Password must be at least 4 characters.';return;}if(p!==p2){err.textContent='Passwords do not match.';return;}suData.name=n;suData.pass=p;err.textContent='';showSetupStep(2);}
function setupStep3(){suData.email=document.getElementById('su-email').value;suData.ejsKey=document.getElementById('su-ejskey').value;suData.ejsSvc=document.getElementById('su-ejssvc').value;suData.ejsTpl=document.getElementById('su-ejstpl').value;showSetupStep(3);}
function setupStep4(){const co=document.getElementById('su-co').value.trim();if(!co){document.getElementById('su-err3').textContent='Please enter company name.';return;}suData.company=co;suData.ot=parseFloat(document.getElementById('su-ot').value)||8;suData.depts=document.getElementById('su-depts').value.split(',').map(d=>d.trim()).filter(Boolean);document.getElementById('su-err3').textContent='';showSetupStep(4);}
async function finishSetup(skip=false){
  let sq=[],sa=[];
  if(!skip){
    const q1=document.getElementById('su-q1').value,a1=document.getElementById('su-a1').value.trim(),q2=document.getElementById('su-q2').value,a2=document.getElementById('su-a2').value.trim(),q3=document.getElementById('su-q3').value,a3=document.getElementById('su-a3').value.trim(),err=document.getElementById('su-err4');
    if(!q1||!a1||!q2||!a2||!q3||!a3){err.textContent='Please select and answer all 3 questions.';return;}
    if(q1===q2||q1===q3||q2===q3){err.textContent='Please choose 3 different questions.';return;}
    err.textContent='';
    sq=[q1,q2,q3];
    sa=[hashAnswer(a1),hashAnswer(a2),hashAnswer(a3)];
  }
  const btn=document.getElementById('su-finish-btn');if(btn){btn.disabled=true;btn.textContent='Setting up…';}
  try{await api('setup',{adminName:suData.name,pass:suData.pass,company:suData.company,ot:suData.ot,depts:suData.depts,sq:skip?[]:sq,sa:skip?[]:sa,email:suData.email||'',ejsKey:suData.ejsKey||'',ejsSvc:suData.ejsSvc||'',ejsTpl:suData.ejsTpl||''});const pub=await api('get_public_config',{},'GET');updateLoginUI(pub);showScr('scr-login');}
  catch(e){aN('Setup failed: '+e.message,'d');if(btn){btn.disabled=false;btn.textContent='✓ Finish Setup';}}
}

async function clrAll(){if(!confirm('Delete ALL shift records? This cannot be undone.'))return;await api('clear_logs',{});logs=[];adminRefresh();aN('All records cleared.','i');}

function startAutoLogout(){clearAutoLogout();autoLogoutSeconds=(appCfg.autoLogout||5)*60;const el=document.getElementById('w-autologout');if(el)el.style.display='';autoLogoutTimer=setInterval(()=>{autoLogoutSeconds--;const m=Math.floor(autoLogoutSeconds/60),s=autoLogoutSeconds%60;const el2=document.getElementById('w-autologout');if(el2)el2.textContent='Auto-logout: '+m+':'+(s<10?'0':'')+s;if(autoLogoutSeconds<=0){clearAutoLogout();logout();wN('Session expired. You have been signed out.','w');}},1000);['click','keydown','touchstart'].forEach(e=>document.addEventListener(e,resetAutoLogout,{passive:true}));}
function resetAutoLogout(){autoLogoutSeconds=(appCfg.autoLogout||5)*60;}
function clearAutoLogout(){if(autoLogoutTimer){clearInterval(autoLogoutTimer);autoLogoutTimer=null;}const el=document.getElementById('w-autologout');if(el)el.style.display='none';['click','keydown','touchstart'].forEach(e=>document.removeEventListener(e,resetAutoLogout));}

let wNT=null,aNT=null;
function wN(msg,t){const a=document.getElementById('wn-area');a.innerHTML=`<div class="notif n${t}">${msg}</div>`;clearTimeout(wNT);wNT=setTimeout(()=>{if(a)a.innerHTML='';},3500);}
function aN(msg,t){const a=document.getElementById('an-area');if(!a){const su=document.getElementById('su-err4')||document.getElementById('su-err1');if(su)su.textContent=msg;else alert(msg);return;}a.innerHTML=`<div class="notif n${t}">${msg}</div>`;clearTimeout(aNT);aNT=setTimeout(()=>{if(a)a.innerHTML='';},3500);}
function rdrNotifLog(){const el=document.getElementById('a-notif-log');if(!el)return;if(!notifLog.length){el.innerHTML='<div class="empty">No email notifications sent yet.</div>';return;}el.innerHTML='<table style="table-layout:fixed"><thead><tr><th style="width:20%">Time</th><th style="width:25%">Worker</th><th style="width:25%">Event</th><th style="width:30%">Status</th></tr></thead><tbody>'+notifLog.slice(0,20).map(n=>`<tr><td class="mn">${fmt(n.ts)}</td><td>${n.worker}</td><td>${n.event}</td><td><span class="bge ${n.sent?'ge':'re'}">${n.sent?'Sent':'Failed'}</span></td></tr>`).join('')+'</tbody></table>';}

function blockNumbers(input){const v=input.value,c=v.replace(/[0-9]/g,'');if(c!==v){const p=input.selectionStart-(v.length-c.length);input.value=c;try{input.setSelectionRange(p,p);}catch(e){}}}
function blockLetters(input){const v=input.value,c=v.replace(/[^0-9+\-\s().]/g,'');if(c!==v){const p=input.selectionStart-(v.length-c.length);input.value=c;try{input.setSelectionRange(p,p);}catch(e){}}}

function showAPg(id,btn){document.querySelectorAll('#scr-admin .page').forEach(p=>p.classList.remove('on'));document.querySelectorAll('.nb').forEach(b=>b.classList.remove('on'));document.getElementById('apg-'+id).classList.add('on');btn.classList.add('on');if(id==='log'){popDepts(['sr-d']);renderLog();}if(id==='analytics')renderAnalytics();if(id==='team'){stopRegCam();regFaceData='';const prev=document.getElementById('reg-face-preview');if(prev)prev.innerHTML='';popDepts(['wr-d']);renderTeam();}if(id==='settings')initAdminSettings();if(id==='dash')rdrDash();}

setInterval(()=>{
  const ts=new Date().toLocaleTimeString([],{hour:'2-digit',minute:'2-digit',second:'2-digit',hour12:false});
  const ds=new Date().toLocaleDateString([],{weekday:'long',year:'numeric',month:'long',day:'numeric'});
  const wl=document.getElementById('wlv'),al=document.getElementById('alv'),wb=document.getElementById('w-bigclk'),wd=document.getElementById('w-bigdate');
  if(wl)wl.textContent=ts;if(al)al.textContent=ts;if(wb)wb.textContent=ts;if(wd)wd.textContent=ds;
  if(role==='admin'&&Date.now()%30000<1100)loadAdminData().then(()=>{rdrDash();rdrNotifLog();}).catch(()=>{});
  if(role==='worker'&&Date.now()%10000<1100)wRefresh().catch(()=>{});
},1000);

init();
</script>
</body>
</html>
