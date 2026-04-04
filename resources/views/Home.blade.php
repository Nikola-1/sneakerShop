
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
    <title>Document</title>
</head>
<body >
    @include('fixed.nav')
    
    @yield('content')
    @include('fixed.footer')
    <div id="toast" class="hidden fixed top-5 right-5 bg-red-500 text-white px-4 py-2 rounded shadow">
</div>
</body>
</html>