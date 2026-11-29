@extends('layouts.app')

@section('titre', 'Personnes')

@section('contenu')
  <div class="mx-auto flex w-full max-w-[1200px] flex-col gap-8 px-4 pt-10">
    <div class="flex flex-wrap items-baseline justify-between gap-x-4 gap-y-1">
      <h1 class="text-4xl leading-tight md:text-5xl">Personnes</h1>
      <p class="text-[0.9375rem] text-second">{{ $personnes->total() }} {{ Str::plural('personne', $personnes->total()) }}</p>
    </div>

    <form role="search" action="{{ route('personnes.index') }}" method="get" aria-label="Filtrer les personnes" class="flex flex-wrap items-center gap-3">
      <div class="relative w-full sm:w-auto sm:flex-1 sm:basis-64 sm:max-w-md">
        <label for="q" class="sr-only">Rechercher une personne par nom</label>
        <svg viewBox="0 0 24 24" class="pointer-events-none absolute top-3 left-3.5 size-5 text-second" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="6.5"/><path d="M16 16l4.5 4.5"/></svg>
        <input id="q" name="q" type="search" value="{{ $filtres['q'] ?? '' }}" placeholder="Rechercher par nom" autocomplete="off" class="h-11 w-full rounded-full bg-white pr-4 pl-11 shadow-[0_1px_3px_rgb(0_0_0/0.08)] placeholder:text-second">
      </div>
      <label for="metier" class="sr-only">Métier</label>
      <select id="metier" name="metier" class="liste h-11 rounded-full pl-4 text-[0.9375rem]">
        <option value="">Tous les métiers</option>
        <option value="acteur" @selected(($filtres['metier'] ?? '') === 'acteur')>Acteurs et actrices</option>
        <option value="realisateur" @selected(($filtres['metier'] ?? '') === 'realisateur')>Réalisateurs et réalisatrices</option>
      </select>
      <button type="submit" class="appui inline-flex min-h-11 items-center rounded-full bg-rouge px-6 font-semibold text-white hover:bg-rouge-fonce">Filtrer</button>
    </form>

    @if ($personnes->isEmpty())
      <div class="flex flex-col items-center gap-3 py-16 text-center">
        <p class="text-xl font-semibold">Aucune personne ne correspond à ta recherche.</p>
        <a href="{{ route('personnes.index') }}" class="appui mt-2 inline-flex min-h-11 items-center rounded-full bg-rouge px-6 font-semibold text-white hover:bg-rouge-fonce">Effacer les filtres</a>
      </div>
    @else
      <ul class="grid grid-cols-2 gap-x-4 gap-y-8 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6">
        @foreach ($personnes as $personne)
          <li>
            <a href="{{ route('personnes.show', $personne->idPer) }}" class="appui group flex flex-col items-center gap-3 text-center">
              <x-avatar-personne :personne="$personne" class="aspect-square w-full max-w-36 font-titre text-3xl transition-transform motion-safe:group-hover:scale-[1.03]" />
              <span><span class="block font-semibold leading-snug">{{ $personne->nomComplet() }}</span><span class="block text-[0.8125rem] text-second">{{ $personne->metiersTexte() }}</span></span>
            </a>
          </li>
        @endforeach
      </ul>

      {{ $personnes->links('partials.pagination') }}
    @endif
  </div>
@endsection
