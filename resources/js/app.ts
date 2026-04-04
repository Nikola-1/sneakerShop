import { formToJSON } from 'axios';
import './bootstrap.js';




const getCart = () => JSON.parse(localStorage.getItem('cart') || '[]');

const setCart = (cart) => localStorage.setItem('cart', JSON.stringify(cart));

const getUserCart = () => getCart().filter(e => e.UserId == UserId);


 const AjaxGeter = async (baseUrl:string,params = {})=>{
   
    try{
        const url = new URL(window.location.origin+baseUrl);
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
       if(baseUrl == "/products"){
        
        renderProducts(data.data);
        renderPagination(data.last_page);
       }
       if(baseUrl == "/contact"){
            showShop(data);
       }
       if(baseUrl == "/product"){
        let exists = productForCart.some(p =>(p.id === data.data.id && p.UserId === UserId ) );
        
        if(!exists){
            
             let cart = getCart();
             data.data.cartId = cart.length + 1;
             data.data.amount=1;
             data.data.UserId= UserId;
             productForCart.push(data.data);
        }
        else{
            let product = productForCart.find(p => (p.id === data.data.id && p.UserId === UserId));
            
            product.amount += 1;
            console.log(product);
        }
           
            
            
       }
        if(baseUrl == "/admin"){
            switch(url.searchParams.get('table')){
                case "1":displayAdminPanel(data.data);
                break;
                case "2":displayAdminPanelCategories(data.data);
                break;
                case "3":displayAdminPanelBrands(data.data);
                break;
                case "4":displayAdminPanelShops(data.data);
                break;
                case "5":displayAdminPanelOrders(data.data);
                break;
                case "6":displayAdminPanelUsers(data.data);
                break;
                case "7":displayAdminPanelMessages(data.data);
                break;
                default:console.log('Greska');
                break;
            }
            if(url.searchParams.get('table') == "1"){
                console.log('pera');
                
            }
            else if(url.searchParams.get('table') == "2"){
                
            }
              
        }
    }
    catch(error){
        console.log(error);
    }
     
  
}
const btn = document.getElementById('mobile-menu-button');
const menu = document.getElementById('mobile-menu');

btn.addEventListener('click', () => {
    menu.classList.toggle('hidden');
});
 const AjaxPoster = async (baseUrl:string,params = {})=>{
    
    const url = new URL(window.location.origin+baseUrl);
    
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
let UserId=document.getElementById('userIcon')?.dataset.userId;
console.log(UserId);
var SearchParam= "";
let pageAmount = Math.ceil(ProductsArray.length/6);
let messageProduct= "";

const state = {
    sort:"",
    categories:[],
    brands:[],
    search:"",
    price:20000,
    page:1,
    
}


var RangeValuePlaceHolder = document.getElementById('rangeValue');
var SearchButton = document.getElementById('SearchButton');
var SearchInput = document.getElementById('searchInput')
var RangeValue = document.getElementById('PriceRange') as HTMLInputElement;
let CartTotalSum=0;
var MessageCart = document.createElement("h1");
state.price = 20000;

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
    
    
    AjaxGeter('/products', state);
    
}
window.onload = function () {
    localStorage.setItem("pagination",JSON.stringify(1));
    let ObjParams = new URLSearchParams(window.location.search);
    console.log(ObjParams.get('categories'));
    if(ObjParams.get('categories')){
        state.categories=ObjParams.get('categories');
    }
    fetchProducts();
};




    if(window.location.href=="http://127.0.0.1:8000/contact"){

        window.onload = function () {
    AjaxGeter('/contact', {shopId:1});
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
        MessageCart.innerHTML = "There are no products for this criteria."

        div.innerHTML= MessageCart.innerHTML;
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
let string = "<div class='flex'>"

for( let i =1; i<= pageNumber;i++){
    if(JSON.parse(localStorage.getItem('pagination')) != i){
          string+=`<p id='pageButton' class='m-2 p-3' data-page=${i}>${i}</p>`
    }
    else{
        string+=`<p id='pageButton' class='m-2 bg-blue-200 p-3' data-page=${i}>${i}</p>`
    }
  
}

string+="</div>";
var pagination = document.getElementById('pagination');
if(pagination){

    pagination.innerHTML=string;
}

document.querySelectorAll('#pageButton')?.forEach((e)=>{
    
        e.addEventListener('click',function(){state.page= parseInt(e.getAttribute('data-page'));
            localStorage.setItem("pagination",JSON.stringify(this.dataset.page));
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
            AjaxGeter('/contact', {shopId:target.dataset.shopId});
    })
     
}


 

function sendMessage(state={}){
    
   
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
    <div class='flex justify-start items-start w-full'><h3 class='bebas-neue-regular'>${Shop.address}</h3></div>
    <div class="flex justify-start items-start w-full">
    <p class="text-center">Working time: ${Shop.starting_time}</p>
    <p class="text-center">&nbsp-&nbsp${Shop.ending_time}</p>
    </div>
            <p class="text-center">Here you can write if you have any questions.</p>

            <div class="flex justify-start  w-full h-fit flex-col gap-5">
                <textarea cols=10 rows=10 class="border outline-none" id='MessageArea' ></textarea>
                <button class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700 transition duration-300" id='submitQuestionButton' data-shop-Id=${Shop.id} data-user-Id=${UserId}>Submit</button>
            </div>
    `
     console.log(div);
    container?.appendChild(div);
    let messageObj={
    'message':document.getElementById('MessageArea').value,
    'User':UserId,
    'Shop':'',
}
    document.getElementById('MessageArea')?.addEventListener('input',function(){
        messageObj.message=this.value;
})
    document.getElementById('submitQuestionButton')?.addEventListener('click',function(){
        messageObj.Shop=this.dataset.shopId;
        AjaxPoster('/contact',messageObj);
    })
}
var object ={
    "id":0,
    "size":39,
}
function generateModal(data, clickHandler: MouseEvent, productId, object = {}) {
    clickHandler.stopPropagation();
    let container = document.getElementById('productsContainer');
    document.getElementById('modalContainer')?.remove();

    let modal = document.createElement('div');
    modal.id = 'modalContainer';
    modal.className = "w-fit bg-white shadow grid grid-cols-4 grid-rows-4";
    modal.innerHTML = '';
    modal.innerHTML = 'Sizes:';
    data.forEach(e => {
        let button = document.createElement('button');
        button.dataset.size = e.Number;
        button.className = "p-2 m-2 hover:bg-gray-200 cursor-pointer border-2";
        button.classList.add('toCartButton');
        button.innerText = e.Number;
        button.dataset.productId = productId;
        modal.appendChild(button);
    });

    modal.style.display = 'block';
    modal.style.position = 'absolute';
    const target = clickHandler.target as HTMLElement;
const btn = target.closest('.add-to-cart') as HTMLElement;

const rect = btn.getBoundingClientRect();

modal.style.position = 'absolute';
modal.style.left = rect.left + window.scrollX + 'px';
modal.style.top = rect.bottom + window.scrollY + 'px';

    console.log(modal);
    document.body.appendChild(modal);

    let sizeButton = document.querySelectorAll('.toCartButton');
    console.log(sizeButton);

    sizeButton?.forEach(e => {
        e.addEventListener('click', async function () {
            await AjaxGeter('/product', object);

            const selectedSize = e.dataset.size;
            const selectedProductId = e.dataset.productId;

            let cart = getCart();


            const product = productForCart.find(i => i.id == selectedProductId);

            if (product) {
                const existingProduct = cart.find(i =>
                    i.id == selectedProductId && i.size == selectedSize
                );

                if (existingProduct) {
                    existingProduct.amount += 1;
                } else {
                    let newProduct = { ...product };
                    newProduct.size = selectedSize;
                    newProduct.amount = 1;
                    newProduct.cartId = cart.length + 1;
                    cart.push(newProduct);
                }
            }
            
            setCart(cart);
            productForCart = getUserCart();
            modal?.remove()
        });
    });
}
let sizeButtons = document.querySelectorAll('.sizeButton');

sizeButtons.forEach(button => {
    button.addEventListener('click', function(){

        
        sizeButtons.forEach(b => {
            b.classList.remove('bg-gray-800', 'text-white');
        });

       
        this.classList.add('bg-gray-800', 'text-white');

        object.size = this.dataset.size;
    });
});
let productForCart = getUserCart();
document.getElementById('addToCartButton')?.addEventListener('click', async function(){
    

    if(!object.size){
        alert("Select size first");
        return;
    }

    object.id = parseInt(this.dataset.productId);

    await AjaxGeter('/product', object);

    let cart = getCart();


    const product = productForCart.find(p => p.id == object.id && p.UserId == UserId);

    if(product){

        const existingProduct = cart.find(i =>
            i.id == object.id &&
            i.size == object.size &&
            i.UserId == UserId
        );

        if(existingProduct){
            existingProduct.amount += 1;
        } else {
            let newProduct = { ...product };
            newProduct.size = object.size;
            newProduct.amount = 1;
            let cart = getCart();
            newProduct.cartId = cart.length + 1;
                
            cart.push(newProduct);
        }
    }

    localStorage.setItem("cart", JSON.stringify(cart));
});

if(window.location.href=="http://127.0.0.1:8000/cart"){
    window.onload =  function(){
        renderCart();
    }
}

const renderCart = function () {
    var container = document.getElementById('sneakersCart');
    let cartProducts = productForCart || [];
    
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
            <Div class="flex items-center justify-center"><i class="fa-solid fa-minus cursor-pointer" data-cart-Id=${element.cartId} data-size=${element.size}  ></i><p>Amount:${element.amount}</p><i class="fa-solid fa-plus cursor-pointer" data-cart-Id=${element.cartId} data-size=${element.size}></i></Div>
            <p class="text-gray-600">Price: ${element.price.price*element.amount}</p>
            <p class="text-gray-600">Size: ${element.size}</p>
            <button data-id="${element.id}" 
                class="removeBtn mt-3 bg-gray-500 text-white px-3 py-1 rounded hover:bg-red-600" data-cart-Id=${element.cartId} >
                Remove
            </button>
        `;
        
        
        div.appendChild(card);
         
    });
    
     }
     else{
        
        MessageCart.innerHTML="NO Items";
        div.appendChild(MessageCart);
     }
    totalSum();
    container.appendChild(div);

     let buttonMinus =document.querySelectorAll('.fa-minus');
    
        let buttonPlus =document.querySelectorAll('.fa-plus');
        //logic for amount decrease
      buttonMinus.forEach(element => {
    element.addEventListener('click',function(){
        let id = this.dataset.cartId;
        let size = this.dataset.size;

        let fullCart = getCart();

        fullCart = fullCart.map(item => {
            if(item.cartId == id && item.size == size && item.amount > 1){
                return { ...item, amount: item.amount - 1 };
            }
            return item;
        });

        setCart(fullCart);
        productForCart = getUserCart();
        renderCart();
    })
});
      //logic for amount increase
      buttonPlus.forEach(element => {
    element.addEventListener('click',function(){
        let id = this.dataset.cartId;
        let size = this.dataset.size;

        let fullCart = getCart();

        fullCart = fullCart.map(item => {
            if(item.cartId == id && item.size == size && item.amount < 9){
                return { ...item, amount: item.amount + 1 };
            }
            return item;
        });

        setCart(fullCart);
        productForCart = getUserCart();
        renderCart();
    })
});
};

