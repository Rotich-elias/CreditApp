@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <header class="header">
        <h1>Dashboard</h1>
        <div class="user-info">
            <span>Welcome, {{ auth()->user()->name }}!</span>
            <form class="logout-form" method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">
                    <i class="fas fa-sign-out-alt"></i> Log Out
                </button>
            </form>
        </div>
    </header>

    <section class="stats-grid">
        <div class="stat-card">
            <div class="icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="info">
                <h3>{{ $totalCustomers }}</h3>
                <p>Total Customers</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="icon">
                <i class="fas fa-dollar-sign"></i>
            </div>
            <div class="info">
                <h3>${{ $outstandingCredit }}</h3>
                <p>Outstanding Credit</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="icon">
                <i class="fas fa-tools"></i>
            </div>
            <div class="info">
                <h3>{{ $partsInStock }}</h3>
                <p>Parts in Stock</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="icon">
                <i class="fas fa-receipt"></i>
            </div>
            <div class="info">
                <h3>{{ $transactionsToday }}</h3>
                <p>Transactions Today</p>
            </div>
        </div>
    </section>

    <!-- You can add more sections here, like recent activity, charts, etc. -->
@endsection
