@extends('home')

@section('content')

<div class="flex justify-between  w-full h-screen">
<div class="sideBar w-2/12 flex flex-col justify-start items-start border-r bg-gray-100">
    <ul class="h-full w-full flex flex-col justify-start items-start bebas-neue-regular">
        <li class="tablesButton p-3 hover:bg-gray-200 w-full cursor-pointer group/item transition-all duration-75" data-table-Id=1><p class="group-hover/item:translate-x-4 transition-all duration-75">Sneakers</p></li>
               <li class=" tablesButton p-3 hover:bg-gray-200 w-full cursor-pointer group/item transition-all duration-75" data-table-Id=2><p class="group-hover/item:translate-x-4 transition-all duration-75">Categories</p></li>
                <li class=" tablesButton p-3 hover:bg-gray-200 w-full cursor-pointer group/item transition-all duration-75" data-table-Id=3><p class="group-hover/item:translate-x-4 transition-all duration-75">Brands</p></li>
                <li class=" tablesButton p-3 hover:bg-gray-200 w-full cursor-pointer group/item transition-all duration-75" data-table-Id=4><p class="group-hover/item:translate-x-4 transition-all duration-75">Shops</p></li>
        <li class=" tablesButton p-3 hover:bg-gray-200 w-full cursor-pointer group/item transition-all duration-75" data-table-Id=5><p class="group-hover/item:translate-x-4 transition-all duration-75">Orders</p></li>
             <li class=" tablesButton p-3 hover:bg-gray-200 w-full cursor-pointer group/item transition-all duration-75" data-table-Id=6><p class="group-hover/item:translate-x-4 transition-all duration-75">Users</p></li>
              <li class=" tablesButton p-3 hover:bg-gray-200 w-full cursor-pointer group/item transition-all duration-75" data-table-Id=7><p class="group-hover/item:translate-x-4 transition-all duration-75">Messages</p></li>
    </ul>
</div>
<div class="flex flex-col w-full h-full">
<div class="graphic w-full h-8/12   overflow-y-scroll  flex flex-col items-start justify-start ">
   <div class="graphic w-[120%] h-full  overflow-y-scroll items-center justify-center " id="AdminDisplay"></div>
    
</div>
 <div class="graphic-options w-full h-4/12  flex flex-col items-start justify-start">
    <div class="flex items-start w-full justify-start h-3/12 bebas-neue-regular">
        <p class="optionButton p-3 hover:bg-gray-200  " data-option-Id=1>Graphic-orders</p>
        <p class="optionButton p-3 hover:bg-gray-200  " id="AdminOptionButtonAdd" data-option-Id=2>ADD</p>
        <p class="optionButton p-3 hover:bg-gray-200  " id="AdminOptionButtonUpdate" data-option-Id=3>Update</p>
        <p class="optionButton p-3 hover:bg-gray-200  " data-option-Id=4 id="AdminOptionButtonUpdate">Delete</p>
        
    </div>
     <div id="inputForm" class="overflow-y-scroll w-full"></div>
</div>

</div>
</div>

</div>
@endsection