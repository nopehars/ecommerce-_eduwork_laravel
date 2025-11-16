@extends('template.layout')
@section('title', 'Home Page')
@section('content')
<div class="d-flex justify-content-center align-items-center vh-100 bg-light text-center">
    <div>
        <h1 class="display-4 fw-bold">Welcome to Our E-Commerce Store!</h1>
        <p class="lead">Discover a wide range of products at unbeatable prices.</p>
        {{-- Tombol Shop Now (semua user bisa) --}}
        <a class="btn btn-primary btn-lg mt-3" href="{{ route('products') }}" role="button">
            🛒 Shop Now
        </a>

        {{-- Tombol Admin (hanya tampil jika role = admin) --}}
        @if(Auth::check() && Auth::user()->role === 'admin')
            <a class="btn btn-secondary btn-lg mt-3" href="{{ url('/dashboard/index') }}" role="button">
                ⚙️ Admin
            </a>
        @endif
    </div>
</div>
@endsection