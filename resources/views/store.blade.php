@extends('base.base')
@section('content')
    {{-- <h1>Store Page</h1>
    @foreach ($product_categories as $pc)
    <h5>{{ $pc->name }}</h5>
    <p>{{ $pc->description }}</p>
    @endforeach
    <img src="{{ asset('images/kucing.webp') }}" alt="Store Image"> --}}
    <h1>Store Page</h1>
    <a href="{{ route('product_insert_form') }}" class="btn btn-primary mb-3">Insert New Product</a>
    <div class= 'row row-cols-1 row-cols-md-3 g-4'>
        @foreach ($products as $product)
        <div class="col">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">{{ $product->name }}</h5>
                    <p class="card-text"><i>{{ $product->product_category->name }}</i></p>
                    <p class="card-text">Rp. {{ number_format($product->price, 2) }}</p>
                    <p class="card-text">{{ $product->details }}</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>
@endsection