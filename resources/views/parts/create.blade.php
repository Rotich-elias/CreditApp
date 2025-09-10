@extends('layouts.app')

@section('title', 'Add New Part')

@section('content')
    <header class="header">
        <h1>Add New Part</h1>
        <a href="{{ route('parts.index') }}" class="btn-secondary">Back to Parts List</a>
    </header>

    <div class="form-container">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('parts.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="name">Part Name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required>
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description">{{ old('description') }}</textarea>
            </div>
            <div class="form-group">
                <label for="price">Price</label>
                <input type="number" id="price" name="price" step="0.01" min="0" value="{{ old('price') }}" required>
            </div>
            <div class="form-group">
                <label for="stock">Stock Quantity</label>
                <input type="number" id="stock" name="stock" min="0" value="{{ old('stock') }}" required>
            </div>
            <button type="submit" class="btn-primary">Save Part</button>
        </form>
    </div>
@endsection

@push('styles')
<style>
    .form-container { background: var(--white-color); padding: 2rem; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
    .form-group { margin-bottom: 1.5rem; }
    .form-group label { display: block; margin-bottom: 0.5rem; font-weight: bold; }
    .form-group input, .form-group textarea {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #ccc;
        border-radius: 4px;
        box-sizing: border-box;
    }
    .form-group textarea { min-height: 120px; }
    .btn-primary { background-color: var(--primary-color); color: var(--white-color); padding: 0.75rem 1.5rem; text-decoration: none; border-radius: 5px; font-weight: bold; transition: background-color 0.3s; border: none; cursor: pointer; }
    .btn-primary:hover { background-color: #e65c00; }
    .btn-secondary { background-color: #6c757d; color: var(--white-color); padding: 0.6rem 1.2rem; text-decoration: none; border-radius: 5px; font-weight: bold; transition: background-color 0.3s; }
    .btn-secondary:hover { background-color: #5a6268; }
    .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
    .alert { padding: 1rem; margin-bottom: 1rem; border-radius: 5px; }
    .alert-danger { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    .alert-danger ul { margin: 0; padding-left: 1.5rem; }
</style>
@endpush