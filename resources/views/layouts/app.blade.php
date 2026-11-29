<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('titre') | CinéForAll</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">
  <link href="{{ asset('css/apple.css') }}" rel="stylesheet">
  <link href="{{ asset('css/cineforall.css') }}" rel="stylesheet">
</head>
<body class="flex min-h-screen flex-col bg-fond font-sans text-[1.0625rem] leading-normal text-texte">
  <a href="#contenu" class="sr-only z-60 rounded-full bg-white px-4 py-2 focus:not-sr-only focus:fixed focus:top-2 focus:left-2">Aller au contenu</a>

  @include('partials.en-tete')

  <main class="flex-1" id="contenu">
    @yield('contenu')
  </main>

  @include('partials.pied')
</body>
</html>
