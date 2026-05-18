<div class=" w-full sm:w-9/12">
<div class="Products w-full  h-full" id="productsContainer">

        <div class="grid lg:grid-cols-3 grid-cols-2  gap-6 justify-center items-center"  >
              @foreach($sneakers as $sneaker)
        <div class="product w-50 h-fit  flex flex-col justify-center items-center m-auto">
        <a href="/product?id={{$sneaker->id}}"><img src="/assets/img/{{$sneaker->image}}" alt="Product Image" class="w-full h-9/12 rounded-tr-lg rounded-tl-lg"></a>
                <h2 class="card-title bebas-neue-regular">${{$sneaker->Name}}</h2>
                
                <p class="">{{$sneaker->price->price}}rsd</p>

                
                <div class="card-actions justify-end relative">
                    <button class="add-to-cart btn btn-primary text-white p-1  bebas-neue-regular bg-black  m-2 hover:bg-white border-2 border-black hover:text-black" data-Product-Id="${element.id}">Add to cart<i class="fa-solid fa-cart-shopping w-5 h-5 "></i></button>
                </div>
                </div>
                @endforeach
                
        </div>
        
    </div>
        <div id="pagination" class="flex justify-center">
          
        </div>
        </div>