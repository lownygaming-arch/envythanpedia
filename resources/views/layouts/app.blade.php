<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'ENVYTHANPEDIA - Gaming Digital Store')</title>

    <meta
        name="description"
        content="ENVYTHANPEDIA - Your Digital Gaming Destination. Top up game favoritmu dengan mudah."
    >

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link
    href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap"
    rel="stylesheet"
>

    <link
        rel="stylesheet"
        href="{{ asset('css/style.css') }}"
    >

    <link
        rel="stylesheet"
        href="{{ asset('css/user-animations.css') }}"
    >

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/css/flag-icons.min.css"
    >

    @stack('styles')
</head>

<body>

    @yield('content')

    {{-- GLOBAL ANIMATIONS --}}
    <script src="{{ asset('js/user-animations.js') }}"></script>

    {{-- GAME CARD INTERACTION --}}
    <script src="{{ asset('js/game-card-interaction.js') }}"></script>

    {{-- PAGE-SPECIFIC SCRIPTS --}}
    @stack('scripts')

</body>
</html>
