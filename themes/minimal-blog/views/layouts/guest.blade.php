<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet">
    @themeVite(['themes/minimal-blog/assets/css/app.css', 'themes/minimal-blog/assets/js/app.js'])
</head>
<body class="h-full bg-gray-50 antialiased" x-data>

<div class="min-h-screen flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-sm">
        <a href="{{ url('/') }}" class="flex justify-center mb-8">
            <span class="text-xl font-bold text-gray-900">{{ config('app.name') }}</span>
        </a>
        {{ $slot }}
    </div>
</div>

</body>
</html>
