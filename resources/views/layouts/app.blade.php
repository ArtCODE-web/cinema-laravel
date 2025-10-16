<!DOCTYPE html>
<html lang="en" class="hide-scroll">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Document')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@100..900&display=swap" 
    rel="stylesheet">

    <!-- Styles -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap-grid.css') }}">
    <link rel="stylesheet" href="{{ asset('css/reset.css') }}">
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/libs/swiper.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/media.css') }}">
</head>

<body class="hide-scroll bg-image">
    <div class="container --empty-px-container h-full bg-white">
        <div class="content-page">
            @include('components.poster') @include('components.header') 
            <main class="main">
                @yield('content') @include('components.footer')
            </main> 
        </div>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('js/libs/jquery.min.js') }}"></script>
    <script src="{{ asset('js/libs/swiper.js') }}"></script>
    
    <script src="{{ asset('js/libs/popper.min.js') }}"></script>
    <script src="{{ asset('js/libs/rellax.min.js') }}"></script>
    <script src="{{ asset('js/libs/tippy-bundle.umd.js') }}"></script>
    <script src="{{ asset('js/scripts.js') }}"></script>
</body>
</html>
