<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suppliers - STOCKIFY</title>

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

        .table-dark th,
        .table-dark td {
            border-color: #1f2937;
        }

        .table thead th {
            color: #9ca3af;
        }

        .table-hover tbody tr:hover {
            background-color: #111827;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="brand">STOCKIFY</div>

    <a href="{{ route('dashboard') }}">Dashboard</a>
    <a href="{{ route('products.index') }}">Products</a>
    <a class="active" href="{{ route('suppliers.index') }}">Suppliers</a>
    <a href="{{ route('categories.index') }}">Categories</a>
    <a href="{{ route('units.index') }}">Units</a>
    <a href="{{ route('transactions.index') }}">Transactions</a>
</div>

<div class="main">
    <div class="topbar">
        <div>
            <strong>Suppliers</strong>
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
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="text-white mb-0">List Suppliers</h4>
                <p class="text-muted mb-0">Kelola supplier dan informasi kontak.</p>
            </div>
            <a href="{{ route('suppliers.create') }}" class="btn btn-primary btn-sm">+ Tambah Supplier</a>
        </div>

        <div class="card-dark">
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Telepon</th>
                            <th>Alamat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($suppliers as $supplier)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $supplier->name }}</td>
                                <td>{{ $supplier->phone }}</td>
                                <td>{{ $supplier->address }}</td>
                                <td class="d-flex gap-2">
                                    <a href="{{ route('suppliers.edit', $supplier->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="{{ route('suppliers.destroy', $supplier->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">Belum ada data supplier</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>