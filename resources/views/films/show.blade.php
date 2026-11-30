@extends('layouts.app')

@section('titre', $film->titFil)

@section('contenu')
  <section class="relative overflow-clip bg-black text-white">
    <div class="absolute inset-0 isolate" style="--accent: #7a0a10">
      <img src="{{ asset($film->affFil) }}" alt="" width="300" height="450" class="absolute inset-0 size-full origin-top scale-[1.28] object-cover object-top">
      <div class="absolute inset-0 bg-(--accent) mix-blend-color"></div>
      <div class="absolute inset-0 bg-(--accent) opacity-55 mix-blend-multiply"></div>
    </div>
    <div class="absolute inset-0 bg-gradient-to-b from-black/30 to-black/60"></div>
    <div class="relative mx-auto flex max-w-[1200px] flex-col gap-6 px-4 py-10 sm:flex-row md:gap-10 md:py-14">
      <img src="{{ asset($film->affFil) }}" alt="Affiche du film {{ $film->titFil }}" width="300" height="450" class="h-72 w-48 shrink-0 rounded-[18px] object-cover shadow-[0_12px_40px_rgb(0_0_0/0.35)] md:h-96 md:w-64">
      <div class="flex max-w-2xl min-w-0 flex-col items-start justify-end gap-3">
        @if ($film->ageFil > 0)
          {{-- CFA-RES-006 : âge minimum affiché --}}
          <span class="rounded-full bg-white/15 px-3 text-[0.8125rem] font-semibold">Interdit aux moins de {{ $film->ageFil }} ans</span>
        @endif
        <h1 class="max-w-full text-4xl leading-tight wrap-break-word md:text-5xl">{{ $film->titFil }}</h1>
        <p class="text-[0.9375rem] text-white/85">{{ $film->genresTexte() }} · {{ $film->dureeTexte() }} · {{ $film->sortieTexte() }}</p>
        <p class="text-white/90">{{ $film->synFil }}</p>
        <a href="#seances" class="appui mt-2 inline-flex min-h-11 items-center justify-center rounded-full bg-rouge px-6 font-semibold text-white hover:bg-rouge-fonce">Voir les séances</a>
      </div>
    </div>
  </section>

  <div class="mx-auto flex w-full max-w-[1200px] flex-col gap-14 px-4 pt-14">
    {{-- CFA-CAT-002 : réalisation puis casting, dans l'ordre de saisie --}}
    <section class="flex flex-col gap-5">
      <h2 class="text-[1.75rem] leading-tight">Réalisation et casting</h2>
      <div class="etagere -mx-4 flex snap-x scroll-pl-4 gap-3 overflow-x-auto px-4 pb-2">
        @foreach ($film->realisateurs as $personne)
          @include('films.partials.pastille-personne', ['role' => $personne->libelleRealisateur()])
        @endforeach
        @foreach ($film->acteurs as $personne)
          @include('films.partials.pastille-personne', ['role' => $personne->pivot->perJou])
        @endforeach
      </div>
    </section>

    {{-- CFA-CAT-004 : séances des 3 prochains jours, par cinéma, filtrables par ville --}}
    <section id="seances" class="flex scroll-mt-16 flex-col gap-5">
      <h2 class="text-[1.75rem] leading-tight">Séances</h2>
      <div class="flex flex-wrap items-center gap-3">
        <nav aria-label="Jour des séances" class="flex flex-wrap gap-1 rounded-3xl bg-black/5 p-1">
          @foreach ($jours as $j)
            <a href="{{ route('films.show', ['id' => $film->idFil, 'jour' => $j->toDateString(), 'ville' => $idVil]) }}#seances"
               @if ($j->isSameDay($jour)) aria-current="date" @endif
               class="appui jour inline-flex min-h-11 items-center rounded-full px-4 font-semibold">{{ ucfirst($j->translatedFormat('D j M')) }}</a>
          @endforeach
        </nav>
        <form action="{{ route('films.show', $film->idFil) }}#seances" method="get" class="flex flex-wrap gap-2 sm:ml-auto">
          <input type="hidden" name="jour" value="{{ $jour->toDateString() }}">
          <label for="ville" class="sr-only">Ville</label>
          <select id="ville" name="ville" class="liste h-11 rounded-full pl-4 font-semibold">
            <option value="">Toutes les villes</option>
            @foreach ($villes as $ville)
              <option value="{{ $ville->idVil }}" @selected($idVil == $ville->idVil)>{{ $ville->nomVil }}</option>
            @endforeach
          </select>
          <button type="submit" class="appui inline-flex min-h-11 items-center rounded-full bg-white px-5 font-semibold shadow-[0_1px_3px_rgb(0_0_0/0.08)] hover:text-rouge">OK</button>
        </form>
      </div>

      <div class="flex flex-col gap-3">
        @forelse ($parCinema as $groupe)
          <article class="flex flex-col gap-3 rounded-[18px] bg-white p-5">
            <div>
              <h3 class="text-lg">{{ $groupe['cinema']->nomCin }}</h3>
              <p class="text-[0.9375rem] text-second">{{ $groupe['cinema']->adrCin }}, {{ $groupe['cinema']->ville->nomVil }}</p>
            </div>
            {{-- Lot 3 (UC06) : chaque horaire deviendra un lien vers le choix des places ; séance complète barrée (CFA-RES-011) --}}
            <div class="flex flex-wrap gap-2">
              @foreach ($groupe['seances'] as $seance)
                <span class="flex min-h-11 flex-col items-center justify-center rounded-xl bg-fond px-4 py-1 font-semibold">
                  <span>{{ $seance->heureTexte() }}</span>
                  <span class="text-[0.8125rem] font-normal text-second">{{ $seance->lanSea }}{{ $seance->forSea === '3D' ? ' · 3D' : '' }}</span>
                </span>
              @endforeach
            </div>
          </article>
        @empty
          <p class="rounded-[18px] bg-white p-8 text-center text-second">
            {{ $film->estSorti() ? 'Aucune séance pour ce choix. Essaie un autre jour ou une autre ville.' : 'Ce film sort le ' . $film->dateSortieTexte() . ' : les séances seront bientôt programmées.' }}
          </p>
        @endforelse
      </div>
    </section>

    {{-- CFA-NOT-003 : moyenne avec une décimale et nombre d'avis --}}
    <section id="avis" class="flex scroll-mt-16 flex-col gap-5">
      <div class="flex flex-wrap items-end justify-between gap-x-6 gap-y-2">
        <h2 class="text-[1.75rem] leading-tight">Avis des spectateurs</h2>
        @if ($film->nb_avis > 0)
          <p class="flex items-baseline gap-2"><span class="text-2xl text-rouge" aria-hidden="true">★</span><span class="font-titre text-[2rem] leading-none font-semibold tabular-nums">{{ $film->moyenneTexte() }}</span><span class="text-second">/ 5 · {{ $film->nb_avis }} avis</span></p>
        @endif
      </div>

      {{-- Lot 4 (UC08) : formulaire de notation pour un membre connecté --}}
      @if (!$film->estSorti())
        <p class="rounded-[18px] bg-white p-4 sm:p-5 text-second">Tu pourras noter ce film après sa sortie.</p>
      @else
        @guest
          {{-- UC08 alternative 1b : après connexion, retour sur la fiche film --}}
          <div class="flex flex-wrap items-center justify-between gap-3 rounded-[18px] bg-white p-4 sm:p-5">
            <p>Tu as vu ce film ? Connecte-toi pour donner ton avis.</p>
            <a href="{{ route('connexion', ['retour' => '/films/' . $film->idFil . '#avis']) }}" class="appui inline-flex min-h-11 items-center justify-center rounded-full bg-rouge px-6 font-semibold text-white hover:bg-rouge-fonce">Se connecter</a>
          </div>
        @endguest
      @endif

      @if ($avis->isNotEmpty())
        <ol class="flex flex-col gap-3" aria-label="Avis, les plus récents d'abord">
          @foreach ($avis as $note)
            <li class="flex flex-col gap-2 rounded-[18px] bg-white p-4 sm:p-5">
              <div class="flex flex-wrap items-baseline justify-between gap-x-3"><p class="font-semibold">{{ $note->auteurTexte() }}</p><p class="text-[0.8125rem] text-second">{{ $note->dateTexte() }}</p></div>
              <p class="text-lg leading-none"><span class="text-rouge" aria-hidden="true">{{ str_repeat('★', $note->valNot) }}</span><span class="text-black/20" aria-hidden="true">{{ str_repeat('★', 5 - $note->valNot) }}</span><span class="sr-only">{{ $note->valNot }} sur 5</span></p>
              @if ($note->comNot)
                <p class="text-[0.9375rem]">{{ $note->comNot }}</p>
              @endif
            </li>
          @endforeach
        </ol>
      @endif
    </section>
  </div>
@endsection
