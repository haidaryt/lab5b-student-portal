<?php
session_start();
require_once 'db.php';

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $matric   = trim($_POST['matric']);
    $name     = trim($_POST['name']);
    $password = $_POST['password'];
    $role     = $_POST['role'];

    // Check if matric already exists
    $check = "SELECT * FROM users WHERE matric = '$matric'";
    $result = mysqli_query($conn, $check);

    if (mysqli_num_rows($result) > 0) {
        $error = 'Matric number already registered. Please use a different one.';
    } else {
        $sql = "INSERT INTO users (matric, name, password, role) VALUES ('$matric', '$name', '$password', '$role')";
        if (mysqli_query($conn, $sql)) {
            $success = 'Account created successfully! You can now log in.';
        } else {
            $error = 'Registration failed. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Register — Student Portal</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=Mulish:wght@300;400;500;600&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --bg:          #0b0f1a;
      --surface:     #111827;
      --card:        #161d2e;
      --border:      #1f2d47;
      --accent:      #3b82f6;
      --accent-glow: #1d4ed8;
      --success:     #10b981;
      --success-bg:  rgba(16,185,129,0.08);
      --success-bdr: rgba(16,185,129,0.25);
      --danger:      #ef4444;
      --danger-bg:   rgba(239,68,68,0.08);
      --danger-bdr:  rgba(239,68,68,0.25);
      --text:        #f0f4ff;
      --muted:       #6b7a99;
      --label:       #94a3b8;
    }

    html, body { height: 100%; }

    body {
      font-family: 'Mulish', sans-serif;
      background-color: var(--bg);
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      padding: 2rem 1.5rem;
      position: relative;
      overflow-x: hidden;
    }

    /* ── Ambient background ── */
    .bg-grid {
      position: fixed;
      inset: 0;
      background-image:
        linear-gradient(rgba(59,130,246,0.04) 1px, transparent 1px),
        linear-gradient(90deg, rgba(59,130,246,0.04) 1px, transparent 1px);
      background-size: 48px 48px;
      z-index: 0;
      pointer-events: none;
    }
    .bg-blob {
      position: fixed;
      border-radius: 50%;
      filter: blur(90px);
      pointer-events: none;
      z-index: 0;
    }
    .bg-blob-1 {
      width: 500px; height: 500px;
      background: radial-gradient(circle, rgba(59,130,246,0.18) 0%, transparent 70%);
      top: -150px; right: -100px;
    }
    .bg-blob-2 {
      width: 380px; height: 380px;
      background: radial-gradient(circle, rgba(16,185,129,0.1) 0%, transparent 70%);
      bottom: -80px; left: -80px;
    }

    /* ── Card ── */
    .card {
      position: relative;
      z-index: 1;
      width: 100%;
      max-width: 480px;
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: 20px;
      padding: 2.8rem 2.6rem;
      box-shadow:
        0 0 0 1px rgba(59,130,246,0.06),
        0 32px 80px rgba(0,0,0,0.5);
      animation: riseIn 0.55s cubic-bezier(0.22, 1, 0.36, 1) both;
    }
    @keyframes riseIn {
      from { opacity: 0; transform: translateY(28px) scale(0.97); }
      to   { opacity: 1; transform: translateY(0) scale(1); }
    }
    /* Top accent bar */
    .card::before {
      content: '';
      position: absolute;
      top: 0; left: 10%; right: 10%;
      height: 2px;
      background: linear-gradient(90deg, transparent, var(--accent), transparent);
      border-radius: 0 0 4px 4px;
    }

    /* ── Brand ── */
    .brand {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      margin-bottom: 2rem;
    }
    .brand-icon {
      width: 42px; height: 42px;
      background: linear-gradient(135deg, var(--accent), var(--accent-glow));
      border-radius: 10px;
      display: flex; align-items: center; justify-content: center;
      box-shadow: 0 4px 18px rgba(59,130,246,0.35);
      flex-shrink: 0;
    }
    .brand-icon svg {
      width: 22px; height: 22px;
      stroke: #fff; fill: none;
      stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
    }
    .brand-text h1 {
      font-family: 'Syne', sans-serif;
      font-size: 1.15rem;
      font-weight: 700;
      color: var(--text);
      letter-spacing: -0.01em;
      line-height: 1;
    }
    .brand-text p {
      font-size: 0.75rem;
      color: var(--muted);
      margin-top: 2px;
    }

    /* ── Heading ── */
    .form-heading { margin-bottom: 1.8rem; }
    .form-heading h2 {
      font-family: 'Syne', sans-serif;
      font-size: 1.65rem;
      font-weight: 800;
      color: var(--text);
      letter-spacing: -0.02em;
      line-height: 1.2;
    }
    .form-heading p {
      margin-top: 0.4rem;
      font-size: 0.875rem;
      color: var(--muted);
    }

    /* ── Alerts ── */
    .alert {
      display: flex;
      align-items: flex-start;
      gap: 0.6rem;
      padding: 0.85rem 1rem;
      border-radius: 10px;
      font-size: 0.855rem;
      line-height: 1.5;
      margin-bottom: 1.6rem;
    }
    .alert svg {
      flex-shrink: 0;
      margin-top: 1px;
      stroke: currentColor; fill: none;
      stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
    }
    .alert-error {
      background: var(--danger-bg);
      border: 1px solid var(--danger-bdr);
      color: #fca5a5;
      animation: shake 0.35s ease;
    }
    .alert-success {
      background: var(--success-bg);
      border: 1px solid var(--success-bdr);
      color: #6ee7b7;
      animation: popIn 0.3s ease;
    }
    @keyframes shake {
      0%,100% { transform: translateX(0); }
      20%      { transform: translateX(-5px); }
      60%      { transform: translateX(4px); }
    }
    @keyframes popIn {
      from { opacity: 0; transform: scale(0.97); }
      to   { opacity: 1; transform: scale(1); }
    }

    /* ── Two-column grid for wider fields ── */
    .field-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 0 1.1rem;
    }
    .field-grid .field-full {
      grid-column: 1 / -1;
    }

    /* ── Field ── */
    .field { margin-bottom: 1.2rem; }
    .field label {
      display: block;
      font-size: 0.775rem;
      font-weight: 600;
      color: var(--label);
      letter-spacing: 0.08em;
      text-transform: uppercase;
      margin-bottom: 0.5rem;
    }

    .input-wrap { position: relative; }
    .input-icon {
      position: absolute;
      left: 0.9rem;
      top: 50%;
      transform: translateY(-50%);
      color: var(--muted);
      pointer-events: none;
      display: flex;
    }
    .input-icon svg {
      width: 17px; height: 17px;
      stroke: currentColor; fill: none;
      stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
    }

    .input-wrap input,
    .input-wrap select {
      width: 100%;
      padding: 0.82rem 1rem 0.82rem 2.7rem;
      background: var(--surface);
      border: 1.5px solid var(--border);
      border-radius: 10px;
      color: var(--text);
      font-family: 'Mulish', sans-serif;
      font-size: 0.94rem;
      outline: none;
      transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
      appearance: none;
      -webkit-appearance: none;
    }
    .input-wrap input::placeholder { color: #374357; }
    .input-wrap input:focus,
    .input-wrap select:focus {
      border-color: var(--accent);
      background: #0f1726;
      box-shadow: 0 0 0 3px rgba(59,130,246,0.15);
    }
    /* Select option styling */
    .input-wrap select option {
      background: var(--surface);
      color: var(--text);
    }
    .input-wrap select option[value=""] {
      color: #374357;
    }

    /* Custom select chevron */
    .select-wrap::after {
      content: '';
      position: absolute;
      right: 1rem;
      top: 50%;
      transform: translateY(-50%);
      width: 0; height: 0;
      border-left: 5px solid transparent;
      border-right: 5px solid transparent;
      border-top: 6px solid var(--muted);
      pointer-events: none;
    }

    /* Password toggle */
    .toggle-pw {
      position: absolute;
      right: 0.85rem;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      cursor: pointer;
      color: var(--muted);
      padding: 0;
      display: flex;
      align-items: center;
      transition: color 0.15s;
    }
    .toggle-pw:hover { color: var(--accent); }
    .toggle-pw svg {
      width: 17px; height: 17px;
      stroke: currentColor; fill: none;
      stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
    }

    /* Password strength bar */
    .strength-bar {
      display: flex;
      gap: 4px;
      margin-top: 6px;
    }
    .strength-bar span {
      height: 3px;
      flex: 1;
      border-radius: 999px;
      background: var(--border);
      transition: background 0.3s;
    }
    .strength-label {
      font-size: 0.72rem;
      color: var(--muted);
      margin-top: 4px;
      min-height: 1em;
      transition: color 0.3s;
    }

    /* ── Submit ── */
    .btn-register {
      width: 100%;
      padding: 0.9rem;
      margin-top: 0.4rem;
      background: linear-gradient(135deg, var(--accent) 0%, var(--accent-glow) 100%);
      color: #fff;
      border: none;
      border-radius: 10px;
      font-family: 'Syne', sans-serif;
      font-size: 0.975rem;
      font-weight: 700;
      letter-spacing: 0.01em;
      cursor: pointer;
      transition: opacity 0.2s, transform 0.15s, box-shadow 0.2s;
      box-shadow: 0 6px 24px rgba(59,130,246,0.3);
      position: relative;
      overflow: hidden;
    }
    .btn-register::after {
      content: '';
      position: absolute;
      inset: 0;
      background: linear-gradient(to bottom, rgba(255,255,255,0.08), transparent);
      pointer-events: none;
    }
    .btn-register:hover {
      opacity: 0.92;
      box-shadow: 0 8px 30px rgba(59,130,246,0.45);
      transform: translateY(-1px);
    }
    .btn-register:active { transform: scale(0.98); }

    /* ── Footer ── */
    .card-footer {
      text-align: center;
      margin-top: 1.8rem;
      font-size: 0.85rem;
      color: var(--muted);
    }
    .card-footer a {
      color: var(--accent);
      text-decoration: none;
      font-weight: 600;
    }
    .card-footer a:hover { text-decoration: underline; }

    /* ── Divider ── */
    .divider {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      margin: 1.5rem 0 1.4rem;
      color: var(--muted);
      font-size: 0.75rem;
      letter-spacing: 0.06em;
      text-transform: uppercase;
    }
    .divider::before, .divider::after {
      content: '';
      flex: 1;
      height: 1px;
      background: var(--border);
    }

    /* ── Responsive ── */
    @media (max-width: 520px) {
      .card { padding: 2rem 1.4rem; }
      .form-heading h2 { font-size: 1.4rem; }
      .field-grid { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>

<div class="bg-grid"></div>
<div class="bg-blob bg-blob-1"></div>
<div class="bg-blob bg-blob-2"></div>

<div class="card">

  <!-- Brand -->
  <div class="brand">
    <div class="brand-icon">
      <svg viewBox="0 0 24 24">
        <path d="M12 2L2 7l10 5 10-5-10-5z"/>
        <polyline points="2 17 12 22 22 17"/>
        <polyline points="2 12 12 17 22 12"/>
      </svg>
    </div>
    <div class="brand-text">
      <h1>Student Portal</h1>
      <p>Academic Management System</p>
    </div>
  </div>

  <!-- Heading -->
  <div class="form-heading">
    <h2>Create account</h2>
    <p>Fill in your details to register a new account</p>
  </div>

  <!-- Alerts -->
  <?php if (!empty($error)): ?>
  <div class="alert alert-error">
    <svg width="16" height="16" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
    <?= htmlspecialchars($error) ?>
  </div>
  <?php endif; ?>

  <?php if (!empty($success)): ?>
  <div class="alert alert-success">
    <svg width="16" height="16" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
    <?= htmlspecialchars($success) ?>
  </div>
  <?php endif; ?>

  <!-- Form -->
  <form method="POST" action="" id="registerForm">

    <div class="field-grid">

      <!-- Matric -->
      <div class="field">
        <label for="matric">Matric No.</label>
        <div class="input-wrap">
          <span class="input-icon">
            <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
          </span>
          <input
            type="text"
            id="matric"
            name="matric"
            placeholder="A12BC3456"
            value="<?= htmlspecialchars($_POST['matric'] ?? '') ?>"
            required
            autocomplete="off"
            spellcheck="false"
          />
        </div>
      </div>

      <!-- Role -->
      <div class="field">
        <label for="role">Role</label>
        <div class="input-wrap select-wrap">
          <span class="input-icon">
            <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          </span>
          <select id="role" name="role" required>
            <option value="" disabled <?= empty($_POST['role']) ? 'selected' : '' ?>>Select role</option>
            <option value="student"  <?= (($_POST['role'] ?? '') == 'student')  ? 'selected' : '' ?>>Student</option>
            <option value="lecturer" <?= (($_POST['role'] ?? '') == 'lecturer') ? 'selected' : '' ?>>Lecturer</option>
            <option value="admin"    <?= (($_POST['role'] ?? '') == 'admin')    ? 'selected' : '' ?>>Admin</option>
          </select>
        </div>
      </div>

      <!-- Full Name — spans full width -->
      <div class="field field-full">
        <label for="name">Full Name</label>
        <div class="input-wrap">
          <span class="input-icon">
            <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
          </span>
          <input
            type="text"
            id="name"
            name="name"
            placeholder="Your full name"
            value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
            required
            autocomplete="name"
          />
        </div>
      </div>

      <!-- Password — spans full width -->
      <div class="field field-full">
        <label for="password">Password</label>
        <div class="input-wrap">
          <span class="input-icon">
            <svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
          </span>
          <input
            type="password"
            id="password"
            name="password"
            placeholder="Create a password"
            required
            autocomplete="new-password"
            oninput="checkStrength(this.value)"
          />
          <button type="button" class="toggle-pw" onclick="togglePw()" aria-label="Toggle password visibility">
            <svg id="eye-open" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
            <svg id="eye-shut" viewBox="0 0 24 24" style="display:none"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
          </button>
        </div>
        <!-- Strength indicator -->
        <div class="strength-bar">
          <span id="s1"></span>
          <span id="s2"></span>
          <span id="s3"></span>
          <span id="s4"></span>
        </div>
        <div class="strength-label" id="strengthLabel"></div>
      </div>

    </div><!-- /.field-grid -->

    <button type="submit" class="btn-register">Create Account</button>

  </form>

  <div class="card-footer">
    Already have an account? <a href="login.php">Sign in here</a>
  </div>

</div><!-- /.card -->

<script>
  /* ── Password visibility toggle ── */
  function togglePw() {
    const pw      = document.getElementById('password');
    const eyeOpen = document.getElementById('eye-open');
    const eyeShut = document.getElementById('eye-shut');
    if (pw.type === 'password') {
      pw.type = 'text';
      eyeOpen.style.display = 'none';
      eyeShut.style.display = 'block';
    } else {
      pw.type = 'password';
      eyeOpen.style.display = 'block';
      eyeShut.style.display = 'none';
    }
  }

  /* ── Password strength meter ── */
  function checkStrength(val) {
    const bars   = [s1, s2, s3, s4];
    const label  = document.getElementById('strengthLabel');
    const colors = ['#ef4444','#f97316','#eab308','#10b981'];
    const labels = ['Weak','Fair','Good','Strong'];

    let score = 0;
    if (val.length >= 6)                       score++;
    if (val.length >= 10)                      score++;
    if (/[A-Z]/.test(val) && /[0-9]/.test(val)) score++;
    if (/[^A-Za-z0-9]/.test(val))             score++;

    bars.forEach((b, i) => {
      b.style.background = i < score ? colors[score - 1] : 'var(--border)';
    });

    label.textContent  = val.length ? labels[score - 1] || '' : '';
    label.style.color  = val.length ? colors[score - 1]  : 'var(--muted)';
  }
</script>

</body>
</html>