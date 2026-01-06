@extends('layouts.master')

@section('title', 'Edit Category')

@section('content')
<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header bg-sucess text-dark fw-bold">
            ✏️ Edit Category
        </div>
        <div class="card-body">
            <form action="{{ route('categories.update', $category->id) }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">Category Name</label>
                    <input type="text" name="name" value="{{ old('name', $category->name) }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="created_at" class="form-label">Created At</label>
                    <input type="date" name="created_at" value="{{ old('created_at', \Carbon\Carbon::parse($category->created_at)->format('Y-m-d')) }}" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-success">💾 Update</button>
                <a href="{{ route('dashboard.categories') }}" class="btn btn-secondary">↩️ Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection
