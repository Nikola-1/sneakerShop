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
            }
            else if (typeof value === 'object' && value !== null) {
                url.searchParams.append(key, JSON.stringify(value));
            } 
            else if (value !== undefined && value !== null && value !== '') {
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
        const btnFilter = document.getElementById('toggleCategories');
const section = document.getElementById('categoriesSection');

btnFilter.addEventListener('click', () => {
    section.classList.toggle('-translate-x-full');
});

document.getElementById('closeFilters').addEventListener('click', () => {
    section.classList.add('-translate-x-full');
});
document.getElementById('RenderButton')?.addEventListener('click',function(){
        state.page=1;
        fetchProducts();
        section.classList.add('-translate-x-full');
});
    state.page = data.current_page; 
    renderProducts(data.data);
    renderPagination(data.last_page, data.current_page);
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
            console.log(data.data);
            generateTable(data.data);
            
             return data.data;
        }
        return data.data;
    }
    catch(error){
        console.log(error);
        
    }
     
  
}
////
////////
/////////
//////////////

const btn = document.getElementById('mobile-menu-button');
const menu = document.getElementById('mobile-menu');
//////
/////

btn.addEventListener('click', () => {
    menu.classList.toggle('hidden');
});


/////
const AjaxPoster = async (baseUrl: string, params: Record<string, any> = {},method:string) => {
    const url = new URL(window.location.origin + baseUrl);

    try {
        const hasFile = Object.values(params).some(value => value instanceof File);

        let body: BodyInit;
        let headers: Record<string, string> = {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': (document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement)?.content || '',
            'X-Requested-With': 'XMLHttpRequest',
        };
            if(params instanceof FormData){
                body = params;
            }
            else {

            
        if (hasFile) {
            const formData = new FormData();

            Object.keys(params).forEach(key => {
                const value = params[key];

                if (Array.isArray(value)) {
                    value.forEach(item => formData.append(`${key}[]`, item));
                } else {
                    formData.append(key, value);
                }
            });

            body = formData;
        } else {
            headers['Content-Type'] = 'application/json';
            body = JSON.stringify(params);
        }
        }
        const response = await fetch(url.toString(), {
            method: method,
            headers,
            body
        });

        if (!response.ok) {
            throw new Error(`HTTP error! Status: ${response.status}`);
        }

        const data = await response.json();
        
        showMessage(data.message,'message');

        return data;

    } catch (error) {
        console.error('AjaxPoster error:', error);
        
        showMessage(error,'error');
        throw error;
    }
};


//////////////
//////


var ProductsArray = [];
let message = "";

let UserId=document.getElementById('userIcon')?.dataset.userId;

console.log(UserId);

var SearchParam= "";

let pageAmount = Math.ceil(ProductsArray.length/6);

let messageProduct= "";
function showMessage(message:string,type:string){
    let container= document.getElementById('AdminMessage');
    container.innerHTML=message;
    if(type == 'message'){
        container?.classList.add('bg-green-200');
    setTimeout(() => {
        container.innerHTML="";
 container?.classList.remove('bg-green-200');
    }, 3000);
    }
    else if(type=="error"){
        container?.classList.add('bg-red-200');
    setTimeout(() => {
        container.innerHTML="";
        container?.classList.remove('bg-red-200');
    }, 3000);
    }
    console.log(container);
}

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
    const savedPage = localStorage.getItem("pagination");
state.page = savedPage ? parseInt(savedPage) : 1;
    let ObjParams = new URLSearchParams(window.location.search);
    console.log(ObjParams.get('categories'));
    const cat = ObjParams.get('categories');
