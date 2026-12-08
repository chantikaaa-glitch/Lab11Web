<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab11Web - Modular PHP OOP & Autentikasi</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: #f4f6f9; color: #333; }
        header { background: #1e3a8a; color: #fff; padding: 15px 25px; }
        header h1 { margin: 0; font-size: 20px; }
        .container { display: flex; min-height: calc(100vh - 110px); }
        aside { width: 220px; background: #ffffff; border-right: 1px solid #ddd; padding: 20px; }
        aside nav a { display: block; padding: 10px 12px; color: #1e3a8a; text-decoration: none; border-radius: 4px; margin-bottom: 5px; font-weight: bold; }
        aside nav a:hover { background: #e0e7ff; }
        main { flex: 1; padding: 25px; background: #fff; margin: 20px; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        table, th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #f1f5f9; }
        .form-group { margin-bottom: 12px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input { width: 100%; max-width: 350px; padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
        button, .btn { background: #1e3a8a; color: #fff; border: none; padding: 8px 14px; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block; font-size: 14px; }
        button:hover, .btn:hover { background: #1d4ed8; }
        .btn-danger { background: #dc2626; }
        .btn-danger:hover { background: #b91c1c; }
        .alert { padding: 10px; background: #fef3c7; border-left: 4px solid #f59e0b; margin-bottom: 15px; }
        footer { text-align: center; padding: 15px; background: #e2e8f0; font-size: 13px; color: #475569; }
    </style>
</head>
<body>
<header>
    <h1>Sistem Modular PHP OOP - Autentikasi & Manajemen Sesi</h1>
</header>
<div class="container">
    <aside>
        <?php include __DIR__ . "/sidebar.php"; ?>
    </aside>
    <main>
