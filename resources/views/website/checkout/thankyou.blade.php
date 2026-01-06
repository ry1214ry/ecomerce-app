@extends('layouts.main')
@section('title', 'Thank You')
@section('content')
<div class="container py-5 text-center">
  <h2 class="text-success mb-3">🎉 Thank you for your order!</h2>
  <p>Your payment was processed successfully.</p>
  <a href="{{ route('website.home') }}" class="btn btn-primary mt-3">Return to Home</a>
</div>
@endsection
