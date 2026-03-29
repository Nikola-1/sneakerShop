@extends('Home')

@section('content')
    <h1 class="text-5xl bebas-neue-regular text-center my-4">Contact</h1>

    <div class="flex lg:flex-row flex-col lg:justify-center justify-start w-full h-screen items-stretch my-32 relative text-gray-800 ">
        <div class="sidebar lg:w-64 w-full  items-start justify-center border-r flex  lg:flex-row flex-col ">
            <div class="flex lg:flex-col flex-col justify-center items-center overflow-x-scroll  lg:border border-x-0 w-full">
               @foreach($shops as $s)
                <div class="flex w-full items-center border-b object-cover   lg:p-5 p-2 h-full hover:bg-gray-50 shopButton" data-Shop-Id={{$s->id}}><h1>{{$s->address}}</h1><i class="fa-solid fa-shop" ></i></div>
                @endforeach
                
            </div>
            
        </div>
        
        <div class="content flex flex-col lg:justify-start justify-center lg:mx-0 mx-auto items-center w-fit p-5 gap-5" id="shopContent">
            <div class="w-full h-96 bg-gray-200"></div>
            <p class="text-center">Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptas, voluptate.</p>
            <div class="flex justify-start items-center w-full h-16 gap-5">
                <button class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700 transition duration-300">Submit</button>
                <button class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700 transition duration-300">Submit</button>
            </div>
        </div>
    </div>
@endsection