document.getElementById('productsContainer')?.addEventListener('click', async function(e) {
    
    const btn = e.target.closest('.add-to-cart');
    if (!btn) return;
    
    let object = {
        id: parseInt(btn.dataset.productId)
    };
    generateModal(ProductsArray.filter(e=>e.id == object.id)[0].sizes,e,object.id,object);
    document.addEventListener('click', function handleOutsideClick(e) {
    const modal = document.getElementById('modalContainer');

    if (!modal) return;


    if (!modal.contains(e.target)) {
        modal.remove();

       
        document.removeEventListener('click', handleOutsideClick);
    }
});

    console.log('Dodato u cart:', object.id);
});

document.getElementById('sneakersCart')?.addEventListener('click', async function(e){

        let btn = e.target.closest('.removeBtn');
        if(!btn) return;
           
        let object = {
            id: parseInt(btn.dataset.cartId)
        }
        
        
        
        let newCart = [];
        for(let i =0; i<productForCart?.length; i++){
            if(productForCart[i]?.cartId != object.id){
                 newCart.push(productForCart[i]);
                
            }
            
        }
        localStorage.setItem('cart',JSON.stringify(newCart));
        productForCart=JSON.parse(localStorage.getItem('cart') || '[]')
        renderCart();

})

//USER Logic
function deleteLocalStorageCart(){
    localStorage.setItem('cart',JSON.stringify([]));
    
    productForCart = JSON.parse(localStorage.getItem('cart') || '[]');
    message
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
    let totalPrice=document.getElementById('totalPrice')
let h3 = document.createElement('h3');

    totalPrice.innerHTML=CartTotalSum;
}
document.getElementById('sendData')?.addEventListener('click',function(){
    let dataObj = {
        UserId:parseInt(this.dataset.userId),
        location:document.getElementById('location')?.value,
        address:document.getElementById('address')?.value,
        email:document.getElementById('email')?.value,
        totalPrice:CartTotalSum,
        productsFromCart:productForCart,
        
    };
    
            AjaxPoster("/cart",dataObj);
            deleteLocalStorageCart();
            window.location.href = window.location.origin+"/user";

    
})
var AdminPanelArray=[];
var AdminPanelSelectedArray=[];
async function displayAdminPanel(data){
    AdminPanelArray=data;
    let AdminPanelContainer = document.getElementById('AdminDisplay');
    AdminPanelContainer.innerHTML='';
    
    console.log(AdminPanelArray);
     const header = document.createElement('div');
    header.className = "grid grid-cols-8 bg-gray-800 text-white p-3 font-semibold sticky top-0 z-10";

    header.innerHTML = `
        <p>ID</p>
        <p>Image</p>
        <p>Name</p>
        <p>Brand</p>
        <p>Category</p>
        <p>Price</p>
        <p>Delete</p>
        <p>Update</p>
    `;
        AdminPanelContainer.appendChild(header);

    AdminPanelArray.forEach(p => {
    const row = document.createElement('div');

    row.className = "grid grid-cols-8 items-center p-3 hover:bg-gray-100 sneakerAdminPanel";
    row.dataset.sneakerId=p.id;
    row.dataset.categoryId=p.category_id;
    row.dataset.brandId=p.brand_id;
    row.innerHTML = `
        <p>${p.id}</p>

        <img src="/assets/img/${p.image}" class="w-16 h-16  rounded">

        <p>${p.Name}</p>

        <p>${p.brand.Name}</p>

        <p>${p.category.Name}</p>

        <div class="flex flex-col">
            <span class="font-semibold">${p.price.price} RSD</span>
            <span class="line-through text-gray-400 text-sm">${p.price.old_price} RSD</span>
        </div>
        <button>Delete</button>
         <button>Update</button>
    `;

    AdminPanelContainer?.appendChild(row);
});
    let sneakerRows=document.querySelectorAll('.sneakerAdminPanel');

sneakerRows.forEach(element => {
    element.addEventListener('click',function(){
        if(AdminOptionsObject.option==4){
              let id = this.dataset.sneakerId;

let exists = AdminPanelSelectedArray.some(e => e.id == id);

if(exists){
    AdminPanelSelectedArray = AdminPanelSelectedArray.filter(e => e.id != id);
}else{
    let sneaker = AdminPanelArray.find(e => e.id == id);
    if(sneaker){
        AdminPanelSelectedArray.push(sneaker);
    }
}
        console.log(AdminPanelSelectedArray);
        this.classList.contains('bg-blue-200') ? this.classList.remove('bg-blue-200') : this.classList.add('bg-blue-200');
        renderDeleteArray();
        }
      

        if(AdminOptionsObject.option == 3){

        
        let object = AdminPanelArray.filter(e=>e.id==this.dataset.sneakerId)[0];

        let Form= document.getElementById('inputForm');
        Form.innerHTML='';

        let form = document.createElement('form');
        form.className="flex flex-col gap-3 bg-white p-4 shadow rounded";

        let name = document.createElement('input');
        name.type='text';
        name.value=object.Name;

        let price = document.createElement('input');
        price.type='number';
        price.value=object.price.price;

        let image = document.createElement('input');
        image.type='file';

        let button = document.createElement('button');
        button.innerHTML="Update";

        form.appendChild(name);
        form.appendChild(price);
        form.appendChild(image);
        form.appendChild(button);

        Form.appendChild(form);
        }
        
    })
});

}
function renderDeleteArray(){
    if(AdminOptionsObject.option == 4){
        let DeleteSection=document.getElementById('inputForm');
        DeleteSection.className='overflow-y-scroll w-full';
        DeleteSection.innerHTML='';
        AdminPanelSelectedArray.forEach(p => {
    const row = document.createElement('div');

    row.className = "grid grid-cols-8 items-center p-3 hover:bg-gray-100 sneakerAdminPanel";
    row.dataset.sneakerId=p.id;
    row.dataset.categoryId=p.category_id;
    row.dataset.brandId=p.brand_id;
    row.innerHTML = `
        <p>${p.id}</p>

        <img src="/assets/img/${p.image}" class="w-16 h-16  rounded">

        <p>${p.Name}</p>

        <p>${p.brand.Name}</p>

        <p>${p.category.Name}</p>

        <div class="flex flex-col">
            <span class="font-semibold">${p.price.price} RSD</span>
            <span class="line-through text-gray-400 text-sm">${p.price.old_price} RSD</span>
        </div>
        <button>Delete</button>
         <button>Update</button>
    `;

    DeleteSection?.appendChild(row);
});
    let button=document.createElement('button');
    button.innerHTML='Delete'
    button.className='p-2 m-1 hover:bg-gray-200 border-2 cursor-pointer'
    DeleteSection?.appendChild(button);
    }
}
async function displayAdminPanelCategories(data){
    AdminPanelArray=data;
    let AdminPanelContainer = document.getElementById('AdminDisplay');
    AdminPanelContainer.innerHTML='';
    
    console.log(AdminPanelArray);
     const header = document.createElement('div');
    header.className = "grid grid-cols-5 bg-gray-800 text-white p-3 font-semibold sticky top-0 z-10 ";

    header.innerHTML = `
        <p>ID</p>
        <p>Image</p>
        <p>Name</p>
         <p>Delete</p>
          <p>Update</p>
    `;
        AdminPanelContainer.appendChild(header);

    AdminPanelArray.forEach(p => {
    const row = document.createElement('div');

    row.className = "grid grid-cols-5 items-center p-3 hover:bg-gray-100 categoryAdminPanel";
    row.dataset.categoryId=p.id;
    row.innerHTML = `
        <p>${p.id}</p>

        <img src="/assets/img/${p.image}" class="w-16 h-16  rounded">

        <p>${p.Name}</p>

       
        <button class='text-start'>Delete</button>
         <button class='text-start'>Update</button>
    `;

    AdminPanelContainer?.appendChild(row);
});
    
let categoryRows=document.querySelectorAll('.categoryAdminPanel');
categoryRows.forEach(element => {
    element.addEventListener('click',function(){
        let id = this.dataset.categoryId;
        let categoryObject = AdminPanelArray.filter(e=>e.id==id)[0];

        let Form= document.getElementById('inputForm');
        Form.className='';
        Form.className='flex justify-center items-center h-fit';
        Form.innerHTML='';

        let FormInputs= document.createElement('form');
        FormInputs.method='POST';
        FormInputs.action='/categories/update';
        FormInputs.className="flex flex-col gap-3 bg-white p-4 shadow rounded";

        let hiddenId = document.createElement('input');
        hiddenId.type='hidden';
        hiddenId.name='id';
        hiddenId.value=categoryObject.id;

        let nameRow = document.createElement('input');
        nameRow.type='text';
        nameRow.name='Name';
        nameRow.value=categoryObject.Name;
        nameRow.className="border p-2";

        let imageRow = document.createElement('input');
        imageRow.type='file';
        imageRow.name='image';

        let button= document.createElement('button');
        button.innerHTML="Update";
        button.className="bg-black text-white p-2";

        FormInputs.appendChild(hiddenId);
        FormInputs.appendChild(nameRow);
        FormInputs.appendChild(imageRow);
        FormInputs.appendChild(button);

        Form.appendChild(FormInputs);
    })
});

}
async function displayAdminPanelBrands(data){
    AdminPanelArray=data;
    let AdminPanelContainer = document.getElementById('AdminDisplay');
    AdminPanelContainer.innerHTML='';
    
    console.log(AdminPanelArray);
     const header = document.createElement('div');
    header.className = "grid grid-cols-5 bg-gray-800 text-white p-3 font-semibold sticky top-0 z-10";

    header.innerHTML = `
        <p>ID</p>
       
        <p>Name</p>
         <p>Delete</p>
          <p>Update</p>
    `;
        AdminPanelContainer.appendChild(header);

    AdminPanelArray.forEach(p => {
    const row = document.createElement('div');

    row.className = "grid grid-cols-5 items-center p-3 hover:bg-gray-100";

    row.innerHTML = `
        <p>${p.id}</p>

        

        <p>${p.Name}</p>

       
        <button class='text-start'>Delete</button>
         <button class='text-start'>Update</button>
    `;

    AdminPanelContainer?.appendChild(row);
});
    
    let rows = document.querySelectorAll('#AdminDisplay > div:not(:first-child)');

rows.forEach((element,i)=>{
    element.addEventListener('click',function(){
        let brandObject = AdminPanelArray[i];

        let Form= document.getElementById('inputForm');
        Form.innerHTML='';

        let form = document.createElement('form');
        form.className="flex flex-col gap-3 bg-white p-4 shadow rounded";

        let hiddenId = document.createElement('input');
        hiddenId.type='hidden';
        hiddenId.value=brandObject.id;

        let input = document.createElement('input');
        input.type='text';
        input.value=brandObject.Name;

        let button = document.createElement('button');
        button.innerHTML="Update";

        form.appendChild(hiddenId);
        form.appendChild(input);
        form.appendChild(button);

        Form.appendChild(form);
    });
});
}

