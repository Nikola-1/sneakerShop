<h1 class="bebas-neue-regular text-6xl  flex justify-center items-center m-9">Categories</h1>
<Div class=" w-full h-fit grid xl:grid-cols-3 grid-cols-1 gap-4 items-center justify-items-center my-12 z-20">
    @foreach($categories as $c)
    <a href="/products?categories={{$c->id}} " class="w-full h-128 flex items-baseline-start  justify-center">
    <div class="ShoeCategories flex flex-col w-9/12 h-128 items-baseline-start  justify-center " style="background-image: url({{ asset('assets/img/'.$c->image)}});background-size:cover;
    background-repeat: no-repeat;
    background-position:bottom; " data-category-Id= {{$c->id}} >
        
    <h1 class="text-7xl font-bold mb-4 text-white text-center bebas-neue-regular grid-cols-2 stroked-text">{{$c->Name}}</h1>
    
    </div>
    </a>
    @endforeach
    
</Div>

