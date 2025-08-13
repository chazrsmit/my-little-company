<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>My Little Company</title>
</head>
<body>
    {{-- Navbar --}}
    @include('layouts.partials.navback')
    {{-- Contenu spécifique de chaque page --}}
    <main>
        <section class="container-fluid">
            @yield('content')
        </section>
    </main>
    {{-- Footer --}}
    @include('layouts.partials.footer')
</body>
</html>