@extends('layouts.app')

@section('titre', $personne->nomComplet())

@section('contenu')
  <div class="mx-auto flex w-full max-w-[1200px] flex-col gap-14 px-4 pt-10">
    <section class="flex flex-col items-center gap-6 text-center sm:flex-row sm:items-end sm:text-left md:gap-10">
      <x-avatar-personne :personne="$personne" class="size-40 shrink-0 font-titre text-5xl md:size-52" />
      <div class="flex min-w-0 flex-col gap-2">
        <p class="text-[0.9375rem] font-semibold text-rouge">{{ $personne->metiersTexte() }}</p>
        <h1 class="text-4xl leading-tight wrap-break-word md:text-5xl">{{ $personne->nomComplet() }}</h1>
        @if ($personne->naissanceTexte())
          <dl class="flex flex-wrap justify-center gap-x-6 gap-y-1 text-[0.9375rem] sm:justify-start">
            <div class="flex gap-1.5"><dt class="text-second">{{ $personne->estFemme() ? 'Née' : 'Né' }} le</dt><dd class="font-semibold">{{ $personne->naissanceTexte() }}</dd></div>
          </dl>
        @endif
      </div>
    </section>

    @if ($personne->bioPer)
      <section aria-labelledby="titre-bio" class="flex max-w-3xl flex-col gap-3">
        <h2 id="titre-bio" class="text-[1.75rem] leading-tight">Biographie</h2>
        <p>{{ $personne->bioPer }}</p>
      </section>
    @endif

    {{-- Filmographie : plus récent d'abord ; personnage joué ou date de sortie à venir --}}
    @if ($personne->filmsJoues->isNotEmpty())
      <section aria-labelledby="titre-acteur" class="flex flex-col gap-5">
        <h2 id="titre-acteur" class="text-[1.75rem] leading-tight">{{ $personne->libelleActeur() }} <span class="font-sans text-[1.0625rem] font-normal tracking-normal text-second">{{ $personne->films_joues_count }} {{ Str::plural('film', $personne->films_joues_count) }}</span></h2>
        <ul class="grid grid-cols-2 gap-x-4 gap-y-8 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 lg:gap-x-5">
          @foreach ($personne->filmsJoues as $film)
            <li><x-carte-film :film="$film" :info="($film->estSorti() ? $film->datFil->year : $film->sortieTexte()) . ($film->pivot->perJou ? ' · ' . $film->pivot->perJou : '')" /></li>
          @endforeach
        </ul>
      </section>
    @endif

    @if ($personne->filmsRealises->isNotEmpty())
      <section aria-labelledby="titre-realisateur" class="flex flex-col gap-5">
        <h2 id="titre-realisateur" class="text-[1.75rem] leading-tight">{{ $personne->libelleRealisateur() }} <span class="font-sans text-[1.0625rem] font-normal tracking-normal text-second">{{ $personne->films_realises_count }} {{ Str::plural('film', $personne->films_realises_count) }}</span></h2>
        <ul class="grid grid-cols-2 gap-x-4 gap-y-8 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 lg:gap-x-5">
          @foreach ($personne->filmsRealises as $film)
            <li><x-carte-film :film="$film" :info="$film->estSorti() ? (string) $film->datFil->year : $film->sortieTexte()" /></li>
          @endforeach
        </ul>
      </section>
    @endif
  </div>
@endsection
