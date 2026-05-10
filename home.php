<?php

session_start();

if(!isset($_SESSION['matric'])){
    header("Location: login.php");
}

include 'db.php';

$sql = "SELECT * FROM users";
$result = mysqli_query($conn, $sql);

// Count totals for stat cards
$total_sql      = "SELECT COUNT(*) as cnt FROM users";
$student_sql    = "SELECT COUNT(*) as cnt FROM users WHERE role='student'";
$lecturer_sql   = "SELECT COUNT(*) as cnt FROM users WHERE role='lecturer'";
$admin_sql      = "SELECT COUNT(*) as cnt FROM users WHERE role='admin'";

$total_count    = mysqli_fetch_assoc(mysqli_query($conn, $total_sql))['cnt'];
$student_count  = mysqli_fetch_assoc(mysqli_query($conn, $student_sql))['cnt'];
$lecturer_count = mysqli_fetch_assoc(mysqli_query($conn, $lecturer_sql))['cnt'];
$admin_count    = mysqli_fetch_assoc(mysqli_query($conn, $admin_sql))['cnt'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Dashboard — Student Portal</title>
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
      --amber-dim:   rgba(245,158,11,0.12);
      --rose:        #f43f5e;
      --rose-dim:    rgba(244,63,94,0.12);
      --purple:      #a78bfa;
      --purple-dim:  rgba(167,139,250,0.12);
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

    /* ── Layout ── */
    .layout {
      position: relative;
      z-index: 1;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    /* ══════════════════════════════
       NAVBAR
    ══════════════════════════════ */
    .navbar {
      background: rgba(22, 29, 46, 0.85);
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
      margin: 0 0.25rem;
    }
    .nav-page-label {
      font-size: 0.82rem;
      color: var(--muted);
      font-weight: 500;
    }

    .navbar-right {
      display: flex;
      align-items: center;
      gap: 1rem;
    }
    .nav-user {
      display: flex;
      align-items: center;
      gap: 0.6rem;
    }
    .nav-avatar {
      width: 32px; height: 32px;
      background: linear-gradient(135deg, var(--accent-dim), var(--accent));
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      font-family: 'Syne', sans-serif;
      font-size: 0.78rem;
      font-weight: 700;
      color: #fff;
      border: 1.5px solid var(--accent);
      flex-shrink: 0;
    }
    .nav-user-info { line-height: 1.2; }
    .nav-user-name {
      font-size: 0.83rem;
      font-weight: 600;
      color: var(--text-soft);
    }
    .nav-user-role {
      font-size: 0.72rem;
      color: var(--muted);
      text-transform: capitalize;
    }

    .btn-logout {
      display: flex;
      align-items: center;
      gap: 0.4rem;
      padding: 0.45rem 0.9rem;
      background: rgba(244,63,94,0.1);
      border: 1px solid rgba(244,63,94,0.25);
      border-radius: 8px;
      color: #fb7185;
      font-family: 'Mulish', sans-serif;
      font-size: 0.82rem;
      font-weight: 600;
      text-decoration: none;
      cursor: pointer;
      transition: background 0.2s, border-color 0.2s, transform 0.15s;
    }
    .btn-logout svg {
      width: 14px; height: 14px;
      stroke: currentColor; fill: none;
      stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
    }
    .btn-logout:hover {
      background: rgba(244,63,94,0.18);
      border-color: rgba(244,63,94,0.45);
      transform: translateY(-1px);
    }

    /* ══════════════════════════════
       MAIN CONTENT
    ══════════════════════════════ */
    .main {
      flex: 1;
      padding: 2.2rem 2rem 3rem;
      max-width: 1200px;
      width: 100%;
      margin: 0 auto;
    }

    /* Page header */
    .page-header {
      margin-bottom: 2rem;
      animation: fadeUp 0.45s ease both;
    }
    .page-header h1 {
      font-family: 'Syne', sans-serif;
      font-size: 1.75rem;
      font-weight: 800;
      color: var(--text);
      letter-spacing: -0.02em;
      line-height: 1.2;
    }
    .page-header p {
      margin-top: 0.3rem;
      font-size: 0.875rem;
      color: var(--muted);
    }

    /* ── Stat Cards ── */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 1rem;
      margin-bottom: 2rem;
      animation: fadeUp 0.5s 0.05s ease both;
    }

    .stat-card {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: 14px;
      padding: 1.3rem 1.4rem;
      display: flex;
      align-items: center;
      gap: 1rem;
      transition: background 0.2s, transform 0.2s, box-shadow 0.2s;
      position: relative;
      overflow: hidden;
    }
    .stat-card::after {
      content: '';
      position: absolute;
      top: 0; left: 0; right: 0;
      height: 2px;
      border-radius: 14px 14px 0 0;
    }
    .stat-card:hover {
      background: var(--card-hover);
      transform: translateY(-2px);
      box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    }

    .stat-card.blue::after  { background: linear-gradient(90deg, var(--accent), transparent); }
    .stat-card.green::after { background: linear-gradient(90deg, var(--green), transparent); }
    .stat-card.amber::after { background: linear-gradient(90deg, var(--amber), transparent); }
    .stat-card.rose::after  { background: linear-gradient(90deg, var(--rose), transparent); }

    .stat-icon {
      width: 44px; height: 44px;
      border-radius: 11px;
      display: flex; align-items: center; justify-content: center;
      flex-shrink: 0;
    }
    .stat-icon svg {
      width: 20px; height: 20px;
      stroke: currentColor; fill: none;
      stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
    }
    .blue  .stat-icon { background: var(--accent-dim);  color: var(--accent); }
    .green .stat-icon { background: var(--green-dim);   color: var(--green);  }
    .amber .stat-icon { background: var(--amber-dim);   color: var(--amber);  }
    .rose  .stat-icon { background: var(--rose-dim);    color: var(--rose);   }

    .stat-info {}
    .stat-value {
      font-family: 'Syne', sans-serif;
      font-size: 1.7rem;
      font-weight: 800;
      color: var(--text);
      line-height: 1;
    }
    .stat-label {
      font-size: 0.78rem;
      color: var(--muted);
      margin-top: 3px;
      font-weight: 500;
    }

    /* ── Table card ── */
    .table-card {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: 16px;
      overflow: hidden;
      animation: fadeUp 0.55s 0.1s ease both;
      box-shadow: 0 4px 30px rgba(0,0,0,0.25);
    }

    .table-card-header {
      padding: 1.4rem 1.8rem;
      border-bottom: 1px solid var(--border);
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 1rem;
      flex-wrap: wrap;
    }
    .table-card-title {
      display: flex;
      align-items: center;
      gap: 0.65rem;
    }
    .table-card-title h2 {
      font-family: 'Syne', sans-serif;
      font-size: 1rem;
      font-weight: 700;
      color: var(--text);
    }
    .table-card-title .count-badge {
      background: var(--accent-dim);
      color: var(--accent);
      font-size: 0.72rem;
      font-weight: 700;
      padding: 0.2rem 0.55rem;
      border-radius: 999px;
      border: 1px solid rgba(59,130,246,0.2);
    }

    /* Search box */
    .search-wrap {
      position: relative;
    }
    .search-wrap svg {
      position: absolute;
      left: 0.75rem;
      top: 50%;
      transform: translateY(-50%);
      width: 15px; height: 15px;
      stroke: var(--muted); fill: none;
      stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
      pointer-events: none;
    }
    .search-wrap input {
      background: var(--surface);
      border: 1.5px solid var(--border);
      border-radius: 9px;
      padding: 0.5rem 0.9rem 0.5rem 2.3rem;
      color: var(--text);
      font-family: 'Mulish', sans-serif;
      font-size: 0.85rem;
      outline: none;
      width: 220px;
      transition: border-color 0.2s, box-shadow 0.2s;
    }
    .search-wrap input::placeholder { color: #2d3d58; }
    .search-wrap input:focus {
      border-color: var(--accent);
      box-shadow: 0 0 0 3px rgba(59,130,246,0.12);
    }

    /* Table */
    .table-scroll { overflow-x: auto; }

    table {
      width: 100%;
      border-collapse: collapse;
    }
    thead tr {
      background: var(--surface);
      border-bottom: 1px solid var(--border);
    }
    thead th {
      padding: 0.85rem 1.5rem;
      text-align: left;
      font-size: 0.72rem;
      font-weight: 700;
      color: var(--label);
      letter-spacing: 0.08em;
      text-transform: uppercase;
      white-space: nowrap;
    }
    tbody tr {
      border-bottom: 1px solid rgba(31,45,71,0.6);
      transition: background 0.15s;
    }
    tbody tr:last-child { border-bottom: none; }
    tbody tr:hover { background: rgba(59,130,246,0.04); }

    tbody td {
      padding: 1rem 1.5rem;
      font-size: 0.9rem;
      color: var(--text-soft);
      vertical-align: middle;
    }

    /* Matric cell */
    .matric-cell {
      font-family: 'Syne', sans-serif;
      font-size: 0.85rem;
      font-weight: 600;
      color: var(--text);
      letter-spacing: 0.03em;
    }

    /* Name with avatar */
    .name-cell {
      display: flex;
      align-items: center;
      gap: 0.7rem;
    }
    .row-avatar {
      width: 32px; height: 32px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--accent-dim), rgba(59,130,246,0.25));
      border: 1.5px solid rgba(59,130,246,0.25);
      display: flex; align-items: center; justify-content: center;
      font-family: 'Syne', sans-serif;
      font-size: 0.72rem;
      font-weight: 700;
      color: var(--accent);
      flex-shrink: 0;
      text-transform: uppercase;
    }
    .name-text { font-weight: 600; color: var(--text); }

    /* Role badge */
    .role-badge {
      display: inline-flex;
      align-items: center;
      gap: 0.3rem;
      padding: 0.28rem 0.7rem;
      border-radius: 999px;
      font-size: 0.75rem;
      font-weight: 700;
      text-transform: capitalize;
      letter-spacing: 0.02em;
    }
    .role-badge.student  { background: var(--accent-dim);  color: var(--accent); border: 1px solid rgba(59,130,246,0.2); }
    .role-badge.lecturer { background: var(--green-dim);   color: var(--green);  border: 1px solid rgba(16,185,129,0.2); }
    .role-badge.admin    { background: var(--rose-dim);    color: var(--rose);   border: 1px solid rgba(244,63,94,0.2);  }
    .role-badge.other    { background: var(--purple-dim);  color: var(--purple); border: 1px solid rgba(167,139,250,0.2);}

    /* Action buttons */
    .action-cell {
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }
    .btn-update, .btn-delete {
      display: inline-flex;
      align-items: center;
      gap: 0.35rem;
      padding: 0.42rem 0.85rem;
      border-radius: 7px;
      font-family: 'Mulish', sans-serif;
      font-size: 0.8rem;
      font-weight: 600;
      text-decoration: none;
      cursor: pointer;
      transition: background 0.18s, border-color 0.18s, transform 0.15s, box-shadow 0.18s;
      white-space: nowrap;
    }
    .btn-update svg, .btn-delete svg {
      width: 13px; height: 13px;
      stroke: currentColor; fill: none;
      stroke-width: 2.2; stroke-linecap: round; stroke-linejoin: round;
    }
    .btn-update {
      background: rgba(59,130,246,0.1);
      border: 1px solid rgba(59,130,246,0.25);
      color: #93c5fd;
    }
    .btn-update:hover {
      background: rgba(59,130,246,0.2);
      border-color: rgba(59,130,246,0.5);
      transform: translateY(-1px);
      box-shadow: 0 4px 12px rgba(59,130,246,0.2);
    }
    .btn-delete {
      background: rgba(244,63,94,0.08);
      border: 1px solid rgba(244,63,94,0.2);
      color: #fb7185;
    }
    .btn-delete:hover {
      background: rgba(244,63,94,0.18);
      border-color: rgba(244,63,94,0.45);
      transform: translateY(-1px);
      box-shadow: 0 4px 12px rgba(244,63,94,0.18);
    }

    /* Empty state */
    .empty-state {
      text-align: center;
      padding: 4rem 2rem;
      color: var(--muted);
    }
    .empty-state svg {
      width: 48px; height: 48px;
      stroke: var(--border); fill: none;
      stroke-width: 1.5; stroke-linecap: round; stroke-linejoin: round;
      margin-bottom: 1rem;
    }
    .empty-state p { font-size: 0.9rem; }

    /* Table footer */
    .table-footer {
      padding: 0.9rem 1.8rem;
      border-top: 1px solid var(--border);
      font-size: 0.78rem;
      color: var(--muted);
      background: var(--surface);
    }

    /* ── Animations ── */
    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(16px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    /* ── Responsive ── */
    @media (max-width: 900px) {
      .stats-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 640px) {
      .main { padding: 1.5rem 1rem 2rem; }
      .navbar { padding: 0 1rem; }
      .stats-grid { grid-template-columns: repeat(2, 1fr); gap: 0.75rem; }
      .nav-user-info { display: none; }
      .table-card-header { flex-direction: column; align-items: flex-start; }
      .search-wrap input { width: 100%; }
      .search-wrap { width: 100%; }
      thead th:nth-child(1) { display: none; }
      tbody td:nth-child(1) { display: none; }
    }
    @media (max-width: 420px) {
      .stats-grid { grid-template-columns: 1fr 1fr; }
      .stat-value { font-size: 1.4rem; }
    }
  </style>
</head>
<body>

<div class="bg-grid"></div>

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
      <span class="nav-page-label">Dashboard</span>
    </div>

    <div class="navbar-right">
      <div class="nav-user">
        <div class="nav-avatar">
          <?php echo strtoupper(substr($_SESSION['name'], 0, 2)); ?>
        </div>
        <div class="nav-user-info">
          <div class="nav-user-name"><?php echo htmlspecialchars($_SESSION['name']); ?></div>
          <div class="nav-user-role"><?php echo htmlspecialchars($_SESSION['role']); ?></div>
        </div>
      </div>
      <a href="logout.php" class="btn-logout">
        <svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
        Logout
      </a>
    </div>
  </nav>

  <!-- ══ MAIN ══ -->
  <main class="main">

    <!-- Page header -->
    <div class="page-header">
      <h1>User Management</h1>
      <p>View and manage all registered users in the system</p>
    </div>

    <!-- Stat cards -->
    <div class="stats-grid">
      <div class="stat-card blue">
        <div class="stat-icon">
          <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
        <div class="stat-info">
          <div class="stat-value"><?php echo $total_count; ?></div>
          <div class="stat-label">Total Users</div>
        </div>
      </div>

      <div class="stat-card green">
        <div class="stat-icon">
          <svg viewBox="0 0 24 24"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
        </div>
        <div class="stat-info">
          <div class="stat-value"><?php echo $student_count; ?></div>
          <div class="stat-label">Students</div>
        </div>
      </div>

      <div class="stat-card amber">
        <div class="stat-icon">
          <svg viewBox="0 0 24 24"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
        </div>
        <div class="stat-info">
          <div class="stat-value"><?php echo $lecturer_count; ?></div>
          <div class="stat-label">Lecturers</div>
        </div>
      </div>

      <div class="stat-card rose">
        <div class="stat-icon">
          <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M6 20v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2"/><line x1="18" y1="8" x2="23" y2="13"/><line x1="23" y1="8" x2="18" y2="13"/></svg>
        </div>
        <div class="stat-info">
          <div class="stat-value"><?php echo $admin_count; ?></div>
          <div class="stat-label">Admins</div>
        </div>
      </div>
    </div>

    <!-- Users table -->
    <div class="table-card">

      <div class="table-card-header">
        <div class="table-card-title">
          <h2>All Users</h2>
          <span class="count-badge"><?php echo $total_count; ?> records</span>
        </div>
        <div class="search-wrap">
          <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
          <input type="text" id="searchInput" placeholder="Search users…" oninput="filterTable()" />
        </div>
      </div>

      <div class="table-scroll">
        <table id="userTable">
          <thead>
            <tr>
              <th>Matric No.</th>
              <th>Name</th>
              <th>Role</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>

          <?php
          // Reset result pointer
          mysqli_data_seek($result, 0);
          $row_count = 0;
          while($row = mysqli_fetch_assoc($result)):
            $row_count++;
            $initials = strtoupper(substr($row['name'], 0, 2));
            $role_lc  = strtolower($row['role']);
            $role_class = in_array($role_lc, ['student','lecturer','admin']) ? $role_lc : 'other';
          ?>
            <tr>
              <td><span class="matric-cell"><?php echo htmlspecialchars($row['matric']); ?></span></td>
              <td>
                <div class="name-cell">
                  <div class="row-avatar"><?php echo htmlspecialchars($initials); ?></div>
                  <span class="name-text"><?php echo htmlspecialchars($row['name']); ?></span>
                </div>
              </td>
              <td>
                <span class="role-badge <?php echo $role_class; ?>">
                  <?php echo htmlspecialchars($row['role']); ?>
                </span>
              </td>
              <td>
                <div class="action-cell">
                  <a href="update.php?matric=<?php echo urlencode($row['matric']); ?>" class="btn-update">
                    <svg viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    Update
                  </a>
                  <a href="delete.php?matric=<?php echo urlencode($row['matric']); ?>" class="btn-delete" onclick="return confirm('Delete <?php echo htmlspecialchars(addslashes($row['name'])); ?>? This cannot be undone.')">
                    <svg viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                    Delete
                  </a>
                </div>
              </td>
            </tr>
          <?php endwhile; ?>

          <?php if($row_count === 0): ?>
            <tr>
              <td colspan="4">
                <div class="empty-state">
                  <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                  <p>No users found in the system.</p>
                </div>
              </td>
            </tr>
          <?php endif; ?>

          </tbody>
        </table>
      </div>

      <div class="table-footer">
        Showing <strong style="color:var(--text-soft)"><?php echo $row_count; ?></strong> user<?php echo $row_count !== 1 ? 's' : ''; ?>
      </div>

    </div><!-- /.table-card -->

  </main>
</div><!-- /.layout -->

<script>
  function filterTable() {
    const query = document.getElementById('searchInput').value.toLowerCase();
    const rows  = document.querySelectorAll('#userTable tbody tr');
    let visible = 0;

    rows.forEach(row => {
      const text = row.textContent.toLowerCase();
      const show = text.includes(query);
      row.style.display = show ? '' : 'none';
      if (show) visible++;
    });
  }
</script>

</body>
</html>