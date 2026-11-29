@extends('layouts.app')

@section('titre', 'Films')

@section('contenu')
  <div class="mx-auto flex w-full max-w-[1200px] flex-col gap-8 px-4 pt-10">
    <div class="flex flex-wrap items-baseline justify-between gap-x-4 gap-y-1">
      <h1 class="text-4xl leading-tight md:text-5xl">Films</h1>
      <p class="text-[0.9375rem] text-second">{{ $films->total() }} {{ Str::plural('film', $films->total()) }}</p>
    </div>

    {{-- Sans JavaScript, les filtres s'appliquent avec le bouton « Filtrer » (formulaire GET) --}}
    <form role="search" action="{{ route('films.index') }}" method="get" aria-label="Filtrer les films" class="flex flex-wrap items-center gap-3">
      <div class="relative w-full sm:w-auto sm:flex-1 sm:basis-64">
        <label for="q" class="sr-only">Rechercher un film par titre</label>
        <svg viewBox="0 0 24 24" class="pointer-events-none absolute top-3 left-3.5 size-5 text-second" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="6.5"/><path d="M16 16l4.5 4.5"/></svg>
        <input id="q" name="q" type="search" value="{{ $filtres['q'] ?? '' }}" placeholder="Rechercher par titre" autocomplete="off" class="h-11 w-full rounded-full bg-white pr-4 pl-11 shadow-[0_1px_3px_rgb(0_0_0/0.08)] placeholder:text-second">
      </div>

      <label for="genre" class="sr-only">Genre</label>
      <select id="genre" name="genre" class="liste h-11 rounded-full pl-4 text-[0.9375rem]">
        <option value="">Tous les genres</option>
        @foreach ($genres as $genre)
          <option value="{{ $genre->idGen }}" @selected(($filtres['genre'] ?? null) == $genre->idGen)>{{ $genre->libGen }}</option>
        @endforeach
      </select>

      <label for="annee" class="sr-only">Année de sortie</label>
      <select id="annee" name="annee" class="liste h-11 rounded-full pl-4 text-[0.9375rem]">
        <option value="">Toutes les années</option>
        @foreach ($annees as $annee)
          <option @selected(($filtres['annee'] ?? null) == $annee)>{{ $annee }}</option>
        @endforeach
      </select>

      <label class="appui flex h-11 cursor-pointer items-center gap-2 rounded-full bg-white px-4 text-[0.9375rem] shadow-[0_1px_3px_rgb(0_0_0/0.08)] has-checked:bg-rouge has-checked:text-white has-focus-visible:outline-3 has-focus-visible:outline-offset-2 has-focus-visible:outline-rouge">
        <input type="checkbox" name="affiche" value="1" @checked(!empty($filtres['affiche'])) class="size-4 accent-white">À l'affiche
      </label>

      <label for="tri" class="sr-only">Trier</label>
      <select id="tri" name="tri" class="liste h-11 rounded-full pl-4 text-[0.9375rem] sm:ml-auto">
        <option value="">Plus récents</option>
        <option value="titre" @selected(($filtres['tri'] ?? '') === 'titre')>Titre (A à Z)</option>
      </select>

      <button type="submit" class="appui inline-flex min-h-11 items-center rounded-full bg-rouge px-6 font-semibold text-white hover:bg-rouge-fonce">Filtrer</button>
    </form>

    @if ($films->isEmpty())
      <div class="flex flex-col items-center gap-3 py-16 text-center">
        <p class="text-xl font-semibold">Aucun film ne correspond à ta recherche.</p>
        <p class="text-second">Essaie un autre titre ou retire un filtre.</p>
        <a href="{{ route('films.index') }}" class="appui mt-2 inline-flex min-h-11 items-center rounded-full bg-rouge px-6 font-semibold text-white hover:bg-rouge-fonce">Effacer les filtres</a>
      </div>
    @else
      <ul class="grid grid-cols-2 gap-x-4 gap-y-8 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 lg:gap-x-5">
        @foreach ($films as $film)
          <li><x-carte-film :film="$film" titre="h2" /></li>
        @endforeach
      </ul>

      {{ $films->links('partials.pagination') }}
    @endif
  </div>
@endsection