async function displayAdminPanelShops(data){
    AdminPanelArray=data;
    let AdminPanelContainer = document.getElementById('AdminDisplay');
    AdminPanelContainer.innerHTML='';
    
    console.log(AdminPanelArray);
     const header = document.createElement('div');
    header.className = "grid grid-cols-9 bg-gray-800 text-white p-3 font-semibold sticky top-0 z-10";

    header.innerHTML = `
        <p>ID</p>
       
        <p>address</p>
         <p>starting_time</p>
          <p>ending_time</p>
          <p>image</p>
          <p>latitude</p>
          <p>longitude</p>
                <p>Delete</p>
                      <p>Update</p>
    `;
        AdminPanelContainer.appendChild(header);

    AdminPanelArray.forEach(p => {
    const row = document.createElement('div');

    row.className = "grid grid-cols-9 items-center p-3 hover:bg-gray-100";

    row.innerHTML = `
        <p>${p.id}</p>
          <p>${p.address}</p>
        <p>${p.starting_time}</p>
        <p>${p.ending_time}</p>
        <p>${p.image}</p>
          <p>${p.latitude}</p>
         <p>${p.longitude}</p>
        <button class='text-start'>Delete</button>
         <button class='text-start'>Update</button>
    `;

    AdminPanelContainer?.appendChild(row);
});
   
let rows = document.querySelectorAll('#AdminDisplay > div:not(:first-child)');

rows.forEach((element,i)=>{
    element.addEventListener('click',function(){
        let shop = AdminPanelArray[i];

        let Form= document.getElementById('inputForm');
        Form.innerHTML='';

        let form = document.createElement('form');

        let address = document.createElement('input');
        address.value=shop.address;

        let start = document.createElement('input');
        start.value=shop.starting_time;

        let end = document.createElement('input');
        end.value=shop.ending_time;

        let button = document.createElement('button');
        button.innerHTML="Update";

        form.appendChild(address);
        form.appendChild(start);
        form.appendChild(end);
        form.appendChild(button);

        Form.appendChild(form);
    });
});
}
async function displayAdminPanelMessages(data){
    AdminPanelArray = data;
    let AdminPanelContainer = document.getElementById('AdminDisplay');
    AdminPanelContainer.innerHTML = '';
    
    console.log(AdminPanelArray);

    const header = document.createElement('div');
    header.className = "grid grid-cols-6 bg-gray-800 text-white p-3 font-semibold sticky top-0 z-10";

    header.innerHTML = `
        <p>ID</p>
        <p>User</p>
        <p>Shop</p>
        <p>Message</p>
        <p>Created At</p>
        <p>Updated At</p>
    `;
    AdminPanelContainer.appendChild(header);

    AdminPanelArray.forEach(m => {
        const row = document.createElement('div');

        row.className = "grid grid-cols-6 items-center p-3 hover:bg-gray-100";
        row.dataset.messageId = m.id;
        row.dataset.userId = m.user_id;
        row.dataset.shopId = m.shop_id;

        row.innerHTML = `
            <p>${m.id}</p>
            <p>${m.user ? m.user.name : 'Unknown user'}</p>
            <p>${m.shop ? m.shop.address : 'Unknown shop'}</p>
            <p class="break-words">${m.message}</p>
            <p>${m.created_at}</p>
            <p>${m.updated_at}</p>
        `;

        AdminPanelContainer?.appendChild(row);
    });
} 
async function displayAdminPanelOrders(data){
    AdminPanelArray=data;
    let AdminPanelContainer = document.getElementById('AdminDisplay');
    AdminPanelContainer.innerHTML='';
    
    console.log(AdminPanelArray);
     const header = document.createElement('div');
    header.className = "grid grid-cols-9 bg-gray-800 text-white p-3 font-semibold sticky top-0 z-10";

    header.innerHTML = `
        <p>ID</p>
       
        <p>address</p>
         <p>location</p>
          <p>email</p>
          <p>totalPrice</p>
          <p>user_id</p>
          <p>updated_at</p>
                <p>Created</p>
                      <p>Delete</p>
                       <p>Update</p>
    `;
        AdminPanelContainer.appendChild(header);

    AdminPanelArray.forEach(p => {
    const row = document.createElement('div');

    row.className = "grid grid-cols-9 items-center p-3 hover:bg-gray-100";

    row.innerHTML = `
        <p>${p.id}</p>
          <p>${p.address}</p>
        <p>${p.location}</p>
        <p>${p.email}</p>
        <p>${p.totalPrice}</p>
          <p>${p.users.name}</p>
         <p>${p.users.email}</p>
        <button class='text-start'>Delete</button>
         <button class='text-start'>Update</button>
    `;

    AdminPanelContainer?.appendChild(row);
});
    

}


