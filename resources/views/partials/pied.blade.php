<footer class="mt-20 border-t border-black/10">
  <div class="mx-auto flex max-w-[1200px] flex-wrap items-center justify-between gap-x-6 gap-y-2 px-4 py-6 text-[0.8125rem] text-second">
    <a href="{{ route('accueil') }}" class="appui flex h-11 w-fit items-center"><img src="{{ asset('IMG/logo-transparent.png') }}" alt="CinéForAll, retour à l'accueil" width="691" height="216" loading="lazy" class="h-8 w-auto"></a>
    <nav aria-label="Pied de page" class="-mr-2 flex flex-wrap gap-x-2">
      <a href="{{ route('films.index') }}" class="appui inline-flex min-h-11 items-center justify-center px-2 hover:text-texte">Films</a>
      <a href="{{ route('personnes.index') }}" class="appui inline-flex min-h-11 items-center justify-center px-2 hover:text-texte">Personnes</a>
      <a href="{{ route('accueil') }}#cinemas" class="appui inline-flex min-h-11 items-center justify-center px-2 hover:text-texte">Cinémas</a>
    </nav>
  </div>
</footer>
