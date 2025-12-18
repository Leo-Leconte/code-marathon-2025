<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>404 — Page introuvable</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Boxicons --}}
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

    @vite(["resources/css/normalize.css", "resources/css/app.css", "resources/js/app.js"])
</head>
<body>

<main class="page-404">
    <div class="contenu-404">
        <span class="code-404">404</span>

        <p class="texte-404">
            Mince, on dirait que vous vous êtes trompé de tonalité…
        </p>

        <div class="icone-404">
            <i class='bx bx-music'></i>
        </div>

        <a href="{{ route('accueil') }}" class="btn-retour-404">
            ← Retour à l’accueil
        </a>
    </div>
</main>

</body>
</html>
