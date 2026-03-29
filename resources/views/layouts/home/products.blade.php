<?php
use App\Models\Sneaker;

$sneakerCount = Sneaker::count()  ?>
<h1 class="bebas-neue-regular text-6xl flex justify-center text-center items-center m-9">NEW ARRIVALS</h1>
<div class=" w-fit h-full grid md:grid-cols-4 grid-cols-2  m-auto   items-center justify-center relative z-20 p-5">
    @foreach($sneakers as $sneaker)
    <div class="card w-fit lg:w-fit  h-fit   m-3  ">
        <figure ><img src="/assets/img/{{$sneaker->image}}"class="w-full h-6/12 rounded-tr-lg rounded-tl-lg" alt="Air Jordan 1"></figure>
        <div class="card-body text-center">
            <h2 class="card-title bebas-neue-regular">{{$sneaker->Name}}</h2>
           
            
        </div>
    </div>
     @endforeach
    
</div>