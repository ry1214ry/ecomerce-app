@extends('layouts.master')
@section('title', 'Products')
@section('content')
<div class="container">
    <h2>👤 Users Management</h2>
    <!-- <a href="" class="btn btn-primary mb-3">➕ Add New User</a> -->
    <table class="table table-bordered table-hover">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach($users as $index => $user)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->role ?? 'user' }}</td>
                <td>{{ $user->status ?? 'active' }}</td>
                <td>{{ $user->created_at->format('d/m/Y') }}</td>
                <td>
                    <!-- Edit button -->
                    <a href="{{ route('dashboard.users.edit', $user->id) }}" class="btn btn-sm btn-warning">✏️</a>

                    <!-- Delete button -->
                    <form action="{{ route('dashboard.users.destroy', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this user?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">🗑️</button>
                    </form>
                </td>

            </tr>
            @endforeach
        </tbody>

    </table>

</div>
@endsection