async function displayAdminPanelUsers(data){
    AdminPanelArray=data;
    let AdminPanelContainer = document.getElementById('AdminDisplay');
    AdminPanelContainer.innerHTML='';
    
    console.log(AdminPanelArray);
     const header = document.createElement('div');
    header.className = "grid grid-cols-8 bg-gray-800 text-white p-3 font-semibold sticky top-0 z-10";

    header.innerHTML = `
        <p>ID</p>
       
        <p>name</p>
         <p>email</p>
          <p>email_verified</p>
          <p>created</p>
          <p>updated</p>
                      <p>Delete</p>
                       <p>Update</p>
    `;
        AdminPanelContainer.appendChild(header);

    AdminPanelArray.forEach(p => {
    const row = document.createElement('div');

    row.className = "grid grid-cols-8 items-center p-3 hover:bg-gray-100";

    row.innerHTML = `
        <p>${p.id}</p>
          <p>${p.name}</p>
        <p>${p.email}</p>
        <p>${p.email_verified_at}</p>
          <p>${p.created_at}</p>
         <p>${p.updated_at}</p>
        <button class='text-start'>Delete</button>
         <button class='text-start'>Update</button>
    `;

    AdminPanelContainer?.appendChild(row);
});
    

}

let AdminOptionsObject={
    'option':1,
    'table':1,
}
let optionsAdmin = document.querySelectorAll('.optionButton');

