<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Owner - KostFinder')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    @include('components.owner.navbar')

    <main class="px-6 sm:px-6 lg:px-8 py-6">
        <div class="max-w-7xl mx-auto">
            @yield('content')
        </div>
    </main>

    @include('components.public.footer')
</body>

</html>
