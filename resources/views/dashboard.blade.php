<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard STOCKIFY</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #0b1220;
            color: #e5e7eb;
            font-family: system-ui, sans-serif;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #0f172a;
            border-right: 1px solid #1f2937;
            padding: 20px;
        }

        .brand {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 25px;
            color: #38bdf8;
            letter-spacing: 1px;
        }

        .sidebar a {
            display: block;
            padding: 12px;
            margin-bottom: 8px;
            color: #cbd5e1;
            text-decoration: none;
            border-radius: 10px;
            transition: 0.2s;
        }

        .sidebar a:hover {
            background: #1e293b;
            color: #fff;
            transform: translateX(4px);
        }

        .sidebar a.active {
            background: #2563eb;
            color: white;
        }

        /* MAIN */
        .main {
            margin-left: 250px;
        }

        /* TOPBAR */
        .topbar {
            height: 65px;
            background: #0f172a;
            border-bottom: 1px solid #1f2937;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 25px;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .user-badge {
            background: #1e293b;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 13px;
        }

        /* CONTENT */
        .content {
            padding: 25px;
        }

        /* CARD */
        .card-dark {
            background: #0f172a;
            border: 1px solid #1f2937;
            border-radius: 14px;
            padding: 18px;
            transition: 0.2s;
        }

        .card-dark:hover {
            transform: translateY(-3px);
            border-color: #334155;
        }

        .card-title {
            font-size: 13px;
            color: #94a3b8;
        }

        .card-value {
            font-size: 28px;
            font-weight: bold;
            margin-top: 5px;
        }

        /* BUTTON */
        .btn-logout {
            font-size: 13px;
            padding: 6px 12px;
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="brand">STOCKIFY</div>

    <a class="active" href="{{ route('dashboard') }}">Dashboard</a>
    <a href="/products">Products</a>
    <a href="/suppliers">Suppliers</a>
    <a href="/categories">Categories</a>
    <a href="/units">Units</a>
    <a href="/transactions">Transactions</a>
</div>

<!-- MAIN -->
<div class="main">

    <!-- TOPBAR -->
    <div class="topbar">
        <div>
            <strong>Dashboard</strong>
        </div>

        <div class="d-flex align-items-center gap-2">
            <span class="user-badge">
                {{ auth()->user()->name }}
            </span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-sm btn-danger btn-logout">
                    Logout
                </button>
            </form>
        </div>
    </div>

    <!-- CONTENT -->
    <div class="content">

        <div class="row g-3">

            <div class="col-md-3">
                <div class="card-dark">
                    <div class="card-title">Products</div>
                <div class="card-value">{{ $productsCount }}</div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-dark">
                <div class="card-title">Suppliers</div>
                <div class="card-value">{{ $suppliersCount }}</div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-dark">
                <div class="card-title">Categories</div>
                <div class="card-value">{{ $categoriesCount }}</div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-dark">
                <div class="card-title">Transactions</div>
                <div class="card-value">{{ $transactionsCount }}</div>
        </div>

    </div>

</div>

</body>
</html>