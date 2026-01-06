@extends('layouts.main')
@section('title', 'Success')

@section('content')
<div class="container py-5 text-center">
  <h2 class="text-success">✅ Order Placed Successfully!</h2>
  <p>Thank you for your purchase. We'll send your invoice and update you via email.</p>
  <a href="{{ route('home') }}" class="btn btn-primary mt-3">Back to Home</a>
</div>
@endsection
