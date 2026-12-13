<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($judul) ? htmlspecialchars($judul) . ' | SIALUMNI' : 'SIALUMNI - Sistem Informasi Alumni'; ?></title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

  <style>
    :root {
      --bg-mist: #f4f6f7;
      --stone-tint: #eaeff1;
      --surface: #ffffff;
      --slate-teal: #1f4e5f;
      --slate-teal-dark: #163946;
      --row-hover: #f2f7f9;
      --ochre: #b45309;
      --ochre-dark: #92400e;
      --ink: #1c252c;
      --muted: #5c6b73;
      --border: #d8e0e4;
    }

    body {
      background-color: var(--bg-mist);
      color: var(--ink);
      font-family: 'Plus Jakarta Sans', 'Segoe UI', Tahoma, sans-serif;
      font-size: 0.93rem;
      margin: 0;
    }

    .main-header {
      background-color: var(--stone-tint);
      border-bottom: 1px solid var(--border);
      padding: 15px 0;
      margin-bottom: 26px;
    }

    .brand-mark {
      font-family: 'Playfair Display', Georgia, serif;
      font-weight: 700;
      font-size: 1.5rem;
      color: var(--slate-teal);
      text-decoration: none;
      letter-spacing: 0.4px;
      line-height: 1.1;
    }

    .brand-mark:hover {
      color: var(--slate-teal-dark);
    }

    .brand-sub {
      font-size: 0.78rem;
      color: var(--muted);
      margin-top: 2px;
    }

    .btn-teal-slate {
      background-color: var(--slate-teal);
      border-color: var(--slate-teal);
      color: #ffffff;
      font-size: 0.83rem;
      font-weight: 600;
      padding: 8px 15px;
      border-radius: 6px;
    }

    .btn-teal-slate:hover {
      background-color: var(--slate-teal-dark);
      border-color: var(--slate-teal-dark);
      color: #ffffff;
    }

    .page-title {
      font-family: 'Playfair Display', Georgia, serif;
      font-weight: 700;
      font-size: 2rem;
      color: var(--ink);
      margin-bottom: 3px;
    }

    .filter-row {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: center;
      gap: 10px;
      margin-bottom: 15px;
    }

    .search-box {
      width: 315px;
      max-width: 100%;
      background-color: var(--surface);
      border: 1px solid #cbd5db;
      border-radius: 6px;
      padding: 8px 13px;
      font-size: 0.9rem;
    }

    .search-box:focus {
      outline: none;
      border-color: var(--slate-teal);
      box-shadow: 0 0 0 2px rgba(31, 78, 95, 0.14);
    }

    .stat-chip {
      background-color: var(--stone-tint);
      border: 1px solid var(--border);
      color: var(--ink);
      font-size: 0.84rem;
      font-weight: 600;
      padding: 8px 14px;
      border-radius: 6px;
    }

    .data-panel {
      background-color: var(--surface);
      border: 1px solid var(--border);
      border-radius: 10px;
      padding: 16px;
      box-shadow: 0 2px 8px rgba(28, 37, 44, 0.04);
    }

    .table thead th {
      background-color: var(--stone-tint) !important;
      color: #36454f !important;
      font-size: 0.74rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      padding: 11px 12px;
      border-top: 1px solid var(--border) !important;
      border-bottom: 2px solid #c5d0d6 !important;
      white-space: nowrap;
    }

    .table tbody td {
      padding: 11px 12px;
      border-color: #e4eaed !important;
      vertical-align: middle;
    }

    .table tbody tr:hover td {
      background-color: var(--row-hover) !important;
    }

    .badge-tahun {
      background-color: #e6f4ea;
      color: #166534;
      border: 1px solid #bfe3c8;
      font-weight: 600;
      font-size: 0.78rem;
      padding: 3px 9px;
      border-radius: 5px;
    }

    .wa-tag {
      background-color: #16a34a;
      color: #ffffff;
      font-size: 0.72rem;
      font-weight: 600;
      padding: 2px 7px;
      border-radius: 4px;
      text-decoration: none;
    }

    .wa-tag:hover {
      background-color: #15803d;
      color: #ffffff;
    }

    .btn-edit-ochre {
      background-color: var(--ochre);
      border-color: var(--ochre);
      color: #ffffff;
      font-size: 0.78rem;
      font-weight: 500;
    }

    .btn-edit-ochre:hover {
      background-color: var(--ochre-dark);
      border-color: var(--ochre-dark);
      color: #ffffff;
    }

    .site-footer {
      color: var(--muted);
      font-size: 0.8rem;
      border-top: 1px solid var(--border);
      padding: 18px 0 26px;
      margin-top: 34px;
    }
  </style>
</head>
<body>

<header class="main-header">
  <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
      <a href="http://localhost/alumni/index.php/alumni" class="brand-mark d-block">SIALUMNI</a>
      <div class="brand-sub">Sistem Informasi Alumni &bull; Universitas Trunojoyo Madura</div>
    </div>

    <a href="http://localhost/alumni/index.php/alumni/tambah" class="btn btn-teal-slate">
      + Tambah Data Alumni
    </a>
  </div>
</header>

<div class="container">