let tablesAdmin = document.querySelectorAll('.tablesButton');

let LoadButton = document.getElementById('renderPanel');
tablesAdmin.forEach((e,i)=>{
    
    e.addEventListener('click',function(){
        AdminOptionsObject.table=this.dataset.tableId;
        console.log(AdminOptionsObject);
        if(this.dataset.tableId == AdminOptionsObject.table){
            AdminPanelSelectedArray=[];
            tablesAdmin.forEach(y=>{
                y.classList.remove('bg-gray-200');
            })
            this.classList.add('bg-gray-200')
            console.log(true);
            AjaxGeter('/admin',AdminOptionsObject);
        }
        else{
            console.log(this.classList);
            console.log(AdminOptionsObject.table);
            this.classList.remove('bg-gray-200');
        }
    })
   
})

optionsAdmin.forEach(e=>{
   e.addEventListener('click',function(){
            AdminOptionsObject.option=this.dataset.optionId;
            console.log(AdminOptionsObject);
            if(this.dataset.optionId == AdminOptionsObject.option){
            optionsAdmin.forEach(y=>{
                y.classList.remove('bg-gray-200');
            })
            this.classList.add('bg-gray-200')
            console.log(true);
            AjaxGeter('/admin',AdminOptionsObject);
            document.getElementById('inputForm').innerHTML='';
        }
        else{
            console.log(this.classList);
            console.log(AdminOptionsObject.table);
            this.classList.remove('bg-gray-200');
        }
    })
})


LoadButton?.addEventListener('click',function(){
    
    AjaxGeter('/admin',AdminOptionsObject);
})
const options={
        "1":'/products',
        "2":'/categories',
        "3":'/brands',
        "4":'/contact',
        "5":"/order",
        "6":"/users",
        
    }
let DeleteArray=[];
let selectedSneaker= [];
function Update(tableId){
    
    Object.keys(options).forEach(key=>{
                let url ="";
        if(tableId ==key){
            
        }
           console.log(url);
    })
    
}


function Delete(tableId){
    
    Object.keys(options).forEach(key=>{
                let url ="";
        if(tableId ==key){
            url= options[key];
        }
           console.log(url);
    })
 
}
function Add(tableId){
    
    Object.keys(options).forEach(key=>{
                let url ="";
        if(tableId ==key){
            url= options[key];
        }
           console.log(url);
    })
 
}

document.getElementById('AdminOptionButtonUpdate')?.addEventListener('click',function(){
    Update(AdminOptionsObject.table);
})
document.getElementById('AdminOptionButtonAdd')?.addEventListener('click',function(){
    Update(AdminOptionsObject.table);
})



    

