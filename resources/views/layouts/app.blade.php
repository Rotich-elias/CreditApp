<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - MotoParts</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --primary-color: #ff6600;
            --dark-color: #1a1a1a;
            --light-color: #f4f6f9;
            --white-color: #fff;
            --grey-color: #6c757d;
            --text-color: #333;
            --sidebar-width: 250px;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';
            margin: 0;
            background-color: var(--light-color);
            color: var(--text-color);
            display: flex;
        }
        .sidebar {
            width: var(--sidebar-width);
            background: var(--dark-color);
            color: var(--white-color);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            box-sizing: border-box;
        }
        .sidebar .logo {
            font-size: 1.8rem;
            font-weight: bold;
            color: var(--primary-color);
            text-align: center;
            margin-bottom: 2rem;
        }
        .sidebar .nav-menu {
            list-style: none;
            padding: 0;
            margin: 0;
            flex-grow: 1;
        }
        .sidebar .nav-menu li a {
            display: flex;
            align-items: center;
            color: var(--white-color);
            text-decoration: none;
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 0.5rem;
            transition: background-color 0.3s, color 0.3s;
        }
        .sidebar .nav-menu li a:hover, .sidebar .nav-menu li a.active {
            background-color: var(--primary-color);
            color: var(--white-color);
        }
        .sidebar .nav-menu li a i {
            margin-right: 1rem;
            width: 20px;
            text-align: center;
        }
        .main-content {
            margin-left: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));
            padding: 2rem;
            box-sizing: border-box;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
        .header h1 {
            margin: 0;
            font-size: 2rem;
        }
        .user-info {
            display: flex;
            align-items: center;
        }
        .user-info span {
            margin-right: 1rem;
        }
        .logout-form button {
            background: #dc3545;
            color: var(--white-color);
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.2s;
            display: flex;
            align-items: center;
        }
        .logout-form button:hover {
            background-color: #c82333;
        }
        .logout-form button i {
            margin-right: 0.5rem;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }
        .stat-card {
            background: var(--white-color);
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
        }
        .stat-card .icon {
            font-size: 2.5rem;
            color: var(--primary-color);
            margin-right: 1.5rem;
        }
        .stat-card .info h3 {
            margin: 0;
            font-size: 2rem;
            color: var(--dark-color);
        }
        .stat-card .info p {
            margin: 0;
            color: var(--grey-color);
        }
        .table-container {
            background: var(--white-color);
            border-radius: 8px;
            padding: 1.5rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        .content-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }
        .content-table thead tr {
            background-color: var(--primary-color);
            color: var(--white-color);
            text-align: left;
            font-weight: bold;
        }
        .content-table th, .content-table td {
            padding: 12px 15px;
        }
        .content-table tbody tr {
            border-bottom: 1px solid #dddddd;
        }
        .content-table tbody tr:nth-of-type(even) {
            background-color: #f3f3f3;
        }
        .content-table tbody tr:last-of-type {
            border-bottom: 2px solid var(--primary-color);
        }
        .content-table tbody tr:hover {
            background-color: #f1f1f1;
            color: var(--primary-color);
        }
        .pagination-links {
            margin-top: 1.5rem;
            display: flex;
            justify-content: flex-end;
        }
        @media (max-width: 992px) {
            .sidebar { width: 80px; }
            .sidebar .logo, .sidebar .nav-menu li a span { display: none; }
            .sidebar .nav-menu li a { justify-content: center; }
            .sidebar .nav-menu li a i { margin-right: 0; }
            .main-content { margin-left: 80px; width: calc(100% - 80px); }
        }
        @media (max-width: 768px) {
            body { flex-direction: column; }
            .sidebar { width: 100%; height: auto; position: static; }
            .main-content { margin-left: 0; width: 100%; }
            .header { flex-direction: column; align-items: flex-start; }
            .user-info { margin-top: 1rem; }
        }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div class="logo">MotoParts</div>
        <ul class="nav-menu">
            <li><a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="fas fa-tachometer-alt"></i> <span>Dashboard</span></a></li>
            <li><a href="{{ route('customers.index') }}" class="{{ request()->routeIs('customers.index') ? 'active' : '' }}"><i class="fas fa-users"></i> <span>Customers</span></a></li>
            <li><a href="{{ route('parts.index') }}" class="{{ request()->routeIs('parts.*') ? 'active' : '' }}"><i class="fas fa-cogs"></i> <span>Parts</span></a></li>
            <li><a href="{{ route('sales.index') }}" class="{{ request()->routeIs('sales.*') ? 'active' : '' }}"><i class="fas fa-money-bill-wave"></i> <span>Cash Sales</span></a></li>
            <li><a href="{{ route('credit.index') }}" class="{{ request()->routeIs('credit.*') ? 'active' : '' }}"><i class="fas fa-credit-card"></i> <span>Credit Accounts</span></a></li>
            <li><a href="{{ route('reports.index') }}" class="{{ request()->routeIs('reports.*') ? 'active' : '' }}"><i class="fas fa-chart-bar"></i> <span>Reports</span></a></li>
        </ul>
    </aside>

    <main class="main-content">
        @yield('content')
    </main>
    @stack('styles')
    @stack('scripts')
</body>
</html>