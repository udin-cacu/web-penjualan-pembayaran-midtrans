@extends('layouts.app')

@section('title', 'Detail')

@section('content')
<div class="row">
    <div class="col-md-12">
        <a href="{{ route('home') }}" class="btn btn-primary">Kembali</a>
        <div class="row mt-3">
            
            <div class="col-md-4">
                <img src="/assets/gambar/{{ $product2->image }}" class="img-fluid shadow-sm border border-secondary-subtle"
                alt="{{ $product2->name }}">
            </div>
            <div class="col-md-8">
                <h1>{{ $product2->name }}</h1>
                <p>{{ $product2->description }}</p>
                <p>Rp{{ number_format($product2->price, 0, ',', '.') }}</p>
                <form action="{{ route('checkout-process') }}" method="POST">
                    @csrf
                    <input type="hidden" name="id" value="{{ $product2->id }}">
                    <input type="hidden" name="product_id" value="{{ $product2->id }}">
                    <input type="hidden" name="product_name" value="{{ $product2->name }}">
                    <input type="hidden" name="price" value="{{ $product2->price }}">
                    @auth
                    <button type="submit" class="btn btn-primary">Beli Sekarang</button>
                    @else
                    <a href="{{ route('login') }}" class="btn btn-primary">Login untuk membeli</a>
                    @endauth
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
