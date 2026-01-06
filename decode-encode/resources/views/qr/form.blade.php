@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2>🔤 Enter Text to Generate QR Code</h2>
    <form action="{{ route('qr.generate') }}" method="POST">
        @csrf
        <div class="mb-3">
            <input type="text" name="text" class="form-control" placeholder="Enter some text" required>
        </div>
        <button type="submit" class="btn btn-primary">Generate QR</button>
    </form>
</div>
@endsection
