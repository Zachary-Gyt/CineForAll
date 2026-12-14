@extends('layouts.app')

@section('titre', 'Accueil')

@section('contenu')
  <h1 class="sr-only">CinéForAll, les films à l'affiche et les cinémas près de chez toi</h1>

  {{-- À la une : le 1er film à l'affiche en grand, les suivants en cartes à droite (sans JavaScript, chaque carte est un lien) --}}
  @if ($une = $carrousel->first())
    <section aria-labelledby="titre-une" style="--index: 0" class="hero relative flex flex-col justify-end overflow-clip bg-black text-white">
      <div class="absolute inset-0 isolate" style="--accent: #3a2a2e">
        <img src="{{ asset($une->affFil) }}" alt="" class="absolute inset-0 size-full origin-top scale-[1.28] object-cover object-top">
        <div class="absolute inset-0 bg-(--accent) mix-blend-color"></div>
        <div class="absolute inset-0 bg-(--accent) opacity-55 mix-blend-multiply"></div>
      </div>
      <div class="absolute inset-0 bg-gradient-to-b from-black/30 via-black/30 to-black/60"></div>
      <div aria-hidden="true" class="hero-grain pointer-events-none absolute inset-0 opacity-[0.07]"></div>

      <div class="hero-bande relative shrink-0 select-none">
        <div class="hero-piste flex h-full w-max items-end">
          @foreach ($carrousel as $film)
            <a href="{{ route('films.show', $film->idFil) }}" aria-current="{{ $loop->first ? 'true' : 'false' }}" aria-label="{{ $film->titFil }}" class="hero-carte relative shrink-0 overflow-hidden bg-white/5">
              <img src="{{ asset($film->affFil) }}" alt="" class="absolute inset-x-0 bottom-0 h-1/2 w-full object-cover">
              <img src="{{ asset($film->affFil) }}" alt="" class="hero-carte-portrait absolute inset-0 size-full object-cover">
            </a>
          @endforeach
        </div>
      </div>

      <div class="hero-texte relative">
        <div class="flex max-w-2xl flex-col items-start gap-2">
          <h2 id="titre-une" class="font-sans text-[0.8125rem] font-semibold tracking-normal text-white/80">À la une</h2>
          <h3 class="hero-titre w-full overflow-hidden wrap-break-word pb-[0.1em] font-titre leading-none tracking-[-0.02em]">{{ $une->titFil }}</h3>
          <p class="text-[0.9375rem] text-white/85">{{ $une->genresTexte() }} · {{ $une->dureeTexte() }} · {{ $une->sortieTexte() }}</p>
          <p class="text-white/90">{{ $une->synFil }}</p>
          <div class="mt-2 flex flex-wrap gap-3">
            <a href="{{ route('films.show', $une->idFil) }}#seances" class="appui inline-flex min-h-11 items-center justify-center rounded-full bg-rouge px-6 font-semibold text-white hover:bg-rouge-fonce">Voir les séances</a>
            <a href="{{ route('films.show', $une->idFil) }}" class="appui inline-flex min-h-11 items-center justify-center rounded-full bg-white/15 px-6 font-semibold text-white hover:bg-white/25">Fiche du film</a>
          </div>
        </div>
      </div>
    </section>
  @endif

  <div class="mx-auto flex w-full max-w-[1200px] flex-col gap-14 px-4 pt-14">
    <section class="flex flex-col gap-5">
      <div class="flex flex-wrap items-baseline justify-between gap-x-4">
        <h2 class="text-[1.75rem] leading-tight">À l'affiche</h2>
        <a href="{{ route('films.index', ['affiche' => 1]) }}" class="appui inline-flex min-h-11 items-center gap-1 text-rouge hover:underline">Tout le catalogue<span aria-hidden="true">›</span></a>
      </div>
      <div class="etagere -mx-4 flex snap-x scroll-pl-4 gap-4 overflow-x-auto px-4 pb-2 lg:mx-0 lg:grid lg:grid-cols-6 lg:gap-5 lg:overflow-visible lg:px-0">
        @foreach ($aLAffiche as $film)
          <x-carte-film :film="$film" class="w-40 shrink-0 snap-start lg:w-auto" />
        @endforeach
      </div>
    </section>

    @if ($mieuxNotes->isNotEmpty())
      <section aria-labelledby="titre-mieux-notes" class="flex flex-col gap-5">
        <div>
          <h2 id="titre-mieux-notes" class="text-[1.75rem] leading-tight">Mieux notés</h2>
          <p class="text-[0.9375rem] text-second">Les {{ $mieuxNotes->count() }} films avec la meilleure note moyenne des spectateurs.</p>
        </div>
        <ol class="mx-auto flex w-full max-w-3xl items-end justify-center gap-2 sm:gap-4">
          @foreach ($mieuxNotes as $film)
            <x-podium-marche :film="$film" :rang="$loop->iteration" />
          @endforeach
        </ol>
      </section>
    @endif
  </div>

  @if ($sorties->isNotEmpty())
    <section aria-labelledby="titre-sorties" class="sorties mt-14 overflow-hidden bg-rouge py-12 text-white">
      <div class="mx-auto flex max-w-[1200px] flex-wrap items-center justify-between gap-x-4 gap-y-1 px-4">
        <h2 id="titre-sorties" class="text-[1.75rem] leading-tight">Prochaines sorties</h2>
      </div>
      <div class="sorties-piste relative flex snap-x snap-mandatory overflow-x-auto py-8">
        @foreach ($sorties as $film)
          <a href="{{ route('films.show', $film->idFil) }}" class="sorties-carte group block shrink-0 snap-center">
            <div class="sorties-pivot">
              <span class="sorties-affiche relative block overflow-hidden rounded-xl shadow-[0_8px_24px_rgb(0_0_0/0.25)] transition-transform motion-safe:group-hover:scale-[1.02]"><img src="{{ asset($film->affFil) }}" alt="" width="300" height="450" loading="lazy" class="aspect-[2/3] w-full object-cover"></span>
              <h3 class="mt-3 text-[0.9375rem] leading-snug">{{ $film->titFil }}</h3>
              <p class="text-[0.8125rem]">{{ $film->genrePrincipal() }} · le {{ $film->dateSortieTexte() }}</p>
            </div>
          </a>
        @endforeach
      </div>
    </section>
  @endif

  {{-- UC03 étape 1 : la région se choisit sur la carte (métropole) ou parmi les boutons (outre-mer) --}}
  <div class="mx-auto flex w-full max-w-[1200px] flex-col gap-14 px-4 pt-14">
    <section id="cinemas" aria-labelledby="titre-cinemas" class="flex scroll-mt-16 flex-col gap-5">
      <h2 id="titre-cinemas" class="text-[1.75rem] leading-tight">Trouver un cinéma près de chez toi</h2>
      <div class="flex flex-col items-center gap-4">
        <p class="text-[0.9375rem] text-second">Choisis ta région sur la carte.</p>
        @include('partials.carte-regions', ['regions' => $metropole->keyBy('codReg')])
        <div class="flex flex-wrap items-center justify-center gap-2">
          <span class="text-[0.8125rem] font-semibold text-second">Outre-mer</span>
          <ul class="flex flex-wrap justify-center gap-2">
            @foreach ($outreMer as $region)
              @include('partials.pastille-region')
            @endforeach
          </ul>
        </div>
      </div>
    </section>
  </div>
@endsection
