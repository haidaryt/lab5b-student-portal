<?php
include 'db.php';

$matric = $_GET['matric'];

$query = "SELECT * FROM users WHERE matric='$matric'";
$result = mysqli_query($conn, $query);

$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

    $name = $_POST['name'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    $sql = "UPDATE users 
            SET name='$name',
                password='$password',
                role='$role'
            WHERE matric='$matric'";

    mysqli_query($conn, $sql);

    header("Location: home.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Update User — Student Portal</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=Mulish:wght@300;400;500;600&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --bg:          #0b0f1a;
      --surface:     #111827;
      --card:        #161d2e;
      --card-hover:  #1a2438;
      --border:      #1f2d47;
      --accent:      #3b82f6;
      --accent-glow: #1d4ed8;
      --accent-dim:  rgba(59,130,246,0.12);
      --green:       #10b981;
      --green-dim:   rgba(16,185,129,0.12);
      --amber:       #f59e0b;
      --rose:        #f43f5e;
      --rose-dim:    rgba(244,63,94,0.12);
      --text:        #f0f4ff;
      --text-soft:   #cbd5e1;
      --muted:       #6b7a99;
      --label:       #94a3b8;
    }

    html, body { height: 100%; }

    body {
      font-family: 'Mulish', sans-serif;
      background-color: var(--bg);
      color: var(--text);
      min-height: 100vh;
    }

    /* ── Background grid ── */
    .bg-grid {
      position: fixed;
      inset: 0;
      background-image:
        linear-gradient(rgba(59,130,246,0.03) 1px, transparent 1px),
        linear-gradient(90deg, rgba(59,130,246,0.03) 1px, transparent 1px);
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
      width: 420px; height: 420px;
      background: radial-gradient(circle, rgba(59,130,246,0.13) 0%, transparent 70%);
      top: -100px; right: -80px;
    }
    .bg-blob-2 {
      width: 320px; height: 320px;
      background: radial-gradient(circle, rgba(16,185,129,0.08) 0%, transparent 70%);
      bottom: -60px; left: -60px;
    }

    /* ── Layout ── */
    .layout {
      position: relative;
      z-index: 1;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    /* ══════════════════════
       NAVBAR
    ══════════════════════ */
    .navbar {
      background: rgba(22,29,46,0.85);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border-bottom: 1px solid var(--border);
      padding: 0 2rem;
      height: 64px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      position: sticky;
      top: 0;
      z-index: 100;
    }
    .navbar-left {
      display: flex;
      align-items: center;
      gap: 0.75rem;
    }
    .brand-icon {
      width: 36px; height: 36px;
      background: linear-gradient(135deg, var(--accent), var(--accent-glow));
      border-radius: 9px;
      display: flex; align-items: center; justify-content: center;
      box-shadow: 0 4px 14px rgba(59,130,246,0.35);
      flex-shrink: 0;
    }
    .brand-icon svg {
      width: 19px; height: 19px;
      stroke: #fff; fill: none;
      stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
    }
    .brand-name {
      font-family: 'Syne', sans-serif;
      font-size: 1.1rem;
      font-weight: 700;
      color: var(--text);
      letter-spacing: -0.01em;
    }
    .brand-sep {
      width: 1px; height: 20px;
      background: var(--border);
      margin: 0 0.1rem;
    }
    .nav-page-label {
      font-size: 0.82rem;
      color: var(--muted);
      font-weight: 500;
    }
    .btn-back {
      display: flex;
      align-items: center;
      gap: 0.4rem;
      padding: 0.45rem 0.9rem;
      background: var(--accent-dim);
      border: 1px solid rgba(59,130,246,0.22);
      border-radius: 8px;
      color: #93c5fd;
      font-family: 'Mulish', sans-serif;
      font-size: 0.82rem;
      font-weight: 600;
      text-decoration: none;
      transition: background 0.2s, border-color 0.2s, transform 0.15s;
    }
    .btn-back svg {
      width: 14px; height: 14px;
      stroke: currentColor; fill: none;
      stroke-width: 2.2; stroke-linecap: round; stroke-linejoin: round;
    }
    .btn-back:hover {
      background: rgba(59,130,246,0.2);
      border-color: rgba(59,130,246,0.45);
      transform: translateY(-1px);
    }

    /* ══════════════════════
       MAIN
    ══════════════════════ */
    .main {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: flex-start;
      padding: 2.5rem 1.5rem 3rem;
    }

    .update-wrap {
      width: 100%;
      max-width: 540px;
      animation: riseIn 0.5s cubic-bezier(0.22,1,0.36,1) both;
    }
    @keyframes riseIn {
      from { opacity: 0; transform: translateY(22px) scale(0.98); }
      to   { opacity: 1; transform: translateY(0)    scale(1);    }
    }

    /* Page heading above card */
    .update-header {
      margin-bottom: 1.5rem;
    }
    .update-header h1 {
      font-family: 'Syne', sans-serif;
      font-size: 1.65rem;
      font-weight: 800;
      color: var(--text);
      letter-spacing: -0.02em;
    }
    .update-header p {
      margin-top: 0.35rem;
      font-size: 0.875rem;
      color: var(--muted);
    }

    /* Matric pill */
    .matric-pill {
      display: inline-flex;
      align-items: center;
      gap: 0.45rem;
      background: var(--accent-dim);
      border: 1px solid rgba(59,130,246,0.22);
      border-radius: 999px;
      padding: 0.28rem 0.85rem 0.28rem 0.55rem;
      margin-top: 0.6rem;
    }
    .matric-pill svg {
      width: 13px; height: 13px;
      stroke: var(--accent); fill: none;
      stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
    }
    .matric-pill span {
      font-family: 'Syne', sans-serif;
      font-size: 0.8rem;
      font-weight: 700;
      color: var(--accent);
      letter-spacing: 0.04em;
    }

    /* Card */
    .card {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: 18px;
      overflow: hidden;
      box-shadow: 0 24px 60px rgba(0,0,0,0.4), 0 0 0 1px rgba(59,130,246,0.05);
      position: relative;
    }
    /* Top accent line */
    .card::before {
      content: '';
      position: absolute;
      top: 0; left: 10%; right: 10%;
      height: 2px;
      background: linear-gradient(90deg, transparent, var(--accent), transparent);
    }

    .card-header {
      padding: 1.4rem 1.8rem 1.2rem;
      border-bottom: 1px solid var(--border);
      display: flex;
      align-items: center;
      gap: 0.8rem;
    }
    .card-header-icon {
      width: 38px; height: 38px;
      background: var(--accent-dim);
      border: 1px solid rgba(59,130,246,0.2);
      border-radius: 10px;
      display: flex; align-items: center; justify-content: center;
      flex-shrink: 0;
    }
    .card-header-icon svg {
      width: 18px; height: 18px;
      stroke: var(--accent); fill: none;
      stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
    }
    .card-header-text h2 {
      font-family: 'Syne', sans-serif;
      font-size: 1rem;
      font-weight: 700;
      color: var(--text);
    }
    .card-header-text p {
      font-size: 0.775rem;
      color: var(--muted);
      margin-top: 1px;
    }

    /* Form body */
    .card-body {
      padding: 1.8rem;
    }

    .field { margin-bottom: 1.3rem; }
    .field:last-of-type { margin-bottom: 0; }

    .field label {
      display: block;
      font-size: 0.775rem;
      font-weight: 700;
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
      width: 16px; height: 16px;
      stroke: currentColor; fill: none;
      stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
    }

    .input-wrap input,
    .input-wrap select {
      width: 100%;
      padding: 0.82rem 1rem 0.82rem 2.65rem;
      background: var(--surface);
      border: 1.5px solid var(--border);
      border-radius: 10px;
      color: var(--text);
      font-family: 'Mulish', sans-serif;
      font-size: 0.93rem;
      outline: none;
      transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
      appearance: none;
      -webkit-appearance: none;
    }
    .input-wrap input::placeholder { color: #2d3d58; }
    .input-wrap input:focus,
    .input-wrap select:focus {
      border-color: var(--accent);
      background: #0f1726;
      box-shadow: 0 0 0 3px rgba(59,130,246,0.15);
    }

    /* Readonly / disabled styling */
    .input-wrap input[readonly] {
      color: var(--muted);
      cursor: not-allowed;
      background: rgba(17,24,39,0.6);
      border-style: dashed;
    }
    .readonly-note {
      font-size: 0.73rem;
      color: var(--muted);
      margin-top: 5px;
      display: flex;
      align-items: center;
      gap: 0.3rem;
    }
    .readonly-note svg {
      width: 12px; height: 12px;
      stroke: currentColor; fill: none;
      stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
      flex-shrink: 0;
    }

    /* Select chevron */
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
    .input-wrap select option {
      background: var(--surface);
      color: var(--text);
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
      width: 16px; height: 16px;
      stroke: currentColor; fill: none;
      stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
    }

    /* Divider */
    .field-divider {
      height: 1px;
      background: var(--border);
      margin: 1.5rem 0;
    }

    /* Card footer — buttons */
    .card-footer {
      padding: 1.2rem 1.8rem;
      border-top: 1px solid var(--border);
      background: var(--surface);
      display: flex;
      gap: 0.75rem;
      justify-content: flex-end;
    }

    .btn-cancel {
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
      padding: 0.65rem 1.2rem;
      background: transparent;
      border: 1.5px solid var(--border);
      border-radius: 9px;
      color: var(--muted);
      font-family: 'Mulish', sans-serif;
      font-size: 0.88rem;
      font-weight: 600;
      text-decoration: none;
      cursor: pointer;
      transition: background 0.18s, border-color 0.18s, color 0.18s, transform 0.15s;
    }
    .btn-cancel svg {
      width: 14px; height: 14px;
      stroke: currentColor; fill: none;
      stroke-width: 2.2; stroke-linecap: round; stroke-linejoin: round;
    }
    .btn-cancel:hover {
      background: rgba(255,255,255,0.04);
      border-color: var(--label);
      color: var(--text-soft);
      transform: translateY(-1px);
    }

    .btn-save {
      display: inline-flex;
      align-items: center;
      gap: 0.45rem;
      padding: 0.65rem 1.5rem;
      background: linear-gradient(135deg, var(--accent), var(--accent-glow));
      border: none;
      border-radius: 9px;
      color: #fff;
      font-family: 'Syne', sans-serif;
      font-size: 0.9rem;
      font-weight: 700;
      cursor: pointer;
      letter-spacing: 0.01em;
      transition: opacity 0.2s, transform 0.15s, box-shadow 0.2s;
      box-shadow: 0 5px 20px rgba(59,130,246,0.3);
      position: relative;
      overflow: hidden;
    }
    .btn-save::after {
      content: '';
      position: absolute;
      inset: 0;
      background: linear-gradient(to bottom, rgba(255,255,255,0.09), transparent);
      pointer-events: none;
    }
    .btn-save svg {
      width: 15px; height: 15px;
      stroke: currentColor; fill: none;
      stroke-width: 2.2; stroke-linecap: round; stroke-linejoin: round;
    }
    .btn-save:hover {
      opacity: 0.91;
      transform: translateY(-1px);
      box-shadow: 0 8px 28px rgba(59,130,246,0.42);
    }
    .btn-save:active { transform: scale(0.98); }

    /* ── Responsive ── */
    @media (max-width: 600px) {
      .navbar { padding: 0 1rem; }
      .main   { padding: 1.8rem 1rem 2.5rem; }
      .card-body   { padding: 1.4rem; }
      .card-footer { padding: 1rem 1.4rem; flex-direction: column-reverse; }
      .btn-cancel, .btn-save { justify-content: center; }
      .update-header h1 { font-size: 1.4rem; }
    }
  </style>
</head>
<body>

<div class="bg-grid"></div>
<div class="bg-blob bg-blob-1"></div>
<div class="bg-blob bg-blob-2"></div>

<div class="layout">

  <!-- ══ NAVBAR ══ -->
  <nav class="navbar">
    <div class="navbar-left">
      <div class="brand-icon">
        <svg viewBox="0 0 24 24">
          <path d="M12 2L2 7l10 5 10-5-10-5z"/>
          <polyline points="2 17 12 22 22 17"/>
          <polyline points="2 12 12 17 22 12"/>
        </svg>
      </div>
      <span class="brand-name">Student Portal</span>
      <div class="brand-sep"></div>
      <span class="nav-page-label">Update User</span>
    </div>
    <a href="home.php" class="btn-back">
      <svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
      Back to Dashboard
    </a>
  </nav>

  <!-- ══ MAIN ══ -->
  <main class="main">
    <div class="update-wrap">

      <!-- Page heading -->
      <div class="update-header">
        <h1>Edit User Record</h1>
        <p>Update the details for the selected user below</p>
        <div class="matric-pill">
          <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
          <span><?php echo htmlspecialchars($row['matric']); ?></span>
        </div>
      </div>

      <!-- Card -->
      <div class="card">

        <div class="card-header">
          <div class="card-header-icon">
            <svg viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
          </div>
          <div class="card-header-text">
            <h2>User Information</h2>
            <p>Fields marked with * are required</p>
          </div>
        </div>

        <form method="POST">
          <div class="card-body">

            <!-- Matric (readonly) -->
            <div class="field">
              <label for="matric_display">Matric Number</label>
              <div class="input-wrap">
                <span class="input-icon">
                  <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                </span>
                <input
                  type="text"
                  id="matric_display"
                  value="<?php echo htmlspecialchars($row['matric']); ?>"
                  readonly
                />
              </div>
              <div class="readonly-note">
                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                Matric number cannot be changed
              </div>
            </div>

            <div class="field-divider"></div>

            <!-- Full Name -->
            <div class="field">
              <label for="name">Full Name *</label>
              <div class="input-wrap">
                <span class="input-icon">
                  <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                </span>
                <input
                  type="text"
                  id="name"
                  name="name"
                  value="<?php echo htmlspecialchars($row['name']); ?>"
                  required
                  autocomplete="name"
                />
              </div>
            </div>

            <!-- Password -->
            <div class="field">
              <label for="password">Password *</label>
              <div class="input-wrap">
                <span class="input-icon">
                  <svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                </span>
                <input
                  type="password"
                  id="password"
                  name="password"
                  value="<?php echo htmlspecialchars($row['password']); ?>"
                  required
                  autocomplete="new-password"
                />
                <button type="button" class="toggle-pw" onclick="togglePw()" aria-label="Toggle password visibility">
                  <svg id="eye-open" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                  <svg id="eye-shut" viewBox="0 0 24 24" style="display:none"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                </button>
              </div>
            </div>

            <!-- Role -->
            <div class="field">
              <label for="role">Role *</label>
              <div class="input-wrap select-wrap">
                <span class="input-icon">
                  <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </span>
                <select id="role" name="role" required>
                  <option value="student"  <?php echo ($row['role'] == 'student')  ? 'selected' : ''; ?>>Student</option>
                  <option value="lecturer" <?php echo ($row['role'] == 'lecturer') ? 'selected' : ''; ?>>Lecturer</option>
                  <option value="admin"    <?php echo ($row['role'] == 'admin')    ? 'selected' : ''; ?>>Admin</option>
                </select>
              </div>
            </div>

          </div><!-- /.card-body -->

          <div class="card-footer">
            <a href="home.php" class="btn-cancel">
              <svg viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
              Cancel
            </a>
            <button type="submit" name="update" class="btn-save">
              <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
              Save Changes
            </button>
          </div>

        </form>
      </div><!-- /.card -->

    </div><!-- /.update-wrap -->
  </main>

</div><!-- /.layout -->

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