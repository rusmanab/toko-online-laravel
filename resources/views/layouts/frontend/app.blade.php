<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Home')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="css-1dbjc4n">
        @include('layouts.frontend.header')

        <main>
            @yield('content')
        </main>

        @include('layouts.frontend.footer')

    </div>
    

</body>
</html>