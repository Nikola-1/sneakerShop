
<?php $user =auth()->user() ?>
<!DOCTYPE html>
<html lang="en">
<head >
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite('resources/css/app.css')
    @vite('resources/js/app.ts')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SneakerShop</title>
</head>
<body >
    @include('fixed.nav')
    
    @yield('content')
    @include('fixed.footer')
    <div id="toast" class="hidden fixed top-5 right-5 bg-red-500 text-white px-4 py-2 rounded shadow">
        
</div>
<div id="AdminMessage" class="fixed right-10 top-2 translate-y-1/2 z-10 p-3 bebas-neue-regular text-2xl"></div>
</body>
</html>