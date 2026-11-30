<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aplikasi Modular PHP</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f1f5f9;
            color: #1e293b;
            margin: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        header {
            background-color: #0f172a;
            color: #ffffff;
            padding: 16px 32px;
            border-bottom: 3px solid #2563eb;
        }
        header h1 {
            margin: 0;
            font-size: 20px;
            font-weight: 600;
        }
        .layout {
            display: flex;
            gap: 24px;
            max-width: 1100px;
            width: 100%;
            margin: 28px auto;
            padding: 0 20px;
            flex: 1;
            align-items: flex-start;
        }
        nav {
            width: 220px;
            background: #ffffff;
            padding: 14px;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        nav .menu-title {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #94a3b8;
            font-weight: 700;
            padding: 4px 12px 6px;
        }
        nav a {
            text-decoration: none;
            color: #334155;
            padding: 10px 12px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
        }
        nav a:hover {
            background-color: #eff6ff;
            color: #2563eb;
        }
        main {
            flex: 1;
            background: #ffffff;
            padding: 24px 28px;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
        }
        main h2 {
            margin-top: 0;
            margin-bottom: 18px;
            font-size: 20px;
            color: #0f172a;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 12px;
        }
        main > table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 16px;
            font-size: 14px;
        }
        main > table th {
            background-color: #f8fafc;
            color: #475569;
            font-weight: 600;
            padding: 12px;
            text-align: left;
            border-bottom: 2px solid #e2e8f0;
        }
        main > table td {
            padding: 12px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: top;
        }
        main > table tbody tr:hover {
            background-color: #f8fafc;
        }
        form table {
            width: 100%;
            border-collapse: collapse;
        }
        form table td {
            padding: 8px 4px;
            border: none;
            vertical-align: top;
        }
        form table td:first-child {
            width: 150px;
            font-weight: 500;
            font-size: 14px;
            color: #334155;
            padding-top: 14px;
        }
        input[type="text"],
        input[type="password"],
        input[type="date"],
        textarea,
        select {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 14px;
            font-family: inherit;
            color: #1e293b;
        }
        input:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }
        button[type="submit"] {
            background-color: #2563eb;
            color: #ffffff;
            border: none;
            padding: 10px 18px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 6px;
        }
        button[type="submit"]:hover {
            background-color: #1d4ed8;
        }
        .btn {
            display: inline-block;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            padding: 7px 14px;
            border-radius: 6px;
        }
        .btn-primary {
            background-color: #2563eb;
            color: #ffffff;
        }
        .btn-primary:hover {
            background-color: #1d4ed8;
        }
        .btn-sm {
            padding: 4px 10px;
            font-size: 12px;
        }
        .btn-warning {
            background-color: #fef3c7;
            color: #b45309;
        }
        .btn-warning:hover {
            background-color: #fde68a;
        }
        .btn-danger {
            background-color: #fee2e2;
            color: #b91c1c;
        }
        .btn-danger:hover {
            background-color: #fecaca;
        }
        footer {
            text-align: center;
            padding: 16px;
            color: #64748b;
            font-size: 13px;
            background-color: #ffffff;
            border-top: 1px solid #e2e8f0;
            margin-top: auto;
        }
        footer p {
            margin: 0;
        }
    </style>
</head>
<body>
<header>
    <h1>Aplikasi Modular PHP</h1>
</header>
<div class="layout">
    <?php include __DIR__ . "/sidebar.php"; ?>
    <main>