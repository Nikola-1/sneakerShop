@extends('home')

@section('content')
<p>{{$sneaker->Name}}</p>
<img src="{{asset('assets/img/'.$sneaker->image)}}" class="h-90"/>
<p>{{$sneaker->category->Name}}</p>
<p>{{$sneaker->brand->Name}}</p>
@foreach($sneaker->attributes as $attribute)
    <p>{{ $attribute->Name }}:{{$attribute->value}}</p>
@endforeach

<hr>
@foreach($sneaker->sizes as $size)
    <p>{{ $size->Number }}</p>
@endforeach

<button class="bg-gray-200" id="addToCartButton" data-Product-Id="{{$sneaker->id}}">Add to cart</button>
@endsection