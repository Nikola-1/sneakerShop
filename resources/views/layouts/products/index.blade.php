@extends("Home")

@section("content")

<Div><h1 class="bebas-neue-regular text-5xl text-center" >Shop</h1></Div>
<div class="flex flex-col md:w-9/12 w-full h-fit items-start justify-end gap-5 mx-auto my-32 relative">
    
    <div class="Sorting w-full h-1/12 right-0 top-0 border-gray-800">
        <div class="grid grid-rows-1  grid-cols-3  items-center  p-2">
            <Div id="toggleCategories"  class="md:hidden"> <p id="toggleCategories" class="p-2 bg-gray-200 rounded w-full">Filter</p></Div>
            <div class="md:block hidden "><p>Filter</p></div>
             <Div class="flex w-full "> <input type="search" placeholder="Search..." class="border-b outline-none w-full" id="searchInput"/><i class="fa fa-search" id="SearchButton"></i></Div>
              
            
            <select name="sort" id="sort" class="ml-2 p-1 border rounded">
                
                <option value="price_low_high" >Price: Low to High</option>
                <option value="price_high_low">Price: High to Low</option>
            </select>
        </div>
    </div>
    <Div class="flex w-full h-10/12 items-center justify-center gap-5">
    <div id="categoriesSection" 
     class="fixed top-0 left-0 w-full h-full bg-white z-50 
            transform -translate-x-full transition-transform duration-300
            md:relative md:translate-x-0 md:z-auto md:flex md:w-3/12">

    <div class="p-4 w-full overflow-y-auto">
        <h1 class="text-xl mb-3">Filters</h1>

        @include('layouts.products.categories')
        @include('layouts.products.PriceRange')

        <button id="RenderButton" 
            class="bg-gray-200 p-3 w-full hover:bg-gray-300 m-2">
            Apply Filter
        </button>
    </div>
</div>
    
     @include("layouts.products.products")
      </Div>
         <div class="sideCategories"></div>
</div>
@endsection