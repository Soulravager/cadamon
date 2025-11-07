<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
       <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
    />

    <title>{{ $title ?? 'Cardamom Auction' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex flex-col min-h-screen w-screen bg-white overflow-x-hidden">

    @php
        $hideHeaderFooter = request()->is('login') || request()->is('register');
    @endphp

    @unless($hideHeaderFooter)
        @include('components.base.header')
    @endunless

    <main class="flex-1">
        @yield('content')
    </main>

    @unless($hideHeaderFooter)
        @include('components.base.footer')
    @endunless

</body>
</html>
