<div class="flex flex-col pb-2 ">
        <div><h1>Categories</h1>  <button id="closeFilters" class="md:hidden mb-3 text-right w-full">
    ✕ Close
</button>
</div>
        @foreach($categories as $c)
        <div>   
        <input type="checkbox" @if(request('categories')== $c->id) checked @endif class="categories" value="{{$c->id}}"/>
        <label for="category1">{{$c->Name}}</label><br>
        </div>
        @endforeach
        
    </div>
<div class="flex flex-col pb-2 ">
        <h1>Brands</h1>
        @foreach($brands as $b)
        <div>   
        <input type="checkbox" class="brands" value="{{$b->id}}"/>
        <label for="category1">{{$b->Name}}</label><br>
        </div>
        @endforeach
        
    </div>