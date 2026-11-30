{{-- En-tête commun. Les menus (mobile et « Mon compte ») utilisent <details> : ils fonctionnent sans JavaScript. --}}
@php
  $liens = [
    ['Films', route('films.index'), request()->routeIs('films.*')],
    ['Personnes', route('personnes.index'), request()->routeIs('personnes.*')],
    ['Cinémas', route('accueil') . '#cinemas', false],
  ];
  // Pages membres livrées aux lots suivants : le lien n'apparaît que quand la route existe
  $liensMembre = array_filter([
    'Mes réservations' => Route::has('reservations.index') ? route('reservations.index') : null,
    'Mon profil'       => Route::has('profil') ? route('profil') : null,
  ]);
@endphp
<header class="barre sticky top-0 z-50 h-13">
  <div class="mx-auto grid h-full max-w-7xl grid-cols-[auto_1fr_auto] items-center gap-3 px-4 md:grid-cols-[1fr_auto_1fr] md:gap-4">
    <a href="{{ route('accueil') }}" class="flex h-11 w-fit items-center"><img src="{{ asset('IMG/logo-transparent.png') }}" alt="CinéForAll, retour à l'accueil" width="691" height="216" class="h-9 w-auto"></a>

    <nav aria-label="Navigation principale" class="hidden items-center gap-1 md:flex">
      @foreach ($liens as [$libelle, $url, $actif])
        <a href="{{ $url }}" @if ($actif) aria-current="page" @endif
           class="flex h-11 items-center rounded-full px-3 text-sm font-medium transition-colors hover:bg-black/5 hover:text-encre {{ $actif ? 'bg-black/5 text-encre' : 'text-encre/80' }}">{{ $libelle }}</a>
      @endforeach
    </nav>

    <div class="flex min-w-0 items-center justify-end gap-2">
      <form role="search" action="{{ route('films.index') }}" method="get" class="relative w-full md:w-auto">
        <label for="recherche" class="sr-only">Rechercher un film</label>
        <svg viewBox="0 0 24 24" class="pointer-events-none absolute top-3 left-3 size-5 text-encre/75 md:top-2 md:left-2.5" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="6.5"/><path d="M16 16l4.5 4.5"/></svg>
        <input id="recherche" name="q" type="search" placeholder="Rechercher un film" class="h-11 w-full rounded-full bg-black/5 pr-3 pl-10 text-base text-ellipsis placeholder:text-encre/75 focus:bg-white md:h-9 md:w-48 md:pl-9 md:text-sm lg:w-56">
      </form>

      @guest
        <a href="{{ route('connexion') }}" class="hidden h-11 min-w-11 items-center justify-center gap-1.5 rounded-full text-sm font-medium text-encre/80 transition-colors hover:bg-black/5 hover:text-encre lg:px-3 md:flex">
          <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4.5 20.5c1-4 4-6 7.5-6s6.5 2 7.5 6"/></svg>
          <span class="sr-only lg:not-sr-only">Connexion</span>
        </a>
      @endguest

      @auth
        <details class="relative hidden md:block">
          <summary class="flex h-11 min-w-11 items-center justify-center gap-1.5 rounded-full text-sm font-medium text-encre/80 transition-colors hover:bg-black/5 hover:text-encre lg:px-3 cursor-pointer list-none">
            <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4.5 20.5c1-4 4-6 7.5-6s6.5 2 7.5 6"/></svg>
            <span class="sr-only lg:not-sr-only">Mon compte</span>
          </summary>
          <div class="absolute top-full right-0 mt-2 flex w-64 flex-col rounded-2xl bg-white p-1.5 font-sans text-texte shadow-[0_0_0_1px_rgb(0_0_0/0.06),0_12px_32px_rgb(0_0_0/0.16)]">
            <p class="px-3 pt-2 pb-1 text-[0.8125rem] text-second">Connecté avec<br><span class="font-semibold break-all text-texte">{{ auth()->user()->email }}</span></p>
            @foreach ($liensMembre as $libelle => $url)
              <a href="{{ $url }}" class="flex min-h-11 w-full items-center rounded-xl px-3 text-left text-[0.9375rem] hover:bg-fond">{{ $libelle }}</a>
            @endforeach
            <form action="{{ route('deconnexion') }}" method="post">
              @csrf
              <button type="submit" class="flex min-h-11 w-full items-center rounded-xl px-3 text-left text-[0.9375rem] hover:bg-fond text-rouge">Se déconnecter</button>
            </form>
          </div>
        </details>
      @endauth
    </div>

    <details class="group md:hidden">
      <summary class="flex size-11 cursor-pointer list-none items-center justify-center rounded-full transition-colors hover:bg-black/5" aria-label="Ouvrir le menu">
        <svg viewBox="0 0 24 24" class="size-6 group-open:hidden" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg><svg viewBox="0 0 24 24" class="hidden size-6 group-open:block" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
      </summary>
      <nav aria-label="Menu mobile" class="absolute inset-x-0 top-full flex flex-col bg-white px-4 pb-2 shadow-lg">
        @foreach ($liens as [$libelle, $url, $actif])
          <a href="{{ $url }}" class="flex min-h-12 items-center border-t border-black/10 font-medium">{{ $libelle }}</a>
        @endforeach
        @guest
          <a href="{{ route('connexion') }}" class="flex min-h-12 items-center border-t border-black/10 font-medium">Connexion</a>
        @endguest
        @auth
          @foreach ($liensMembre as $libelle => $url)
            <a href="{{ $url }}" class="flex min-h-12 items-center border-t border-black/10 font-medium">{{ $libelle }}</a>
          @endforeach
          <form action="{{ route('deconnexion') }}" method="post" class="flex flex-col">
            @csrf
            <button type="submit" class="flex min-h-12 items-center border-t border-black/10 text-left font-medium text-rouge">Se déconnecter</button>
          </form>
        @endauth
      </nav>
    </details>
  </div>
</header>
