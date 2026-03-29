import './bootstrap.js';





 const AjaxGeter = async (baseUrl:string,params = {})=>{
    try{
        const url = new URL(baseUrl);
         Object.keys(params).forEach(key => {

                const value = params[key];

            if (Array.isArray(value)) {
                value.forEach(item => {
                    url.searchParams.append(`${key}[]`, item);
                });
            } else if (value !== undefined && value !== null && value !== '') {
                url.searchParams.append(key, value);
            }
       });
        const response =  await fetch(url,{
        headers:{
            "X-Requested-With":"XMLHttpRequest"
        }
       })
      
       const data = await response.json();
       if(baseUrl == "http://127.0.0.1:8000/products"){
        renderProducts(data.data);
        renderPagination(data.last_page);
       }
       if(baseUrl == "http://127.0.0.1:8000/contact"){
            showShop(data);
       }
       if(baseUrl == "http://127.0.0.1:8000/product"){
        let exists = productForCart.some(p => p.id === data.data.id);
        
        if(!exists){
             data.data.cartId=JSON.parse(localStorage.getItem('cart')).length+1;
             data.data.amount=1;
             data.data.UserId= 2;
             productForCart.push(data.data);
        }
        else{
            let product = productForCart.find(p => p.id === data.data.id);
            product.amount += 1;
            console.log(product);
        }
           
            
            
       }
    }
    catch(error){
        console.log(error);
    }
     
  
}
 const AjaxPoster = async (baseUrl:string,params = {})=>{
    
    const url = new URL(baseUrl);
    
      try {
        const response = await fetch(url.toString(), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': (document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement)?.content,
            },
            body: JSON.stringify(params)
        });

        if (!response.ok) {
            throw new Error(`HTTP error! Status: ${response.status}`);
        }

        const data = await response.json();
        return data;

    } catch (error) {
        console.error('AjaxPoster error:', error);
        throw error;
    }
  
}
var ProductsArray = [];
let message = "";

var SearchParam= "";
let pageAmount = Math.ceil(ProductsArray.length/6);
const state = {
    sort:"",
    categories:[],
    brands:[],
    search:"",
    price:15000,
    page:1,
    
}


var RangeValuePlaceHolder = document.getElementById('rangeValue');
var SearchButton = document.getElementById('SearchButton');
var SearchInput = document.getElementById('searchInput')
var RangeValue = document.getElementById('PriceRange') as HTMLInputElement;
let CartTotalSum=0;
state.price = 15000;

if(RangeValuePlaceHolder != null){
    RangeValuePlaceHolder.innerHTML=RangeValue?.value;
    RangeValue.addEventListener('input',function(){
        RangeValuePlaceHolder.innerHTML=RangeValue?.value;
        state.price=parseInt(RangeValue?.value);
       
    })
    
}
const Search = (params)=>{
    state.search = params;
    state.page=1;
    console.log(SearchParam);
    fetchProducts();
}


if(SearchButton != null){
    SearchButton.addEventListener('click',function(){
        Search(SearchInput.value);
        
    });
}

const fetchProducts = () => {
    
    
    AjaxGeter('http://127.0.0.1:8000/products', state);
    
}
window.onload = function () {
    let ObjParams = new URLSearchParams(window.location.search);
    console.log(ObjParams.get('categories'));
    if(ObjParams.get('categories')){
        state.categories=ObjParams.get('categories');
    }
    fetchProducts();
};

    if(window.location.href=="http://127.0.0.1:8000/contact"){

        window.onload = function () {
    AjaxGeter('http://127.0.0.1:8000/contact', {shopId:1});
        };
    }

