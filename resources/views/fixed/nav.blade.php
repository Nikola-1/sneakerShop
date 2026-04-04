
<nav class="bg-gray-600 relative">
    <div class=" p-3 w-full text-md text-white flex items-center justify-between relative z-20">
        <div class="flex items-center justify-between px-5 w-full">
        <div class="flex items-center justify-start">
    <img src="/assets/img/Logo.png" alt="SneakerShop Logo" class="h-20 w-20">
    <a href="/" ><p class="bebas-neue-regular text-2xl">SneakerShop</p></a>
    </div>
    <div class="md:flex hidden ">
    <a href="/" class="ml-10 hover:text-gray-300">Home</a>
    <a href="/contact" class="ml-10 hover:text-gray-300">Contact</a>
    <a href="/products" class="ml-10 hover:text-gray-300">Shop</a>
     @if($user == null)<a href="/login" class="ml-10 hover:text-gray-300">Login</a> @endif
       @if($user == null)<a href="/register" class="ml-10 hover:text-gray-300">Register</a>@endif
     <a href="/cart" class="ml-10 hover:text-gray-300"><i class="fa-solid fa-cart-shopping w-5 h-5 "></i></a>
     @if($user != null)<a href="/user" id="userIcon" class="ml-10 hover:text-gray-300" data-User-Id={{$user->id}}>{{$user->name;}}<i class="fa-solid fa-user w-5 h-5 "></i></a>@endif
     @if($user != null)
     @if($user->role_id==1)<a href="/admin" id="userIcon" class="ml-10 hover:text-gray-300" data-User-Id={{$user->id}}>Admin panel</a>@endif
     @endif
      @if($user != null)
       <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="ml-10 hover:text-gray-300">Log out</a>
       <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf <!-- Blade directive for CSRF token -->
</form>
        @endif
    </div>
    <div class="md:hidden">  
    <button class=" text-white focus:outline-none" id="mobile-menu-button">
        <i class="fa-solid fa-bars w-5 h-5"></i>
    </button>
    </div>
    </div>
    </div>
    
</nav>
<div id="mobile-menu" class="hidden bebas-neue-regular text-md bg-gray-600 text-white flex flex-col p-4 space-y-3 md:hidden">
    <a href="/" class="hover:text-gray-300">Home</a>
    <a href="/contact" class="hover:text-gray-300">Contact</a>
    <a href="/products" class="hover:text-gray-300">Shop</a>

    @if($user == null)
        <a href="/login" class="hover:text-gray-300">Login</a>
        <a href="/register" class="hover:text-gray-300">Register</a>
    @endif

    <a href="/cart" class="hover:text-gray-300">Cart <i class="fa-solid fa-cart-shopping w-5 h-5 "></i></a>

    @if($user != null)
        <a href="/user" class="hover:text-gray-300">{{$user->name}} <i class="fa-solid fa-user w-5 h-5 "></i></a>
    @endif
    @if($user != null)
    @if($user->role_id == 1)
        <a href="/user" class="hover:text-gray-300">{{$user->name}} <i class="fa-solid fa-user w-5 h-5 "></i></a>
    
    @endif
    @endif
</div>