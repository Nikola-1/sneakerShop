@extends('home')
<?php $user=Auth()->user() ?>
@section('content')
    <div><h1 class="bebas-neue-regular text-5xl text-center m-4">CART</h1></div>
    <div class="flex w-10/12 h-fit min-h-screen m-auto flex-col justify-center items-center p-1">
    <div id="sneakersCart" class="flex justify-center items-center h-fit w-full">

        
    </div>
    <div class="bebas-neue-regular" id="totalPrice"></div>
    <form class="flex flex-col w-full items-center " id="CartForm">
        <input type="text" name="address" id="address" placeholder="address" class="input input-bordered  border-b w-full max-w-xs mb-2" />
        <input type="text" name="location" id="location" placeholder="location" class="input input-bordered border-b w-full max-w-xs mb-2" />
        <input type="text" name="email" id="email" placeholder="email" class="input input-bordered w-full border-b max-w-xs mb-2" />
             <input type="button" class="bg-gray-600 p-3 text-white " value="Buy" data-user-id={{$user->id}} id="sendData">
        </form>
        </div>
   
@endsection