if (cat) {
    state.categories = [parseInt(cat)];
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








var Categories = document.getElementsByClassName('categories');
var Brands = document.getElementsByClassName('brands');

for(let i =0; i<Categories.length;i++){
        Categories[i]?.addEventListener('change',function(){
            state.categories = Array.from(document.querySelectorAll('.categories:checked'))
    .map(cb => parseInt(cb.value));
            
            console.log(typeof(Checked));
            
        })
}

for(let i =0; i<Brands.length;i++){
        Brands[i]?.addEventListener('change',function(){
            state.brands = Array.from(document.querySelectorAll('.brands:checked')).map(br=>br.value);
            
            console.log(Array.isArray(state.brands));
            
        })
}

function renderPagination(pageNumber:number, currentPage:number){
let string = "<div class='flex'>"

for( let i =1; i<= pageNumber;i++){
   if(currentPage != i){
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
    
        e.addEventListener('click', function () {
    const page = parseInt(this.dataset.page);
    state.page = page;
    localStorage.setItem("pagination", JSON.stringify(page));
    fetchProducts();
});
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
        AjaxPoster('/contact',messageObj,'POST');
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
                    showMessage(`${existingProduct.Name}Added to Cart`,'message');
                } else {
                    let newProduct = { ...product };
                    newProduct.size = selectedSize;
                    newProduct.amount = 1;
                    newProduct.cartId = cart.length + 1;
                    cart.push(newProduct);
                    showMessage(`${newProduct.Name}Added to Cart`,'message');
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
        showMessage('choose Size first','error');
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
    showMessage('Added Succssesfully','message');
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
ShowForm();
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
    
   
});

document.getElementById('sneakersCart')?.addEventListener('click', async function(e){

        let btn = e.target.closest('.removeBtn');
        if(!btn) return;
           
        let object = {
            id: parseInt(btn.dataset.cartId)
        }
        let product ={};
        
        
        let newCart = [];
        for(let i =0; i<productForCart?.length; i++){
            if(productForCart[i]?.cartId != object.id){
                 newCart.push(productForCart[i]);
                
            }
            else{
                product=productForCart[i];
            }
        }
        localStorage.setItem('cart',JSON.stringify(newCart));
        productForCart=JSON.parse(localStorage.getItem('cart') || '[]')
        showMessage(`${product.Name} is removed from cart Successfully`,'message');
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
    let totalPrice=document.getElementById('totalPrice')
    if(getCart().length != 0){
        totalPrice?.classList.remove('hidden');
    
    let totalSum=0;
    console.log(productForCart);
    for(let i =0;i< productForCart.length;i++){
        totalSum+=parseInt(productForCart[i].price.price*productForCart[i].amount);
    }
    console.log(totalSum);
    CartTotalSum=totalSum;
    
let h3 = document.createElement('h3');

    totalPrice.innerHTML=CartTotalSum;
    }
    else{
        CartTotalSum=0;
        totalPrice?.classList.add('hidden');
    }
}
function ShowForm(){
if(getCart().length == 0){
    
    document.getElementById('CartForm')?.classList.add('hidden');
}
else{
    document.getElementById('CartForm')?.classList.remove('hidden');
}
}

document.getElementById('sendData')?.addEventListener('click',function(){
    let location = document.getElementById('location');
    let address = document.getElementById('address');
    let email = document.getElementById('email');
    let error = 0;
    console.log(email);
    let dataObj = {
        UserId:parseInt(this.dataset.userId),
        location:location?.value,
        address:address?.value,
        email:email?.value,
        totalPrice:CartTotalSum,
        productsFromCart:productForCart,
        
    };
    Object.keys(dataObj).forEach(key=>{
       
            if(dataObj[key] == ""){
                 console.log(key);
                    error =1;
                    message=key+" must be fulfilled";
                    showMessage(message,'error');
            }
    })
            if(error != 1){
                    AjaxPoster("/cart",dataObj,'POST');
            deleteLocalStorageCart();
            window.location.href = window.location.origin+"/user";
            }
            

    
})
var AdminPanelArray=[];















let configObj = {
    7:{
        "message":"string",
        "user_id":"number",
        "shop_id":"number",
        "updated_at":"",
           "created_at":""
    },
    6:{
        "id":"number",
        "name":"string",
          "email":"string",
          "email_verified_at":"date",
          "password":"password"
          
    },
    5:{
        "id":"number",
        "address":"string",
        "location":"string",
         "email":"string",
          "totalPrice":"number",
           "user_id":"string",
           "updated_at":"",
           "created_at":""

    },
    4:{
        "id":"number",
        "address":"string",
         "starting_time":"time",
          "ending_time":"time",
           "image":"string",
            
    },
    3:{
        "id":"number",
        "Name":"string",
    },
    2:{
        "id":"number",
        "Name":"string",
        "image":"file",
    },
    1:{
        "id":"number",
        "Name":"string",
        "image":"file",
        "brand_id":"brand",
        "price_id":"price",
        "category_id":"category",

    }
}
let AdminOptionsObject={
    'option':1,
    'table':1,
    'config':configObj[1],
}
if(window.location.pathname=='/admin'){
window.onload = () => {
    
    
         AjaxGeter('/admin',AdminOptionsObject);
    
   
}
}
let optionsAdmin = document.querySelectorAll('.optionButton');

let tablesAdmin = document.querySelectorAll('.tablesButton');

let LoadButton = document.getElementById('renderPanel');
tablesAdmin.forEach((e) => {
    e.addEventListener('click', async function () {
        AdminOptionsObject.table = this.dataset.tableId;
        AdminOptionsObject.config = configObj[this.dataset.tableId];

        tablesAdmin.forEach(y => y.classList.remove('bg-gray-200'));
        this.classList.add('bg-gray-200');

        const data = await AjaxGeter('/admin', AdminOptionsObject);

        
            generateTable(data); 
        

       
           if (AdminOptionsObject.option == 2) {
            generateInputs("Add");
        }
         if (AdminOptionsObject.option == 3) {
            console.log(AdminOptionsObject);
            generateInputs("Update");
        }
        if (AdminOptionsObject.option == 4) {
            
        }
        
    });
});
const options={
        "1":'/admin',
        "2":'/admin',
        "3":'/admin',
        "4":'/admin',
        "5":"/admin",
        "6":"/admin",
        
    }
let selectedRow= {};
function generateTable(data: Record<string, any>[]) {
    
    const container = document.getElementById('AdminDisplay');
    if (!container) return;

    container.innerHTML = '';

    if (!data || data.length === 0) {
        container.innerHTML = `<p class="p-4 text-gray-600">No data found for this table.</p>`;
        return;
    }

    const tableWrapper = document.createElement('div');
    tableWrapper.className = 'overflow-x-auto';

    const table = document.createElement('table');
    table.className = 'min-w-full border border-gray-300 bg-white shadow-md rounded-lg overflow-hidden';

    const thead = document.createElement('thead');
    thead.className = 'bg-gray-200';

    const headerRow = document.createElement('tr');

    
    const columns = Object.keys(AdminOptionsObject.config).filter(
        key => AdminOptionsObject.config[key] !== ''
    );

   
    if (!columns.includes('id')) {
        columns.unshift('id');
    }
    console.log(columns);
    columns.forEach(column => {
        if(column != "id"){

        
        const th = document.createElement('th');
        th.className = 'px-4 py-3 text-left border-b font-semibold';
        th.innerText = column;
        headerRow.appendChild(th);}
    });
    
    // dodatna kolona za akcije
    const actionsTh = document.createElement('th');
    actionsTh.className = 'px-4 py-3 text-left border-b font-semibold';
    actionsTh.innerText = 'Actions';
    headerRow.appendChild(actionsTh);

    thead.appendChild(headerRow);
    table.appendChild(thead);

    const tbody = document.createElement('tbody');

    data.forEach(row => {
        console.log(row);
        const tr = document.createElement('tr');
        tr.className = 'hover:bg-gray-50 cursor-pointer';
        tr.dataset.sneakerId=row['id'];
        tr.dataset.categoryId=row['sneaker_category'];
        tr.dataset.brandId=row['sneaker_brand'];
        
        columns.forEach(column => {
            if(column != 'id'){
            const td = document.createElement('td');
            td.className = 'px-4 py-3 border-b';

            const value = row[column];
                
            if (column === 'image' && value) {
                const img = document.createElement('img');
                img.src = `/assets/img/${value}`;
                img.alt = column;
                img.className = 'w-16 h-16  rounded';
                td.appendChild(img);
            } 
            else if (typeof value === 'object' && value !== null ) {
                td.innerText = JSON.stringify(value);
            } 
            else {
                td.innerText = value ?? '';
            }
            
            tr.appendChild(td);}
        });

        const actionsTd = document.createElement('td');
        actionsTd.className = 'px-4 py-3 border-b';

        

        const deleteBtn = document.createElement('button');
        deleteBtn.innerText = 'Delete';
        deleteBtn.className = 'bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600';
        deleteBtn.dataset.id = row.id;

        deleteBtn.addEventListener('click', async () => {
    try {
        await AjaxPoster('/admin', {
            id: row.id,
            table: AdminOptionsObject.table
        }, 'DELETE');

        const data = await AjaxGeter('/admin', AdminOptionsObject);
        generateTable(data);

    } catch (error) {
        console.log(error);
    }
});

        
        actionsTd.appendChild(deleteBtn);
        tr.appendChild(actionsTd);
        tr.addEventListener('click',function(){
            selectedRow=row;
            console.log(selectedRow);
            let tableRows=document.querySelectorAll('tr');
            tableRows.forEach((element,i) => {
                
                if(AdminOptionsObject.option==3){
                    if(tableRows[i]?.dataset.sneakerId==selectedRow.id){
                        tableRows[i].classList.add('bg-blue-200');
                        tableRows[i].classList.remove('hover:bg-gray-50');
                           
                             generateInputs('Update');
                       
                       
                    }
                    else{
                        tableRows[i].classList.remove('bg-blue-200');
                    }
                     }
            });
        })
        tbody.appendChild(tr);
    });

    table.appendChild(tbody);
    tableWrapper.appendChild(table);
    container.appendChild(tableWrapper);
}
async function generateInputs(mode:string){
    
    let container = document.getElementById('inputForm');
    container.innerHTML="";
    let brands = await AjaxGeter('/brands',{}); 
 let categories = await AjaxGeter('/category',{}); 
    let form=document.createElement('form');
    form.action=options[AdminOptionsObject.table];
    form.method='POST';
    form.enctype="multipart/form-data";
    Object.keys(AdminOptionsObject.config).forEach(key=>{
        if(AdminOptionsObject.config[key] != ""){
            let input = document.createElement('input');
            input.placeholder=key;
        if(AdminOptionsObject.config[key] == "number"){
            input.type='number';
            
        }
        else if(AdminOptionsObject.config[key] == "string" ){
            input.type="text";
        }
        else if(AdminOptionsObject.config[key] == "file" ){
            input.type="file";
        }
        else if(AdminOptionsObject.config[key] == "date"){
            input.type="date";
        }
        else if(AdminOptionsObject.config[key] == "password"){
            input.type="password";
        }
        else if(AdminOptionsObject.config[key] == "time"){
            input.type="time";
          
        }
        else if(AdminOptionsObject.config[key] == "brand"){
           input = document.createElement('select')
            let placeholder = document.createElement('option');
            placeholder.innerHTML='Choose brand'
            input.appendChild(placeholder);
            
            console.log(brands);
            brands.forEach(brand => {
                let brandOption= document.createElement('option');
                brandOption.value=brand.id;
                brandOption.innerHTML=brand.Name;
                input.appendChild(brandOption);
            });
            
            
        }
        else if(AdminOptionsObject.config[key] == "category"){
           input = document.createElement('select')
            let placeholder = document.createElement('option');
            placeholder.innerHTML='Choose category'
            input.appendChild(placeholder);
            
            console.log(brands);
            categories.forEach(category => {
                let categoryOption= document.createElement('option');
                categoryOption.value=category.id;
                categoryOption.innerHTML=category.Name;
                input.appendChild(categoryOption);
            });
            
            
        }
        else if(AdminOptionsObject.config[key] == "price"){
            input.type="number";
           input.placeholder="price";
            
        }
        if(key == "id"){
            input.hidden=true;
            
        }
        
           
           input.name=key;
           if(mode == "Update"){
            Object.keys(selectedRow).forEach(keySelected=>{
                if(keySelected == key){
                    if(input.type!='file'){
                        input.value=selectedRow[keySelected];
                    }
                    
                }
            })
            
        }
         
        form.appendChild(input);
        }
        
        
    })
    if(mode == "Update"){
            let updateInfo = document.createElement('input');
            updateInfo.name='Update';
            updateInfo.hidden=true;
            updateInfo.value='Update';
             form.appendChild(updateInfo);
        }
    let button = document.createElement('input');
    button.type='submit';
    button.value='Add';
    button.innerText='Add';
    button.className='p-3 bg-gray-200 roundend-md m-2 '
   
    form.appendChild(button);
    button.addEventListener('click',function(){
        console.log('pera');
    })
    

    const csrf = document.createElement("input");
csrf.type = "hidden";
csrf.name = "_token";
csrf.value = (document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement).content;

form.appendChild(csrf);
form.addEventListener('submit', async function (e) {
        e.preventDefault();

        try {
            const formData = new FormData(form);

            formData.append('table', String(AdminOptionsObject.table));
            formData.append('option', String(AdminOptionsObject.option));
            formData.append('config', JSON.stringify(AdminOptionsObject.config));
            console.log(formData);
            if(mode == 'Update'){
                formData.append('_method', 'PUT');
                const result = await AjaxPoster(options[AdminOptionsObject.table], formData,'POST');
                console.log(formData);
            }
            else if(mode == 'Add'){
                const result = await AjaxPoster(options[AdminOptionsObject.table], formData,'POST');
                   console.log(formData);
            }
            
           

            const data = await AjaxGeter('/admin', AdminOptionsObject);
            generateTable(data);

            form.reset();
        } catch (error) {
            console.error(error);
        }
    });
    container?.appendChild(form);
}
optionsAdmin.forEach(e => {
    e.addEventListener('click', async function () {
        AdminOptionsObject.option = this.dataset.optionId;

        optionsAdmin.forEach(y => y.classList.remove('bg-gray-200'));
        this.classList.add('bg-gray-200');

        document.getElementById('inputForm')!.innerHTML = '';

        const data = await AjaxGeter('/admin', AdminOptionsObject);
        
        
            generateTable(data); 
        

        if (AdminOptionsObject.option == 2) {
            generateInputs("Add");
        }
         if (AdminOptionsObject.option == 3) {
            console.log(selectedRow);
            generateInputs("Update");
        }
        if (AdminOptionsObject.option == 4) {
            
        }
    });
});


LoadButton?.addEventListener('click',function(){
    
    AjaxGeter('/admin',AdminOptionsObject);
})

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





document.getElementById('AdminOptionButtonUpdate')?.addEventListener('click',function(){
    Update(AdminOptionsObject.table);
})
document.getElementById('AdminOptionButtonAdd')?.addEventListener('click',function(){
    Update(AdminOptionsObject.table);
})



