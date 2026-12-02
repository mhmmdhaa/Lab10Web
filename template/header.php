<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aplikasi Modular PHP OOP</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f6f9; }
        header { background: #1e293b; color: #fff; padding: 15px 25px; }
        header h1 { margin: 0; font-size: 20px; }
        .layout { display: flex; min-height: calc(100vh - 110px); }
        nav { width: 210px; background: #334155; padding: 20px; }
        nav a { display: block; color: #e2e8f0; text-decoration: none; padding: 10px 12px; border-radius: 4px; margin-bottom: 6px; }
        nav a:hover { background: #475569; }
        main { flex: 1; padding: 25px; background: #fff; margin: 20px; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        table.data { width: 100%; border-collapse: collapse; margin-top: 15px; }
        table.data th, table.data td { border: 1px solid #cbd5e1; padding: 10px; text-align: left; }
        table.data th { background: #f1f5f9; }
        .btn { display: inline-block; padding: 6px 12px; background: #2563eb; color: #fff; text-decoration: none; border-radius: 4px; font-size: 14px; }
        .btn-warn { background: #d97706; }
        .btn-danger { background: #dc2626; }
        footer { background: #1e293b; color: #cbd5e1; text-align: center; padding: 12px; font-size: 13px; }
    </style>
</head>
<body>
<header><h1>Aplikasi Modular PHP OOP — Praktikum 10</h1></header>
<div class="layout">
    <?php include __DIR__ . "/sidebar.php"; ?>
    <main>
