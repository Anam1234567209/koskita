<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KostFinder')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

@if (!Route::is('masuk', 'daftar', 'daftarOwner', 'owner.setup'))
    @include('components.public.navbar')
@endif

<body>
    <main class="px-6 sm:px-6 lg:px-8 py-6">
        <div class="max-w-7xl mx-auto">
            @yield('content')
            @if (!Route::is('cara-kerja', 'masuk', 'daftar', 'daftarOwner', 'owner.setup'))
                @include('components.public.cta')
            @endif
        </div>
    </main>


    @include('components.public.footer')
</body>

</html>
{{-- 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100">

    @include('components.navbar')

    <main class="p-6">
        @yield('content')
    </main>

</body>
</html> --}}
