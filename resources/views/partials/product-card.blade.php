<div class="group flex flex-col cursor-pointer">
    <a href="{{ route('product.show', $product->id) }}" class="block">
        <div class="relative overflow-hidden aspect-[3/4] bg-[#111] mb-6">
            <img 
                src="{{ asset($product->image_url) }}" 
                alt="{{ $product->name }}"
                class="w-full h-full object-cover grayscale transition-all duration-700 group-hover:scale-105 group-hover:grayscale-0"
                loading="lazy"
            >
            <div class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex items-center justify-center">
                <span class="text-white text-xs tracking-widest uppercase border border-white px-6 py-3 hover:bg-white hover:text-black transition-colors duration-300">
                    View Details
                </span>
            </div>
        </div>
    </a>
    <div class="flex flex-col flex-grow">
        <div class="flex justify-between items-start mb-2">
            <h3 class="text-lg font-light tracking-wide">{{ $product->name }}</h3>
            <span class="text-md font-medium">${{ number_format($product->price, 2) }}</span>
        </div>
        <p class="text-sm text-gray-500 line-clamp-2 mt-2 leading-relaxed">
            {{ $product->description }}
        </p>
    </div>
</div>
