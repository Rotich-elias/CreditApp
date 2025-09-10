@extends('layouts.app')

@section('title', 'Parts')

@section('content')
    <header class="header">
        <h1>Manage Parts</h1>
        <a href="{{ route('parts.create') }}" class="btn-primary">Add New Part</a>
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
                    <th>ID</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($parts as $part)
                    <tr>
                        <td>{{ $part->id }}</td>
                        <td>{{ $part->name }}</td>
                        <td>${{ number_format($part->price, 2) }}</td>
                        <td>{{ $part->stock }}</td>
                        <td>
                            {{-- Action buttons (Edit, Delete) will go here --}}
                            <a href="#" class="btn-action">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center;">No parts found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination-links">
            {{ $parts->links() }}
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