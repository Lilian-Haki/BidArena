<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>{{ $title ?? 'Bid Hub' }}</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    @livewireStyles
</head>
<body class="flex flex-col min-h-screen">
    <!-- <livewire:components.header />   -->
    <main class="flex-1">
        {{ $slot }}
    </main>
    <!-- <livewire:components.footer /> -->

    @livewireScripts
</body>
</html>