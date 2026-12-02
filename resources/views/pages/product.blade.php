@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="w-full px-6 md:px-12 py-16 md:py-24 max-w-7xl mx-auto flex flex-col md:flex-row gap-12 md:gap-24">
    
    <!-- Image Section -->
    <div class="w-full md:w-1/2">
        <div class="relative overflow-hidden bg-[#111]">
            <img 
                src="{{ asset($product->image_url) }}" 
                alt="{{ $product->name }}"
                class="w-full h-auto object-cover"
            >
        </div>
    </div>

    <!-- Product Details Section -->
    <div class="w-full md:w-1/2 flex flex-col justify-center">
        <nav class="text-sm text-gray-500 uppercase tracking-widest mb-8">
            <a href="/" class="hover:text-white transition-colors">Collection</a> 
            <span class="mx-2">/</span> 
            <span>{{ $product->name }}</span>
        </nav>
        
        <h1 class="text-3xl md:text-5xl font-light tracking-wide mb-4">
            {{ $product->name }}
        </h1>
        
        <div class="text-xl font-medium mb-8">
            ${{ number_format($product->price, 2) }}
        </div>
        
        <p class="text-gray-400 leading-relaxed mb-10 text-lg font-light">
            {{ $product->description }}
        </p>

        <!-- Mock Form for Adding to Cart -->
        <form class="space-y-8" onsubmit="event.preventDefault(); alert('Product added to cart!');">
            
            <div class="space-y-4">
                <label class="block text-sm uppercase tracking-widest text-gray-400">Size</label>
                <div class="flex gap-4">
                    <button type="button" class="w-12 h-12 flex items-center justify-center border border-white/20 text-sm hover:border-white transition-colors focus:bg-white focus:text-black">S</button>
                    <button type="button" class="w-12 h-12 flex items-center justify-center border border-white/20 text-sm hover:border-white transition-colors focus:bg-white focus:text-black">M</button>
                    <button type="button" class="w-12 h-12 flex items-center justify-center border border-white/20 text-sm hover:border-white transition-colors focus:bg-white focus:text-black">L</button>
                    <button type="button" class="w-12 h-12 flex items-center justify-center border border-white/20 text-sm hover:border-white transition-colors focus:bg-white focus:text-black">XL</button>
                </div>
            </div>

            <button type="submit" class="w-full bg-white text-black py-4 uppercase tracking-widest font-medium hover:bg-gray-200 transition-colors">
                Add to Cart
            </button>
        </form>
        
        <div class="mt-12 pt-8 border-t border-white/10 text-sm text-gray-500 space-y-4">
            <p>✓ Complimentary shipping and returns</p>
            <p>✓ Sustainably sourced materials</p>
            <p>✓ Signature old money aesthetic</p>
        </div>
    </div>
</div>
@endsection
