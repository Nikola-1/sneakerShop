@extends('Home')

@section('content')
    <h1 class="text-5xl bebas-neue-regular text-center my-4">Contact</h1>

    <div class="text-center max-w-3xl mx-auto text-gray-600 mb-10">
        <p class="mb-3">
            We’re here to help you find the perfect pair of sneakers and answer any questions you might have.
            Whether you're looking for the latest drops, need help with sizing, or want to track your order — 
            our team is always ready to assist you.
        </p>
        <p class="mb-3">
            Select one of our store locations from the list to see detailed information, including working hours, 
            address, and available services. Each of our shops offers a unique experience tailored for sneaker enthusiasts.
        </p>
        <p>
            Feel free to visit us in person or reach out online — we’re committed to providing you with the best 
            shopping experience possible.
        </p>
    </div>

    <div class="flex lg:flex-row flex-col lg:justify-center justify-start w-full h-screen items-stretch my-32 relative text-gray-800 ">
        <div class="sidebar lg:w-64 w-full  items-start justify-center border-r flex  lg:flex-row flex-col ">
            <div class="flex lg:flex-col flex-col justify-center items-center overflow-x-scroll  lg:border border-x-0 w-full">
               @foreach($shops as $s)
                <div class="flex w-full items-center border-b object-cover lg:p-5 p-2 h-full hover:bg-gray-50 shopButton" data-Shop-Id={{$s->id}}>
                    <h1>{{$s->address}}</h1>
                    <i class="fa-solid fa-shop ml-2"></i>
                </div>
                @endforeach
            </div>
        </div>
        
        <div class="content flex flex-col lg:justify-start justify-center lg:mx-0 mx-auto items-center w-fit p-5 gap-5" id="shopContent">
            <div class="text-center text-gray-500">
                <h2 class="text-2xl font-semibold mb-2">Choose a store</h2>
                <p>
                    Click on a store from the sidebar to view its details, including opening hours, 
                    location, and contact information.
                </p>
                <p class="mt-2">
                    We look forward to welcoming you!
                </p>
            </div>
        </div>
    </div>
@endsection