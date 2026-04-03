@extends('home')

@section('content')

<div class="h-screen w-full relative">
    
    <h1 class="bebas-neue-regular text-6xl flex justify-center items-center m-9">Register</h1>
    <div class=" w-full   flex items-center justify-center relative z-20 p-5">
        <div class="card w-96  h-fit   m-3 ">
            <div class="card-body">
                <h2 class="card-title bebas-neue-regular">Create an Account</h2>
                <div class="card-actions justify-end">
                    <form method="POST" action={{ route('register') }}>
                        @csrf
                    <input type="text" required name="name" placeholder="Username" value="{{old('name')}}" class="input input-bordered w-full max-w-xs mb-2 border-b" />
                    <input type="email" required name="email" placeholder="Email" value="{{old('email')}}" class="input input-bordered w-full max-w-xs mb-2 border-b" />
                    <input type="password" required name="password" placeholder="Password" class="input input-bordered w-full max-w-xs mb-2 border-b" />
                    <input type="password" required name="password_confirmation" placeholder="Confirm Password" class="input input-bordered w-full max-w-xs mb-2 border-b" />
                      <input type="number" hidden required name="role_id" value="{{2}}" class="input input-bordered w-full max-w-xs mb-2 border-b" />
                    <button  class="btn btn-primary text-white p-1  bebas-neue-regular bg-black  m-2 hover:bg-white border-2 border-black hover:text-black">Register</button>
                    </form>
                </div>
                    <div class="card-actions justify-end">
                        <p>Already have an account? <a href="/login" class="text-blue-500 hover:underline">Login here</a></p>
                    </div>
                    <div class="card-actions justify-end">
                        <p>Or register with:</p>
                        <div class="flex gap-2 mt-2">
                            <button class="btn btn-outline btn-primary cursor-pointer"><i class="fa-brands fa-google"></i></button>
                            
                        </div>
            </div>
        </div>
    </div>
        
</div>
</div>
@endsection