const renderProducts = (products) =>{
    ProductsArray = products;
    const container = document.getElementById('productsContainer');

    if(container){
        container.innerHTML='';
    }
    
      var div = document.createElement('div');
      if(ProductsArray.length !=0){
        div.className="grid lg:grid-cols-3 grid-cols-2  gap-6 justify-center items-center";
      }
      else{
        div.className="flex justify-center items-center"
      }
      if(ProductsArray.length != 0){

     
    ProductsArray.forEach(element => {

            
        div.innerHTML+=`
        <div class="product w-50 h-fit  flex flex-col justify-center items-center m-auto">
        <a href="/product?id=${element.id}"><img src="/assets/img/${element.image}" alt="Product Image" class="w-full h-9/12 rounded-tr-lg rounded-tl-lg"></a>
                <h2 class="card-title bebas-neue-regular">${element.Name}</h2>
                
                <p class="">${element.price.price}rsd</p>

                
                <div class="card-actions justify-end">
                    <button class="add-to-cart btn btn-primary text-white p-1  bebas-neue-regular bg-black  m-2 hover:bg-white border-2 border-black hover:text-black" data-Product-Id="${element.id}">Add to cart<i class="fa-solid fa-cart-shopping w-5 h-5 "></i></button>
                </div>
                </div>
                
                `;
        
              
              
    });
     }
     else{
        message = "There are no products for this criteria."
        div.innerHTML=`<h1 class="">${message}</h1$`
     }
    console.log(div);
      container?.appendChild(div);
     
}
document.getElementById('sort')?.addEventListener('change',function(){
    state.sort =this.value;
    state.page=1;
    fetchProducts();
     

});
document.getElementById('RenderButton')?.addEventListener('click',function(){
        state.page=1;
        fetchProducts();
    
});





var Categories = document.getElementsByClassName('categories');
var Brands = document.getElementsByClassName('brands');

for(let i =0; i<Categories.length;i++){
        Categories[i]?.addEventListener('change',function(){
            state.categories = Array.from(document.querySelectorAll('.categories:checked')).map(cb=>cb.value);
            
            console.log(typeof(Checked));
            
        })
}

for(let i =0; i<Brands.length;i++){
        Brands[i]?.addEventListener('change',function(){
            state.brands = Array.from(document.querySelectorAll('.brands:checked')).map(br=>br.value);
            
            console.log(Array.isArray(BrandsChecked));
            
        })
}

function renderPagination(pageNumber:number){
let string = "<div>"

for( let i =1; i<= pageNumber;i++){
    
    string+=`<p id='pageButton' data-page=${i}>${i}</p>`
}

string+="</div>";
var pagination = document.getElementById('pagination');
if(pagination){

    pagination.innerHTML=string;
}

document.querySelectorAll('#pageButton')?.forEach((e)=>{
    
        e.addEventListener('click',function(){state.page= parseInt(
            e.getAttribute('data-page'));
            fetchProducts()
            
        })
})

}





var elements =document.getElementsByClassName('shopButton');

for(let i =0; i<elements.length;i++){
    const element = elements[i] as HTMLElement;
    element?.addEventListener('click',function(e){
        const target = e.currentTarget as HTMLElement
        console.log(target.dataset.shopId);
            AjaxGeter('http://127.0.0.1:8000/contact', {shopId:target.dataset.shopId});
    })
     
}




function showShop(Shop:object){
    var container = document.getElementById('shopContent');
   
    if(container){
        container.innerHTML='';
    }
    var div = document.createElement('div');
    div.className="content flex flex-col lg:justify-start justify-center lg:mx-0 mx-auto items-center w-fit p-5 gap-5"
    div.innerHTML=`
    <img class="w-full h-96 bg-gray-200" src='/assets/img/${Shop.image}'></img>
            <p class="text-center">Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptas, voluptate.</p>
            <div class="flex justify-start items-center w-full h-16 gap-5">
                <button class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700 transition duration-300">Submit</button>
                <button class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700 transition duration-300">Submit</button>
            </div>
    `
     console.log(div);
    container?.appendChild(div);
}
var object ={
    "id":0,
    
}

