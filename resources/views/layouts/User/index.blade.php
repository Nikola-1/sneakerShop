@extends('home')
<?php $user=Auth()->user() ?>
@section('content') 
<div class="h-screen">
    <h1 class="text-center bebas-neue-regular text-5xl m-5">User data</h1>

    <div class="flex flex-col items-center justify-center">
       
        <div class="flex flex-col items-center justify-center gap-2">
    <p class="text-lg font-semibold">{{$user->name}}</p>
    <p class="text-gray-500">{{$user->email}}</p>

    <a href="{{ route('logout') }}"
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
       class="mt-4 px-6 py-2 bg-gray-600 text-white font-semibold rounded-lg shadow-md 
              hover:bg-gray-700 hover:scale-105 transition-all duration-200">
        <i class="fa-solid fa-right-from-bracket mr-2"></i>
        Logout
    </a>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
        @csrf
    </form>
</div>

<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf <!-- Blade directive for CSRF token -->
</form>
    </div>

    <div class="grid grid-rows-2">
         <h1 class="bebas-neue-regular text-4xl">Your orders</h1>
        <!-- header -->
        <div class="grid grid-cols-6 bg-gray-400 border-2 p-2">
            <p>Location</p>
            <p>Address</p>
            <p>Email</p>
            <p>Total</p>
            <p>Created</p>
            
        </div>
       
        @foreach($orders as $order)

        <!-- group wrapper -->
        <details class="group bg-gray-200 border-2 border-t-0">

            <!-- klik zona -->
            <summary class="grid grid-cols-6 cursor-pointer list-none items-center p-2">
                <div>{{$order->location}}</div>
                <div>{{$order->address}}</div>
                <div>{{$order->users->email}}</div>
                <div>{{$order->totalPrice}}</div>
                <div>{{$order->created_at}}</div>

                <div class="flex items-center gap-2">
                    <span>See products</span>

                    <!-- strelica -->
                    <i class="fa-solid fa-arrow-down transition-transform duration-300 group-open:rotate-180"></i>
                </div>
            </summary>
                <div class="grid grid-cols-6 bg-gray-400 border-2 p-2">
            <p>Location</p>
            <p>Address</p>
            <p>Email</p>
            <p>Total</p>
            <p>Created</p>
            
        </div>
            <!-- proizvodi (sub-grid) -->
            <div class="grid grid-cols-5 gap-4 p-4 border-t group-open:block items-start justify-start">
                
            
            
        
                @foreach($order->items as $item)
                    <div class="flex flex-row items-start justify-start">
                         <img src="{{asset('assets/img/'.$item->sneaker->image)}}" class="h-10"/>
                        <p class="m-2">{{$item->sneaker->Name}}</p>
                        <p class="m-2">{{$item->Size}}</p>
                        <p  class="m-2">{{$item->sneaker->price->price}}RSD</p>
                        
                    </div>
                    
                @endforeach
            </div>

        </details>

        @endforeach
    </div>
</div>
@endsection