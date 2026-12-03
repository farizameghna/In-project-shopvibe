
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'ShopVibe') | Freshness Delivered</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/shopvibe.css') }}">
</head>
<body data-page="@yield('page', 'general')">

    @include('components.store-header')

    <main>
        @yield('content')
    </main>

    @include('components.store-footer')

    <script src="{{ asset('js/shopvibe.js') }}"></script>
    
@yield('scripts')

</body>
</html>
