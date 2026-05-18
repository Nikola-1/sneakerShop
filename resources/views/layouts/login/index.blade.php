@extends('home')

@section('content')

<div class="h-screen w-full relative">
    <h1 class="bebas-neue-regular text-6xl flex justify-center items-center m-9">Login</h1>
    <div class=" w-full  flex items-center justify-center relative z-20 p-5">
        <div class="card w-96  h-fit   m-3 ">
            <div class="card-body">
                <h2 class="card-title bebas-neue-regular">Login</h2>
                <div class="card-actions justify-end">
                    <form action="{{ route('login') }}" method="POST">
                        @csrf
                        <input type="email" name="email" placeholder="email" class="input input-bordered w-full max-w-xs mb-2" />
                        @error('email')
    <p class="text-red-500">{{ $message }}</p>
@enderror
                        <input type="password" name="password" placeholder="Password" class="input input-bordered w-full max-w-xs mb-2" />
                         <div class="flex items-center gap-2">
                        <input 
                            type="checkbox" 
                            name="remember" 
                            id="remember"
                            class="checkbox checkbox-sm"
                        />
                        <label for="remember" class="text-sm cursor-pointer">
                            Remember me
                        </label>
                    </div>
                        <button class="btn btn-primary text-white p-1  bebas-neue-regular bg-black  m-2 hover:bg-white border-2 border-black hover:text-black">Login</button>
                    </form>
                </div>
                    <div class="card-actions justify-end">
                        <p>Don't have an account? <a href="/register" class="text-blue-500 hover:underline">Register here</a></p>
                    </div>
            </div>
        </div>
        
    </div>
        
</div>

@endsection