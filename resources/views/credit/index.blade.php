@extends('layouts.app')

@section('title', 'Credit Management')

@section('content')
    <header class="header">
        <h1>Credit Management</h1>
        {{-- A button to add a new credit transaction could go here --}}
    </header>

    <div class="table-container">
        <table class="content-table">
            <thead>
                <tr>
                    <th>Customer ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Credit Balance</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($customers as $customer)
                    <tr>
                        <td>{{ $customer->id }}</td>
                        <td>{{ $customer->name }}</td>
                        <td>{{ $customer->email }}</td>
                        <td>${{ number_format(0, 2) }}</td> {{-- Placeholder Value --}}
                        <td>
                            <a href="#" class="btn-action">View Details</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center;">No customers found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination-links">
            {{ $customers->links() }}
        </div>
    </div>
@endsection

@push('styles')
<style>
    .btn-action { color: var(--primary-color); text-decoration: none; font-weight: bold; }
    .header { display: flex; justify-content: space-between; align-items: center; }
</style>
@endpush