@extends('home')
<?php $user = Auth()->user(); ?>

@section('content')
<div class="min-h-screen px-4 py-6 sm:px-6 lg:px-10">
    
    <h1 class="text-center bebas-neue-regular text-4xl sm:text-5xl mb-8">
        User data
    </h1>

    <div class="flex flex-col items-center justify-center mb-10">
        <div class="flex flex-col items-center justify-center gap-2 text-center">
            <p class="text-xl font-semibold break-words">{{ $user->name }}</p>
            <p class="text-gray-500 break-all">{{ $user->email }}</p>

            <a href="{{ route('logout') }}"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
               class="mt-4 px-6 py-2 bg-gray-600 text-white font-semibold rounded-lg shadow-md hover:bg-gray-700 hover:scale-105 transition-all duration-200">
                <i class="fa-solid fa-right-from-bracket mr-2"></i>
                Logout
            </a>
        </div>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
            @csrf
        </form>
    </div>

    <div class="max-w-6xl mx-auto">
        <h2 class="bebas-neue-regular text-3xl sm:text-4xl mb-4">
            Your orders
        </h2>

        <div class="space-y-4">
            @foreach($orders as $order)
                <details class="group bg-gray-100 border rounded-xl overflow-hidden shadow-sm">
                    
                    <summary class="list-none cursor-pointer p-4 hover:bg-gray-200 transition">
                        <div class="flex flex-col gap-3 md:hidden">
                            <div>
                                <span class="font-semibold">Location:</span>
                                <span>{{ $order->location }}</span>
                            </div>
                            <div>
                                <span class="font-semibold">Address:</span>
                                <span>{{ $order->address }}</span>
                            </div>
                            <div class="break-all">
                                <span class="font-semibold">Email:</span>
                                <span>{{ $order->users->email }}</span>
                            </div>
                            <div>
                                <span class="font-semibold">Total:</span>
                                <span>{{ $order->totalPrice }} RSD</span>
                            </div>
                            <div>
                                <span class="font-semibold">Created:</span>
                                <span>{{ $order->created_at }}</span>
                            </div>
                            <div class="flex items-center gap-2 text-gray-700 font-medium">
                                <span>See products</span>
                                <i class="fa-solid fa-arrow-down transition-transform duration-300 group-open:rotate-180"></i>
                            </div>
                        </div>

                        <div class="hidden md:grid md:grid-cols-6 gap-4 items-center">
                            <div>{{ $order->location }}</div>
                            <div>{{ $order->address }}</div>
                            <div class="break-all">{{ $order->users->email }}</div>
                            <div>{{ $order->totalPrice }} RSD</div>
                            <div>{{ $order->created_at }}</div>
                            <div class="flex items-center gap-2">
                                <span>See products</span>
                                <i class="fa-solid fa-arrow-down transition-transform duration-300 group-open:rotate-180"></i>
                            </div>
                        </div>
                    </summary>

                    <div class="border-t bg-white p-4">
                        <h3 class="text-lg font-semibold mb-4">Products</h3>

                        <div class="space-y-4">
                            @foreach($order->items as $item)
                                <div class="flex flex-col sm:flex-row sm:items-center gap-4 border rounded-lg p-4">
                                    
                                    <div class="flex justify-center sm:justify-start">
                                        <img src="{{ asset('assets/img/'.$item->sneaker->image) }}"
                                             class="h-20 w-20  rounded-md"
                                             alt="{{ $item->sneaker->Name }}">
                                    </div>

                                    <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 text-sm sm:text-base">
                                        <div>
                                            <span class="font-semibold">Name:</span>
                                            <p>{{ $item->sneaker->Name }}</p>
                                        </div>

                                        <div>
                                            <span class="font-semibold">Size:</span>
                                            <p>{{ $item->size }}</p>
                                        </div>

                                        <div>
                                            <span class="font-semibold">Price:</span>
                                            <p>{{ $item->sneaker->price->price }} RSD</p>
                                        </div>

                                        <div>
                                            <span class="font-semibold">Created:</span>
                                            <p>{{ $item->created_at }}</p>
                                        </div>
                                        <div>
                                            <span class="font-semibold">Amount:</span>
                                            <p>{{ $item->amount }}</p>
                                        </div>
                                    </div>

                                </div>
                            @endforeach
                        </div>
                    </div>

                </details>
            @endforeach
        </div>
    </div>
</div>
@endsection