@extends('layouts.master')

@section('title', 'Orders')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>🧾 Orders Management</h2>
        <input type="text" class="form-control w-25" placeholder="🔍 Search orders...">
    </div>

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-hover table-bordered mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Email</th>
                        <th>Total ($)</th>
                        <!-- <th>Payment</th>
                        <th>Status</th> -->
                        <th>Order Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $key => $order)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>ORD-{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ $order->user->name ?? 'Guest' }}</td>
                        <td>{{ $order->user->email ?? 'guest@example.com' }}</td>
                        <td>${{ number_format($order->total, 2) }}</td>
                        <!-- <td>{{ ucfirst($order->payment_method) }}</td>
                        <td>
                            <span class="badge 
                @if($order->status === 'pending') bg-warning text-dark 
                @elseif($order->status === 'shipped') bg-success 
                @elseif($order->status === 'cancelled') bg-danger 
                @else bg-secondary 
                @endif">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td> -->
                        <td>{{ $order->created_at->format('Y-m-d') }}</td>
                        <td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-info">👁️ View</a>
                                <form action="{{ route('orders.destroy', $order->id) }}" method="POST" onsubmit="return confirm('Delete this order?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">🗑️</button>
                                </form>
                            </div>
                        </td>

                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted">No orders found.</td>
                    </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>
</div>
@endsection