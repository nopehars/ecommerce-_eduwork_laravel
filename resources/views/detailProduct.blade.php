@extends('template.layout')
@section('title', 'Product Detail Page')
@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Product Detail Page</h1>
    <div class="row">
        {{-- Gambar produk --}}
        <div class="col-md-6">
            @if (!empty($product['image']))
                <img src="{{ asset($product['image']) }}" 
                     class="img-fluid rounded shadow-sm" 
                     alt="{{ $product['name'] }}">
            @else
                <img src="https://via.placeholder.com/600x400.png?text=No+Image" 
                     class="img-fluid rounded shadow-sm" 
                     alt="Default Product Image">
            @endif
        </div>

        {{-- Detail produk --}}
        <div class="col-md-6 d-flex flex-column justify-content-center">
            <h2>{{ $product['name'] }}</h2>
            <p class="text-muted">{{ $product['description'] }}</p>
            <h4 class="text-primary mb-4">Price: ${{ number_format($product['price'], 2) }}</h4>

            {{-- Tombol aksi --}}
            <div class="d-flex gap-2">
                <a href="{{ route('products') }}" class="btn btn-outline-secondary">
                    ← Back to Products
                </a>

                {{-- Add to Cart --}}
                <form action="{{ route('cart') }}">
                    <button type="submit" class="btn btn-success">
                        🛒 Add to Cart
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
