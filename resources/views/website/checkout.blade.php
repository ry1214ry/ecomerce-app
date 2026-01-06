@extends('layouts.main')
@section('title', 'Checkout')
@section('content')
<div class="container py-5">
  <h2 class="mb-4">Checkout</h2>
  <div class="table-responsive">
    <table class="table">
      <thead>
        <tr>
          <th>Product</th>
          <th>Image</th>
          <th>Quantity</th>
          <th>Price</th>
          <th>Subtotal</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($cart as $item)
        <tr>
          <td>{{ $item['name'] }}</td>
          <td><img src="{{ $item['image'] }}" style="width: 60px; height: 60px;"></td>
          <td>{{ $item['qty'] }}</td>
          <td>${{ number_format($item['price'], 2) }}</td>
          <td>${{ number_format($item['qty'] * $item['price'], 2) }}</td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  <div class="text-end mt-3">
    <h4>Total: ${{ number_format($total, 2) }}</h4>
    <form action="{{ route('checkout.payment') }}" method="POST">
      @csrf
      <input type="hidden" name="total" value="{{ $total }}">
      <button type="submit" class="btn btn-success">Proceed to Payment</button>
    </form>
  </div>
</div>
@endsection