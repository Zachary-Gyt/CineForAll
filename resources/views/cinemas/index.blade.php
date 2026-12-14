@extends('layouts.app')

@section('titre', 'Cinémas en ' . $region->nomReg)

{{-- UC03 étapes 2 et 3 : villes de la région groupées par département, puis choix d'un cinéma --}}
@section('contenu')
  <div class="mx-auto flex w-full max-w-[1200px] flex-col gap-8 px-4 pt-10">
    <div class="flex flex-col gap-1">
      <a href="{{ route('accueil') }}#cinemas" class="appui -ml-2 inline-flex min-h-11 w-fit items-center gap-1 rounded-full px-2 text-[0.9375rem] font-semibold text-second hover:text-texte">
        <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 6l-6 6 6 6"/></svg>
        Toutes les régions
      </a>
      <h1 class="text-4xl leading-tight md:text-5xl">{{ $region->nomReg }}</h1>
      @if ($departements->isNotEmpty())
        <p class="text-[0.9375rem] text-second">{{ $region->cinemas_count }} {{ Str::plural('cinéma', $region->cinemas_count) }} · choisis une ville puis un cinéma</p>
      @endif
    </div>

    @if ($departements->isEmpty())
      {{-- UC03 exception 2a --}}
      <p class="rounded-[18px] bg-white p-8 text-center text-second">Pas encore de cinéma partenaire dans cette région.</p>
    @else
      {{-- Raccourcis vers chaque ville, groupés par département --}}
      <nav aria-label="Villes" class="flex flex-col gap-4">
        @foreach ($departements as $code => $departement)
          <div class="flex flex-col gap-2">
            <h2 class="flex items-center gap-1.5 font-sans text-[0.8125rem] font-semibold tracking-normal text-second">
              <span class="rounded-md bg-black/5 px-1.5 text-texte tabular-nums">{{ $code }}</span>{{ $departement['nom'] }}
            </h2>
            <ul class="flex flex-wrap gap-2">
              @foreach ($departement['villes'] as $ville)
                <li>
                  <a href="#ville-{{ $ville->idVil }}" class="appui inline-flex min-h-11 items-center gap-2 rounded-full bg-white px-5 shadow-[0_1px_3px_rgb(0_0_0/0.08)] hover:bg-white/70">
                    {{ $ville->nomVil }}
                    <span class="rounded-full bg-rouge px-2 text-[0.75rem] font-semibold text-white tabular-nums">{{ $ville->cinemas->count() }}</span>
                  </a>
                </li>
              @endforeach
            </ul>
          </div>
        @endforeach
      </nav>

      {{-- Cinémas de chaque ville --}}
      @foreach ($departements as $departement)
        @foreach ($departement['villes'] as $ville)
          <section id="ville-{{ $ville->idVil }}" class="flex scroll-mt-16 flex-col gap-3">
            <h2 class="text-[1.375rem] leading-tight">{{ $ville->nomVil }}</h2>
            <ul class="grille-cinemas grid gap-3 sm:grid-cols-2">
              @foreach ($ville->cinemas as $cinema)
                <li>
                  <a href="{{ route('cinemas.show', $cinema->idCin) }}" class="appui carte-cinema flex h-full flex-col gap-1 rounded-[18px] bg-white p-5">
                    <h3 class="text-lg">{{ $cinema->nomCin }}</h3>
                    <p class="text-[0.9375rem] text-second">{{ $cinema->adrCin }}, {{ $ville->cpoVil }} {{ $ville->nomVil }}</p>
                    <p class="text-[0.8125rem] text-second">{{ $cinema->sallesTexte() }}</p>
                  </a>
                </li>
              @endforeach
            </ul>
          </section>
        @endforeach
      @endforeach
    @endif
  </div>
@endsection
