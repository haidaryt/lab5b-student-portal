<?php
include 'db.php';

$matric = $_GET['matric'];

// Fetch user details to show in confirmation card
$fetch  = "SELECT * FROM users WHERE matric='$matric'";
$result = mysqli_query($conn, $fetch);
$row    = mysqli_fetch_assoc($result);

// ── If confirmed, run the original delete logic ──
if(isset($_POST['confirm_delete'])){

    $sql = "DELETE FROM users WHERE matric='$matric'";
    mysqli_query($conn, $sql);
    header("Location: home.php");
    exit();

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Delete User — Student Portal</title>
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
      --accent-dim:  rgba(59,130,246,0.12);
      --rose:        #f43f5e;
      --rose-glow:   #be123c;
      --rose-dim:    rgba(244,63,94,0.10);
      --rose-border: rgba(244,63,94,0.25);
      --amber:       #f59e0b;
      --amber-dim:   rgba(245,158,11,0.10);
      --amber-border:rgba(245,158,11,0.25);
      --green:       #10b981;
      --green-dim:   rgba(16,185,129,0.10);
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

    /* ── Background ── */
    .bg-grid {
      position: fixed; inset: 0;
      background-image:
        linear-gradient(rgba(59,130,246,0.03) 1px, transparent 1px),
        linear-gradient(90deg, rgba(59,130,246,0.03) 1px, transparent 1px);
      background-size: 48px 48px;
      z-index: 0; pointer-events: none;
    }
    .bg-blob {
      position: fixed; border-radius: 50%;
      filter: blur(90px); pointer-events: none; z-index: 0;
    }
    .bg-blob-1 {
      width: 420px; height: 420px;
      background: radial-gradient(circle, rgba(244,63,94,0.12) 0%, transparent 70%);
      top: -100px; right: -80px;
    }
    .bg-blob-2 {
      width: 320px; height: 320px;
      background: radial-gradient(circle, rgba(59,130,246,0.08) 0%, transparent 70%);
      bottom: -60px; left: -60px;
    }

    /* ── Layout ── */
    .layout {
      position: relative; z-index: 1;
      display: flex; flex-direction: column;
      min-height: 100vh;
    }

    /* ══ NAVBAR ══ */
    .navbar {
      background: rgba(22,29,46,0.85);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border-bottom: 1px solid var(--border);
      padding: 0 2rem; height: 64px;
      display: flex; align-items: center;
      justify-content: space-between;
      position: sticky; top: 0; z-index: 100;
    }
    .navbar-left {
      display: flex; align-items: center; gap: 0.75rem;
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
      font-size: 1.1rem; font-weight: 700;
      color: var(--text); letter-spacing: -0.01em;
    }
    .brand-sep {
      width: 1px; height: 20px;
      background: var(--border); margin: 0 0.1rem;
    }
    .nav-page-label {
      font-size: 0.82rem; color: var(--muted); font-weight: 500;
    }
    .btn-back {
      display: flex; align-items: center; gap: 0.4rem;
      padding: 0.45rem 0.9rem;
      background: var(--accent-dim);
      border: 1px solid rgba(59,130,246,0.22);
      border-radius: 8px; color: #93c5fd;
      font-family: 'Mulish', sans-serif;
      font-size: 0.82rem; font-weight: 600;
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

    /* ══ MAIN ══ */
    .main {
      flex: 1; display: flex;
      justify-content: center; align-items: center;
      padding: 2.5rem 1.5rem 3rem;
    }

    .delete-wrap {
      width: 100%; max-width: 500px;
      animation: riseIn 0.5s cubic-bezier(0.22,1,0.36,1) both;
    }
    @keyframes riseIn {
      from { opacity: 0; transform: translateY(24px) scale(0.97); }
      to   { opacity: 1; transform: translateY(0)    scale(1);    }
    }

    /* ── Warning badge above card ── */
    .warning-badge {
      display: flex; align-items: center;
      justify-content: center; gap: 0.5rem;
      background: var(--rose-dim);
      border: 1px solid var(--rose-border);
      border-radius: 999px;
      padding: 0.4rem 1.1rem;
      width: fit-content;
      margin: 0 auto 1.4rem;
    }
    .warning-badge svg {
      width: 14px; height: 14px;
      stroke: var(--rose); fill: none;
      stroke-width: 2.5; stroke-linecap: round; stroke-linejoin: round;
    }
    .warning-badge span {
      font-size: 0.78rem; font-weight: 700;
      color: var(--rose); letter-spacing: 0.07em;
      text-transform: uppercase;
    }

    /* ── Card ── */
    .card {
      background: var(--card);
      border: 1px solid var(--rose-border);
      border-radius: 18px; overflow: hidden;
      box-shadow:
        0 0 0 1px rgba(244,63,94,0.06),
        0 24px 60px rgba(0,0,0,0.45),
        0 0 60px rgba(244,63,94,0.06);
      position: relative;
    }
    /* Top rose accent bar */
    .card::before {
      content: '';
      position: absolute;
      top: 0; left: 8%; right: 8%;
      height: 2px;
      background: linear-gradient(90deg, transparent, var(--rose), transparent);
    }

    /* ── Card top icon block ── */
    .card-icon-block {
      display: flex; flex-direction: column;
      align-items: center; text-align: center;
      padding: 2.4rem 2rem 1.6rem;
      border-bottom: 1px solid rgba(31,45,71,0.7);
    }
    .danger-icon-ring {
      position: relative;
      width: 72px; height: 72px;
      margin-bottom: 1.4rem;
    }
    /* Pulsing ring */
    .danger-icon-ring::before {
      content: '';
      position: absolute; inset: -6px;
      border-radius: 50%;
      border: 2px solid rgba(244,63,94,0.25);
      animation: pulse-ring 2s ease-out infinite;
    }
    .danger-icon-ring::after {
      content: '';
      position: absolute; inset: -12px;
      border-radius: 50%;
      border: 2px solid rgba(244,63,94,0.1);
      animation: pulse-ring 2s 0.4s ease-out infinite;
    }
    @keyframes pulse-ring {
      0%   { opacity: 1;  transform: scale(1); }
      100% { opacity: 0;  transform: scale(1.3); }
    }
    .danger-icon {
      width: 72px; height: 72px;
      background: var(--rose-dim);
      border: 1.5px solid var(--rose-border);
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      position: relative; z-index: 1;
    }
    .danger-icon svg {
      width: 30px; height: 30px;
      stroke: var(--rose); fill: none;
      stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round;
    }

    .card-icon-block h2 {
      font-family: 'Syne', sans-serif;
      font-size: 1.35rem; font-weight: 800;
      color: var(--text); letter-spacing: -0.02em;
      margin-bottom: 0.45rem;
    }
    .card-icon-block p {
      font-size: 0.875rem; color: var(--muted);
      line-height: 1.6; max-width: 320px;
    }

    /* ── User info summary ── */
    .user-summary {
      margin: 1.6rem 1.8rem;
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 12px;
      overflow: hidden;
    }
    .user-summary-header {
      padding: 0.65rem 1.1rem;
      background: rgba(244,63,94,0.06);
      border-bottom: 1px solid var(--border);
      font-size: 0.72rem; font-weight: 700;
      color: var(--rose); letter-spacing: 0.07em;
      text-transform: uppercase;
    }
    .user-summary-body { padding: 0; }
    .summary-row {
      display: flex; align-items: center;
      padding: 0.75rem 1.1rem;
      border-bottom: 1px solid rgba(31,45,71,0.5);
      gap: 0.85rem;
    }
    .summary-row:last-child { border-bottom: none; }
    .summary-icon {
      width: 28px; height: 28px; flex-shrink: 0;
      background: var(--accent-dim);
      border-radius: 7px;
      display: flex; align-items: center; justify-content: center;
    }
    .summary-icon svg {
      width: 13px; height: 13px;
      stroke: var(--accent); fill: none;
      stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
    }
    .summary-label {
      font-size: 0.75rem; color: var(--muted);
      font-weight: 600; text-transform: uppercase;
      letter-spacing: 0.06em; width: 72px; flex-shrink: 0;
    }
    .summary-value {
      font-size: 0.88rem; color: var(--text-soft);
      font-weight: 600; flex: 1;
    }
    .summary-value.matric-val {
      font-family: 'Syne', sans-serif;
      color: var(--text); font-size: 0.85rem;
      letter-spacing: 0.03em;
    }

    /* Role badge inside summary */
    .role-badge {
      display: inline-flex; align-items: center;
      padding: 0.2rem 0.65rem;
      border-radius: 999px;
      font-size: 0.74rem; font-weight: 700;
      text-transform: capitalize; letter-spacing: 0.02em;
    }
    .role-badge.student  { background: var(--accent-dim); color: var(--accent); border: 1px solid rgba(59,130,246,0.2); }
    .role-badge.lecturer { background: var(--green-dim);  color: var(--green);  border: 1px solid rgba(16,185,129,0.2); }
    .role-badge.admin    { background: var(--rose-dim);   color: var(--rose);   border: 1px solid var(--rose-border); }
    .role-badge.other    { background: var(--amber-dim);  color: var(--amber);  border: 1px solid var(--amber-border); }

    /* ── Irreversible warning note ── */
    .irrev-note {
      margin: 0 1.8rem 1.6rem;
      background: var(--amber-dim);
      border: 1px solid var(--amber-border);
      border-radius: 10px;
      padding: 0.8rem 1rem;
      display: flex; align-items: flex-start; gap: 0.6rem;
    }
    .irrev-note svg {
      width: 15px; height: 15px; flex-shrink: 0; margin-top: 1px;
      stroke: var(--amber); fill: none;
      stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
    }
    .irrev-note p {
      font-size: 0.825rem; color: #fcd34d; line-height: 1.55;
    }
    .irrev-note strong { font-weight: 700; }

    /* ── Card footer ── */
    .card-footer {
      padding: 1.1rem 1.8rem;
      border-top: 1px solid var(--border);
      background: var(--surface);
      display: flex; gap: 0.75rem;
      justify-content: flex-end;
    }

    .btn-cancel {
      display: inline-flex; align-items: center; gap: 0.4rem;
      padding: 0.65rem 1.2rem;
      background: transparent;
      border: 1.5px solid var(--border);
      border-radius: 9px; color: var(--muted);
      font-family: 'Mulish', sans-serif;
      font-size: 0.88rem; font-weight: 600;
      text-decoration: none; cursor: pointer;
      transition: background 0.18s, border-color 0.18s, color 0.18s, transform 0.15s;
    }
    .btn-cancel svg {
      width: 14px; height: 14px;
      stroke: currentColor; fill: none;
      stroke-width: 2.2; stroke-linecap: round; stroke-linejoin: round;
    }
    .btn-cancel:hover {
      background: rgba(255,255,255,0.04);
      border-color: var(--label); color: var(--text-soft);
      transform: translateY(-1px);
    }

    .btn-delete-confirm {
      display: inline-flex; align-items: center; gap: 0.45rem;
      padding: 0.65rem 1.4rem;
      background: linear-gradient(135deg, var(--rose), var(--rose-glow));
      border: none; border-radius: 9px; color: #fff;
      font-family: 'Syne', sans-serif;
      font-size: 0.9rem; font-weight: 700;
      cursor: pointer; letter-spacing: 0.01em;
      transition: opacity 0.2s, transform 0.15s, box-shadow 0.2s;
      box-shadow: 0 5px 20px rgba(244,63,94,0.32);
      position: relative; overflow: hidden;
    }
    .btn-delete-confirm::after {
      content: '';
      position: absolute; inset: 0;
      background: linear-gradient(to bottom, rgba(255,255,255,0.09), transparent);
      pointer-events: none;
    }
    .btn-delete-confirm svg {
      width: 15px; height: 15px;
      stroke: currentColor; fill: none;
      stroke-width: 2.2; stroke-linecap: round; stroke-linejoin: round;
    }
    .btn-delete-confirm:hover {
      opacity: 0.91;
      transform: translateY(-1px);
      box-shadow: 0 8px 28px rgba(244,63,94,0.45);
    }
    .btn-delete-confirm:active { transform: scale(0.98); }

    /* ── Responsive ── */
    @media (max-width: 560px) {
      .navbar { padding: 0 1rem; }
      .main   { padding: 1.8rem 1rem 2.5rem; align-items: flex-start; }
      .card-icon-block { padding: 2rem 1.4rem 1.4rem; }
      .user-summary, .irrev-note { margin-left: 1.2rem; margin-right: 1.2rem; }
      .card-footer { flex-direction: column-reverse; padding: 1rem 1.2rem; }
      .btn-cancel, .btn-delete-confirm { justify-content: center; }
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
      <span class="nav-page-label">Delete User</span>
    </div>
    <a href="home.php" class="btn-back">
      <svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
      Back to Dashboard
    </a>
  </nav>

  <!-- ══ MAIN ══ -->
  <main class="main">
    <div class="delete-wrap">

      <!-- Warning badge -->
      <div class="warning-badge">
        <svg viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
        <span>Danger Zone</span>
      </div>

      <!-- Card -->
      <div class="card">

        <!-- Icon + heading -->
        <div class="card-icon-block">
          <div class="danger-icon-ring">
            <div class="danger-icon">
              <svg viewBox="0 0 24 24">
                <polyline points="3 6 5 6 21 6"/>
                <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                <path d="M10 11v6"/><path d="M14 11v6"/>
                <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
              </svg>
            </div>
          </div>
          <h2>Delete User Account</h2>
          <p>You are about to permanently delete this user from the system. Please review the details below before confirming.</p>
        </div>

        <!-- User info summary -->
        <?php if($row): ?>
        <div class="user-summary">
          <div class="user-summary-header">User to be deleted</div>
          <div class="user-summary-body">

            <div class="summary-row">
              <div class="summary-icon">
                <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
              </div>
              <span class="summary-label">Matric</span>
              <span class="summary-value matric-val"><?php echo htmlspecialchars($row['matric']); ?></span>
            </div>

            <div class="summary-row">
              <div class="summary-icon">
                <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
              </div>
              <span class="summary-label">Name</span>
              <span class="summary-value"><?php echo htmlspecialchars($row['name']); ?></span>
            </div>

            <div class="summary-row">
              <div class="summary-icon">
                <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
              </div>
              <span class="summary-label">Role</span>
              <?php
                $role_lc    = strtolower($row['role']);
                $role_class = in_array($role_lc, ['student','lecturer','admin']) ? $role_lc : 'other';
              ?>
              <span class="role-badge <?php echo $role_class; ?>"><?php echo htmlspecialchars($row['role']); ?></span>
            </div>

          </div>
        </div>
        <?php endif; ?>

        <!-- Irreversible warning -->
        <div class="irrev-note">
          <svg viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
          <p><strong>This action cannot be undone.</strong> Deleting this user will permanently remove all their data from the database. There is no way to recover it.</p>
        </div>

        <!-- Buttons -->
        <form method="POST">
          <div class="card-footer">
            <a href="home.php" class="btn-cancel">
              <svg viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
              Cancel
            </a>
            <button type="submit" name="confirm_delete" class="btn-delete-confirm">
              <svg viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
              Yes, Delete User
            </button>
          </div>
        </form>

      </div><!-- /.card -->
    </div><!-- /.delete-wrap -->
  </main>

</div><!-- /.layout -->

</body>
</html>