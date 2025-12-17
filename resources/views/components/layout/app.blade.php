<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{{ isset($title) ? $title : "Marathon du Web" }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="ressources/css/style.css">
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