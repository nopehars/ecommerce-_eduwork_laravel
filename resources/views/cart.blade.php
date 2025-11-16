@extends('template.layout')
@section('title', 'Cart Page')
@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Your Shopping Cart</h1>
    <p>Your cart is currently empty.</p>
    <a href="{{ route('products') }}" class="btn btn-primary">Continue Shopping</a>
</div>
@endsection