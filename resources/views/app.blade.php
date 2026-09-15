<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Paróquia Senhor Bom Jesus — Diocese de Montenegro. Agenda, pastorais, notícias e horários de missa.">
        <meta name="theme-color" content="#01204c">
        <meta property="og:title" content="Paróquia Senhor Bom Jesus">
        <meta property="og:description" content="Uma comunidade de fé, esperança e caridade.">
        <meta property="og:type" content="website">
        <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%2301204c'/%3E%3Cpath d='M36 10h-8v16H12v8h16v20h8V34h16v-8H36z' fill='white'/%3E%3C/svg%3E">

        <title inertia>{{ config('app.name', 'Paróquia Senhor Bom Jesus') }}</title>

        @routes
        @vite(['resources/js/app.js', "resources/js/Pages/{$page['component']}.vue"])
        @inertiaHead
    </head>
    <body class="font-sans antialiased">
        @inertia
    </body>
</html>
