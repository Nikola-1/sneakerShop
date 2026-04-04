@extends('home')

@section('content')
<div class="min-h-screen bg-gray-100 py-12">
    <div class="max-w-6xl mx-auto px-6">
        
        <div class="bg-white shadow-lg rounded-2xl overflow-hidden">
            <div class="grid grid-cols-1 lg:grid-cols-2">
                
                <div class="bg-gray-800 text-white flex flex-col justify-center items-center p-10">
                    <img src="{{ asset('assets/img/author.jpg') }}" 
                         alt="Author image" 
                         class="w-56 h-56 rounded-full object-cover border-4 border-white shadow-md">

                    <h1 class="text-4xl font-bold mt-6 bebas-neue-regular">About the Author</h1>
                    <p class="text-gray-300 mt-3 text-center max-w-md">
                        The creator behind SneakerShop, passionate about web development, clean design, 
                        and building modern e-commerce experiences.
                    </p>
                </div>

                <div class="p-10 flex flex-col justify-center">
                    <h2 class="text-3xl font-semibold text-gray-800 mb-6">Hello, I'm Nikola</h2>

                    <p class="text-gray-600 text-lg leading-8 mb-5">
                        I am a web developer and the author of SneakerShop, a project created with the goal of combining
                        functionality, modern design, and a smooth user experience in one complete e-commerce application.
                    </p>

                    <p class="text-gray-600 text-lg leading-8 mb-5">
                        This project was built using Laravel, Blade, JavaScript, Tailwind CSS, and MySQL. Through SneakerShop,
                        I wanted to showcase my knowledge in backend and frontend development, database design, authentication,
                        product filtering, cart functionality, and admin panel management.
                    </p>

                    <p class="text-gray-600 text-lg leading-8 mb-5">
                        I enjoy creating applications that are both practical and visually appealing. My focus is on writing
                        structured code, solving real development problems, and continuously improving my skills through projects
                        like this one.
                    </p>

                    

                    <div class="mt-8">
                        <a href="{{ asset('/assets/sneakershop-documentation.docx') }}" 
   download
   class="inline-block bg-gray-800 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition">
    Documentation
</a>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>
@endsection