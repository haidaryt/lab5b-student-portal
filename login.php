<?php
session_start();
require_once 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $matric   = trim($_POST['matric']);
    $password = $_POST['password'];

    $sql    = "SELECT * FROM users WHERE matric = '$matric'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        if ($password == $row['password']) {
            $_SESSION['matric'] = $row['matric'];
            $_SESSION['name']   = $row['name'];
            $_SESSION['role']   = $row['role'];
            header("Location: home.php");
            exit();
        } else {
            $error = 'Incorrect password. Please try again.';
        }
    } else {
        $error = 'No account found with that matric number.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login — Student Portal</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=Mulish:wght@300;400;500;600&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --bg:         #0b0f1a;
      --surface:    #111827;
      --card:       #161d2e;
      --border:     #1f2d47;
      --accent:     #3b82f6;
      --accent-glow:#1d4ed8;
      --danger:     #ef4444;
      --text:       #f0f4ff;
      --muted:      #6b7a99;
      --label:      #94a3b8;
    }

    html, body { height: 100%; }

    body {
      font-family: 'Mulish', sans-serif;
      background-color: var(--bg);
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      padding: 1.5rem;
      position: relative;
      overflow: hidden;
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
      top: -150px; left: -100px;
    }
    .bg-blob-2 {
      width: 400px; height: 400px;
      background: radial-gradient(circle, rgba(16,185,129,0.1) 0%, transparent 70%);
      bottom: -100px; right: -80px;
    }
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

    .card {
      position: relative;
      z-index: 1;
      width: 100%;
      max-width: 430px;
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: 20px;
      padding: 2.8rem 2.6rem;
      box-shadow: 0 0 0 1px rgba(59,130,246,0.06), 0 32px 80px rgba(0,0,0,0.5);
      animation: riseIn 0.55s cubic-bezier(0.22, 1, 0.36, 1) both;
    }
    @keyframes riseIn {
      from { opacity: 0; transform: translateY(28px) scale(0.97); }
      to   { opacity: 1; transform: translateY(0) scale(1); }
    }
    .card::before {
      content: '';
      position: absolute;
      top: 0; left: 10%; right: 10%;
      height: 2px;
      background: linear-gradient(90deg, transparent, var(--accent), transparent);
      border-radius: 0 0 4px 4px;
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      margin-bottom: 2.2rem;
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

    .alert {
      display: flex;
      align-items: flex-start;
      gap: 0.6rem;
      background: rgba(239,68,68,0.08);
      border: 1px solid rgba(239,68,68,0.25);
      color: #fca5a5;
      padding: 0.85rem 1rem;
      border-radius: 10px;
      font-size: 0.855rem;
      line-height: 1.5;
      margin-bottom: 1.6rem;
      animation: shake 0.35s ease;
    }
    @keyframes shake {
      0%,100% { transform: translateX(0); }
      20%      { transform: translateX(-5px); }
      60%      { transform: translateX(4px); }
    }
    .alert svg { flex-shrink: 0; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; margin-top: 1px; }

    .field { margin-bottom: 1.25rem; }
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

    .input-wrap input {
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
    }
    .input-wrap input::placeholder { color: #374357; }
    .input-wrap input:focus {
      border-color: var(--accent);
      background: #0f1726;
      box-shadow: 0 0 0 3px rgba(59,130,246,0.15);
    }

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

    .btn-login {
      width: 100%;
      padding: 0.9rem;
      margin-top: 0.5rem;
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
    .btn-login::after {
      content: '';
      position: absolute;
      inset: 0;
      background: linear-gradient(to bottom, rgba(255,255,255,0.08), transparent);
      pointer-events: none;
    }
    .btn-login:hover { opacity: 0.92; box-shadow: 0 8px 30px rgba(59,130,246,0.45); transform: translateY(-1px); }
    .btn-login:active { transform: scale(0.98); }

    .card-footer {
      text-align: center;
      margin-top: 1.8rem;
      font-size: 0.85rem;
      color: var(--muted);
    }
    .card-footer a { color: var(--accent); text-decoration: none; font-weight: 600; }
    .card-footer a:hover { text-decoration: underline; }

    @media (max-width: 480px) {
      .card { padding: 2rem 1.5rem; }
      .form-heading h2 { font-size: 1.4rem; }
    }
  </style>
</head>
<body>

<div class="bg-grid"></div>
<div class="bg-blob bg-blob-1"></div>
<div class="bg-blob bg-blob-2"></div>

<div class="card">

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

  <div class="form-heading">
    <h2>Welcome back</h2>
    <p>Sign in with your matric number to continue</p>
  </div>

  <?php if (!empty($error)): ?>
  <div class="alert">
    <svg width="16" height="16" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
    <?= htmlspecialchars($error) ?>
  </div>
  <?php endif; ?>

  <form method="POST" action="">

    <div class="field">
      <label for="matric">Matric Number</label>
      <div class="input-wrap">
        <span class="input-icon">
          <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        </span>
        <input
          type="text"
          id="matric"
          name="matric"
          placeholder="e.g. A12BC3456"
          value="<?= htmlspecialchars($_POST['matric'] ?? '') ?>"
          required
          autocomplete="off"
          spellcheck="false"
        />
      </div>
    </div>

    <div class="field">
      <label for="password">Password</label>
      <div class="input-wrap">
        <span class="input-icon">
          <svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
        </span>
        <input
          type="password"
          id="password"
          name="password"
          placeholder="Enter your password"
          required
          autocomplete="current-password"
        />
        <button type="button" class="toggle-pw" onclick="togglePw()" aria-label="Toggle password visibility">
          <svg id="eye-open" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
          <svg id="eye-shut" viewBox="0 0 24 24" style="display:none"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
        </button>
      </div>
    </div>

    <button type="submit" class="btn-login">Sign In</button>

  </form>

  <div class="card-footer">
    Don't have an account? <a href="register.php">Register here</a>
  </div>

</div>

<script>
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
</script>

</body>
</html>