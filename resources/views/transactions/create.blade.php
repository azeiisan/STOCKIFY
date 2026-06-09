<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Transaksi - STOCKIFY</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #0b1220;
            color: #e5e7eb;
            font-family: system-ui, sans-serif;
        }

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

        .main {
            margin-left: 250px;
        }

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

        .btn-logout {
            font-size: 13px;
            padding: 6px 12px;
        }

        .content {
            padding: 25px;
        }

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

        .form-control {
            background: #111827;
            border: 1px solid #1f2937;
            color: #e5e7eb;
        }

        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 0.15rem rgba(37, 99, 235, .25);
        }

        .form-label {
            color: #cbd5e1;
        }

        .btn-primary {
            background: #2563eb;
            border-color: #2563eb;
        }

        .product-card {
            background: #111827;
            border: 1px solid #1f2937;
            border-radius: 14px;
            padding: 16px;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="brand">STOCKIFY</div>

    <a href="{{ route('dashboard') }}">Dashboard</a>
    <a href="{{ route('products.index') }}">Products</a>
    <a href="{{ route('suppliers.index') }}">Suppliers</a>
    <a href="{{ route('categories.index') }}">Categories</a>
    <a href="{{ route('units.index') }}">Units</a>
    <a class="active" href="{{ route('transactions.index') }}">Transactions</a>
</div>

<div class="main">
    <div class="topbar">
        <div>
            <strong>Buat Transaksi</strong>
        </div>

        <div class="d-flex align-items-center gap-2">
            <span class="user-badge">
                {{ auth()->user()->name }}
            </span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-sm btn-danger btn-logout">Logout</button>
            </form>
        </div>
    </div>

    <div class="content">
        <div class="card-dark">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="mb-1">Buat Transaksi</h4>
                    <p class="text-muted mb-0">Pilih produk dan jumlah untuk transaksi baru.</p>
                </div>
                <a href="{{ route('transactions.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
            </div>

            <form method="POST" action="{{ route('transactions.store') }}">
                @csrf

                <div class="row g-3">
                    @foreach($products as $p)
                        <div class="col-md-6">
                            <div class="product-card mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div>
                                        <h6 class="mb-1">{{ $p->name }}</h6>
                                        <p class="text-muted mb-0">Rp {{ number_format($p->price) }}</p>
                                    </div>
                                    <div class="text-end">
                                        <label for="product-{{ $p->id }}" class="form-label">Qty</label>
                                        <input id="product-{{ $p->id }}" type="number" name="products[{{ $p->id }}]" value="0" min="0" class="form-control form-control-lg rounded-4" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <button type="submit" class="btn btn-primary btn-lg rounded-4">Simpan</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>