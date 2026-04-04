@extends('home')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-12 text-gray-800">
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
        
        <!-- Image -->
        <div class="bg-gray-100 rounded-2xl shadow-md p-6 flex items-center justify-center">
            <img src="{{ asset('assets/img/'.$sneaker->image) }}" 
                 alt="{{ $sneaker->Name }}" 
                 class="max-h-[500px] w-auto object-contain rounded-xl">
        </div>

        <!-- Product info -->
        <div class="flex flex-col gap-6">
            <div>
                <p class="text-sm uppercase tracking-widest text-gray-500 mb-2">
                    {{ $sneaker->brand->Name }}
                </p>
                <h1 class="text-5xl bebas-neue-regular mb-3">
                    {{ $sneaker->Name }}
                </h1>
                <p class="text-lg text-gray-600">
                    Category: <span class="font-semibold text-gray-800">{{ $sneaker->category->Name }}</span>
                </p>
            </div>
            <div class="flex items-center gap-4">
    <span class="text-4xl font-bold text-gray-900">
        {{ $sneaker->price->price }} RSD
    </span>

    <!-- fake discount (ako hoćeš kasnije možeš iz baze) -->
    <span class="text-lg text-gray-400 line-through">
        {{ $sneaker->price->price + 2000 }} RSD
    </span>

    <span class="bg-red-500 text-white text-sm px-3 py-1 rounded-full">
        -20%
    </span>
</div>
            <!-- Short description -->
            <div class="border-t border-b py-5">
                <p class="text-gray-600 leading-7">
                    Discover premium comfort, modern street style, and everyday versatility with the 
                    <span class="font-semibold">{{ $sneaker->Name }}</span>. Designed for those who value both performance and aesthetics, 
                    this model is a perfect addition to any sneaker collection.
                </p>
            </div>

            <!-- Attributes -->
            <div>
                <h2 class="text-2xl font-semibold mb-4">Product details</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @foreach($sneaker->attributes as $attribute)
                        <div class="bg-gray-100 rounded-lg p-3 shadow-sm">
                            <span class="font-semibold">{{ $attribute->Name }}:</span>
                            <span class="text-gray-600">{{ $attribute->value }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Sizes -->
            <div>
                <h2 class="text-2xl font-semibold mb-4">Available sizes</h2>
                <div class="flex flex-wrap gap-3">
                    @foreach($sneaker->sizes as $size)
                        <div class="sizeButton px-4 py-2 border rounded-lg  shadow-sm  transition" data-size="{{$size->Number}}">
                            {{ $size->Number }}
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Button -->
            <div class="pt-4">
                <button 
                    class="bg-gray-800 text-white px-8 py-3 rounded-xl shadow-md hover:bg-black transition-all duration-200"
                    id="addToCartButton"
                    data-Product-Id="{{ $sneaker->id }}">
                    <i class="fa-solid fa-cart-shopping mr-2"></i>
                    Add to cart
                </button>
            </div>
        </div>
    </div>
</div>
@endsection