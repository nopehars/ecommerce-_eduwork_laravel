@extends('template.layout')
@section('title', 'Product Page')
@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Product Section</h1>
    <div class="row">
        @forelse ($products as $product)
            <div class="col-md-4 mb-4">
                <div class="position-relative">

                    {{-- Kartu produk --}}
                    <x-product-card
                    :category="$product->product_category?->name ?? 'Uncategorized'"
                    :id="$product->id"
                    :name="$product->name" 
                    :description="$product->description" 
                    :price="$product->price" 
                    :image="$product->image"/>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <h4 class="text-muted">No Products Available</h4>
                <p>Check back later or explore other categories.</p>
                <a href="{{ route('home') }}" class="btn btn-outline-primary">Back to Home</a>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if ($products->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $products->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
