@extends('layouts.app')

@section('title', 'Cash Sales')

@section('content')
    <header class="header">
        <h1>Cash Sales</h1>
        <a href="{{ route('sales.create') }}" class="btn-primary">Record New Sale</a>
    </header>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-container">
        <table class="content-table">
            <thead>
                <tr>
                    <th>Sale ID</th>
                    <th>Customer</th>
                    <th>Total Amount</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($sales as $sale)
                    <tr>
                        <td>#{{ $sale->id }}</td>
                        <td>{{ $sale->user->name }}</td>
                        <td>${{ number_format($sale->total_amount, 2) }}</td>
                        <td>{{ $sale->created_at->format('d M Y, H:i') }}</td>
                        <td>
                            <a href="#" class="btn-action">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center;">No cash sales found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination-links">
            {{ $sales->links() }}
        </div>
    </div>
@endsection

@push('styles')
<style>
    .alert { padding: 1rem; margin-bottom: 1rem; border-radius: 5px; }
    .alert-success { background-color: #d1e7dd; color: #0f5132; border: 1px solid #a3cfbb; }
    .btn-primary { background-color: var(--primary-color); color: var(--white-color); padding: 0.6rem 1.2rem; text-decoration: none; border-radius: 5px; font-weight: bold; transition: background-color 0.3s; }
    .btn-primary:hover { background-color: #e65c00; }
    .btn-action { color: var(--primary-color); text-decoration: none; font-weight: bold; }
    .header { display: flex; justify-content: space-between; align-items: center; }
</style>
@endpush