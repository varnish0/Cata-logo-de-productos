@extends('layouts.app')

@section('title', 'Collection')

@section('content')
<div class="w-full px-6 md:px-12 py-16">
    <div class="mb-20 max-w-2xl">
        <h1 class="text-4xl md:text-6xl font-light tracking-tight mb-6 uppercase">
            The Essentials
        </h1>
        <p class="text-gray-400 text-lg leading-relaxed">
            Minimalist pieces designed for timeless elegance. 
            A curated selection of black and white garments reflecting true old money aesthetics.
        </p>
    </div>

    @if($products->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-x-8 gap-y-16">
            @foreach($products as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    @else
        <div class="py-32 text-center text-gray-500 uppercase tracking-widest border border-white/10">
            No products available at the moment.
        </div>
    @endif
</div>
@endsection