let productForCart = JSON.parse(localStorage.getItem("cart")) || [];
document.getElementById('addToCartButton')?.addEventListener('click', async function(){
    object.id=parseInt(this.dataset.productId);
    await AjaxGeter('http://127.0.0.1:8000/product',object);
    localStorage.setItem("cart",JSON.stringify(productForCart));
    console.log('pera');
})

if(window.location.href=="http://127.0.0.1:8000/cart"){
    window.onload =  function(){
        renderCart();
    }
}
const renderCart = function () {
    var container = document.getElementById('sneakersCart');
    let cartProducts = JSON.parse(localStorage.getItem('cart')) || [];

    if (!container) return;

    container.innerHTML = '';

    let div = document.createElement('div');
    if(cartProducts.length != 0){

   
    div.className = "grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 p-5";

    cartProducts.forEach(element => {
        let card = document.createElement('div');
        card.className = "bg-white shadow-md rounded-xl p-4 flex flex-col items-center";

        card.innerHTML = `
            <img src="/assets/img/${element.image}" class="w-full h-40  rounded-lg mb-3" />
            <h2 class="text-lg font-bold text-center">${element.Name}</h2>
            <p>Amount:${element.amount}</p>
            <p class="text-gray-600">Price: ${element.price.price}</p>
            <button data-id="${element.id}" 
                class="removeBtn mt-3 bg-gray-500 text-white px-3 py-1 rounded hover:bg-red-600" data-product-Id=${element.id}>
                Remove
            </button>
        `;
        
        div.appendChild(card);
         
    });
     }
     else{
        const Message = document.createElement("h1");
        Message.innerHTML="NO Items";
        div.appendChild(Message);
     }
    totalSum();
    container.appendChild(div);
};

document.getElementById('productsContainer')?.addEventListener('click', async function(e) {
    
    const btn = e.target.closest('.add-to-cart');
    if (!btn) return;

    let object = {
        id: parseInt(btn.dataset.productId)
    };
    
    await AjaxGeter('http://127.0.0.1:8000/product', object);

    localStorage.setItem("cart", JSON.stringify(productForCart));

    console.log('Dodato u cart:', object.id);
});

document.getElementById('sneakersCart')?.addEventListener('click', async function(e){

        let btn = e.target.closest('.removeBtn');
        if(!btn) return;
           
        let object = {
            id: parseInt(btn.dataset.productId)
        }
        
        
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        let newCart = [];
        for(let i =0; i<cart?.length; i++){
            if(cart[i]?.id == object.id){
                
                
            }
            else{
                newCart.push(cart[i]);
            }
        }
        localStorage.setItem('cart',JSON.stringify(newCart));
        productForCart=JSON.parse(localStorage.getItem('cart'));
        renderCart();

})

//USER Logic
function deleteLocalStorageCart(){
    localStorage.setItem('cart',JSON.stringify([]));
    renderCart();
}
function totalSum(){
    let totalSum=0;
    console.log(productForCart);
    for(let i =0;i< productForCart.length;i++){
        totalSum+=parseInt(productForCart[i].price.price*productForCart[i].amount);
    }
    console.log(totalSum);
    CartTotalSum=totalSum;
}
document.getElementById('sendData')?.addEventListener('click',function(){
    let dataObj = {
        UserId:parseInt(this.dataset.userId),
        location:document.getElementById('location')?.value,
        address:document.getElementById('address')?.value,
        email:document.getElementById('email')?.value,
        totalPrice:CartTotalSum,
        productsFromCart:JSON.parse(localStorage.getItem('cart')),
    };
   
            AjaxPoster("http://127.0.0.1:8000/cart",dataObj);
            deleteLocalStorageCart();

    
})

let categoriesHome=document.getElementsByClassName('ShoeCategories');



for(let i=0;i<categoriesHome.length;i++){
    categoriesHome[i]?.addEventListener('click',function(e){
        console.log(this.dataset.categoryId);
    })
    
}
