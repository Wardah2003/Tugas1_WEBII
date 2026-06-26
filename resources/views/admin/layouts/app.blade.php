<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - POLGAN</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; }
        .navbar {
            background: #2563eb;
            padding: 0 1.5rem;
            display: flex;
            align-items: center;
            gap: 2rem;
            height: 50px;
        }
        .navbar-brand {
            color: white;
            font-weight: bold;
            font-size: 16px;
            text-decoration: none;
        }
        .navbar a {
            color: rgba(255,255,255,0.85);
            font-size: 14px;
            text-decoration: none;
        }
        .navbar a:hover,
        .navbar a.active {
            color: white;
            font-weight: bold;
        }
        .content {
            padding: 2rem;
            max-width: 1100px;
            margin: 0 auto;
        }
        .alert {
            padding: 10px 16px;
            border-radius: 6px;
            margin-bottom: 1rem;
            font-size: 14px;
        }
        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #6ee7b7;
        }
    </style>
</head>
<body>

<nav class="navbar">
    <a href="{{ route('admin.dashboard') }}" class="navbar-brand">POLGAN Admin</a>
    <a href="{{ route('admin.dashboard') }}"
       class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
    <a href="{{ route('admin.users.index') }}"
       class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">Users</a>
    <a href="{{ route('admin.products.index') }}"
       class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">Products</a>
    <a href="{{ route('admin.customers.index') }}"
       class="{{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">Customers</a>
    <a href="{{ route('admin.categories.index') }}"
       class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">Categories</a>
</nav>

<div class="content">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @yield('content')
</div>

</body>
</html>