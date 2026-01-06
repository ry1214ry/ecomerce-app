@extends('layouts.app')

@section('content')
<div class="container py-5 text-center">
    <h2>✅ QR Code for: "{{ $text }}"</h2>
    <div class="mt-4">
        {!! $qrCode !!}
    </div>
    <a href="{{ route('qr.form') }}" class="btn btn-secondary mt-4">Generate Another</a>
</div>
@endsection
