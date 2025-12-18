<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{{ isset($title) ? $title : "Motown Avenue" }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Abril+Fatface&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">


    <link rel="icon"type="image/png" href="{{ Vite::asset('resources/images/micro.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">

{{-- Ici on inclut le header (si tu as un composant x-header) --}}
<x-header/>

<main>
    {{-- C'est ici que le contenu des autres pages va s'insérer --}}
    @yield('contenu')
</main>

{{-- Ici on inclut le footer (si tu as un composant x-footer) --}}
<x-footer/>

</body>
</html>