@extends('layouts.master')

@section('title', 'Categories')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>📁 Category Management</h2>
        <button class="btn btn-primary" data-bs-toggle="collapse" data-bs-target="#addCategoryForm">
            ➕ Add New Category
        </button>
    </div>
    @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
    <!-- 🔽 Collapsible Add Category Form -->
    <div id="addCategoryForm" class="collapse mb-4">
        <div class="card card-body">
            <form action="{{ route('categories.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label">Category Name</label>
                    <input type="text" name="name" id="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="created_at" class="form-label">Created At</label>
                    <input type="date" name="created_at" id="created_at" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-success">💾 Save Category</button>
            </form>
        </div>
    </div>
    <!-- 📋 Category Table -->
    <!-- Add Category Form (Already Provided) -->

    <!-- Data Table for Categories -->
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">📋 Category List</h5>

            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Category Name</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $index => $category)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $category->name }}</td>
                        <td>{{ $category->created_at }}</td>
                        <td>
                            <!-- Edit Button -->
                            <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-sm btn-primary">
                                ✏️ Edit
                            </a>
                            <!-- Delete Form -->
                            <form action="{{ route('categories.destroy', $category->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">🗑️ Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach

                    @if ($categories->isEmpty())
                    <tr>
                        <td colspan="4" class="text-center">No categories found.</td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>



</div>
@endsection