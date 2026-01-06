@extends('layouts.main')
@section('title', 'Payment')
@section('content')
<div class="container py-5">
    <h2 class="mb-4">Payment Information</h2>
    <div class="card p-4 shadow-sm" style="max-width: 500px; margin: auto;">
        <form action="{{ route('checkout.process') }}" method="POST">
            @csrf
            <input type="hidden" name="total" value="{{ $total }}">
            <div class="mb-3">
                <label for="card_number" class="form-label">Card Number</label>
                <input type="text" id="card_number" class="form-control" name="card_number" required>
            </div>
            <div class="mb-3">
                <label for="card_name" class="form-label">Cardholder Name</label>
                <input type="text" id="card_name" class="form-control" name="card_name" required>
            </div>
            <div class="mb-3">
                <label for="expiry" class="form-label">Expiry Date</label>
                <input type="text" id="expiry" class="form-control" name="expiry" placeholder="MM/YY" required>
            </div>
            <div class="mb-3">
                <label for="cvv" class="form-label">CVV</label>
                <input type="text" id="cvv" class="form-control" name="cvv" required>
            </div>
            <!-- <button type="submit" class="btn btn-primary w-100">Submit Payment</button> -->
            <form action="{{ route('checkout.process') }}" method="POST">
                @csrf
                <input type="hidden" name="total" value="{{ $total }}">
                <!-- Payment fields... -->
                <button type="submit" class="btn btn-primary w-100">Submit Payment</button>
            </form>
        </form>
    </div>
</div>
@endsection