
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin') | ShopVibe</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/shopvibe.css') }}">
</head>

<body class="admin-body" data-page="@yield('page', 'admin')">

    <div class="admin-layout">

        @include('components.admin-sidebar')

        <main class="admin-main">
            @yield('content')
        </main>

    </div>

    <script src="{{ asset('js/shopvibe.js') }}"></script>
</body>
</html>
