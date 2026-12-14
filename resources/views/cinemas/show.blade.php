@extends('layouts.app')

@section('titre', $cinema->nomCin)

{{-- UC03 étape 4 (VIS-CIN) : adresse, salles et programmation, groupée par film et triée par heure --}}
@section('contenu')
  <div class="mx-auto flex w-full max-w-[1200px] flex-col gap-8 px-4 pt-10">
    <div class="flex flex-col gap-1">
      <a href="{{ route('cinemas.index', $cinema->ville->idReg) }}#ville-{{ $cinema->idVil }}" class="appui -ml-2 inline-flex min-h-11 w-fit items-center gap-1 rounded-full px-2 text-[0.9375rem] font-semibold text-second hover:text-texte">
        <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 6l-6 6 6 6"/></svg>
        Cinémas en {{ $cinema->ville->region->nomReg }}
      </a>
      <h1 class="text-4xl leading-tight md:text-5xl">{{ $cinema->nomCin }}</h1>
      <p class="text-second">{{ $cinema->adrCin }}, {{ $cinema->ville->cpoVil }} {{ $cinema->ville->nomVil }} · {{ $cinema->sallesTexte() }}</p>
    </div>

    <section id="seances" class="flex scroll-mt-16 flex-col gap-5">
      <h2 class="text-[1.75rem] leading-tight">Programmation</h2>
      <nav aria-label="Jour des séances" class="flex w-fit flex-wrap gap-1 rounded-3xl bg-black/5 p-1">
        @foreach ($jours as $j)
          <a href="{{ route('cinemas.show', ['id' => $cinema->idCin, 'jour' => $j->toDateString()]) }}#seances"
             @if ($j->isSameDay($jour)) aria-current="date" @endif
             class="appui jour inline-flex min-h-11 items-center rounded-full px-4 font-semibold">{{ ucfirst($j->translatedFormat('D j M')) }}</a>
        @endforeach
      </nav>

      <div class="flex flex-col gap-3">
        @forelse ($parFilm as $groupe)
          <article class="flex gap-4 rounded-[18px] bg-white p-4 sm:p-5">
            <a href="{{ route('films.show', $groupe['film']->idFil) }}" class="appui shrink-0 self-start" tabindex="-1" aria-hidden="true">
              <img src="{{ asset($groupe['film']->affFil) }}" alt="" width="300" height="450" loading="lazy" class="h-28 w-auto rounded-xl object-cover sm:h-32">
            </a>
            <div class="flex min-w-0 flex-1 flex-col gap-3">
              <div>
                <h3 class="text-lg"><a href="{{ route('films.show', $groupe['film']->idFil) }}" class="hover:text-rouge">{{ $groupe['film']->titFil }}</a></h3>
                <p class="text-[0.9375rem] text-second">
                  {{ $groupe['film']->genrePrincipal() }} · {{ $groupe['film']->dureeTexte() }}
                  @if ($groupe['film']->ageFil > 0) · -{{ $groupe['film']->ageFil }} ans @endif
                </p>
              </div>
              <div class="flex flex-wrap gap-2">
                @foreach ($groupe['seances'] as $seance)
                  <x-horaire :seance="$seance" />
                @endforeach
              </div>
            </div>
          </article>
        @empty
          {{-- UC03 exception 4b : proposer un autre jour (onglets ci-dessus) --}}
          <p class="rounded-[18px] bg-white p-8 text-center text-second">Aucune séance pour ces critères. Essaie un autre jour.</p>
        @endforelse
      </div>
    </section>
  </div>
@endsection
