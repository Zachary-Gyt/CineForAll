@extends('layouts.app')

@section('titre', 'Vérification de la réservation')

{{-- UC06 étape 2 « Vérification » : le total est recalculé par le serveur (CFA-RES-005) --}}
@section('contenu')
  <div class="mx-auto flex w-full max-w-2xl flex-col gap-6 px-4 pt-8">
    @include('reservations.partials.etapes', ['etape' => 2])
    <h1 class="text-[2rem] leading-tight">Vérifie ta réservation</h1>
    @include('reservations.partials.recap-seance')
    @include('reservations.partials.detail-prix', ['siegesTexte' => $sieges->map->libelle()->implode(', ')])

    @if ($seance->film->ageFil > 0)
      {{-- CFA-RES-006 : avertissement d'âge avant la confirmation --}}
      <p class="rounded-[18px] bg-white p-4 text-[0.9375rem]"><span class="font-semibold text-rouge">Interdit aux moins de {{ $seance->film->ageFil }} ans.</span> Une pièce d'identité peut t'être demandée à l'entrée de la salle.</p>
    @endif
    {{-- CFA-RES-010 : paiement sur place --}}
    <p class="rounded-[18px] bg-white p-4 font-semibold">À régler sur place au cinéma.</p>

    <div class="flex flex-wrap justify-end gap-3">
      <form action="{{ route('reservations.abandonner') }}" method="post" class="flex grow sm:mr-auto sm:grow-0">
        @csrf
        <button type="submit" class="appui inline-flex min-h-11 grow items-center justify-center rounded-full px-6 text-center font-semibold text-second hover:bg-black/5">Annuler</button>
      </form>
      <a href="{{ route('reservations.places', $seance->idSea) }}" class="appui inline-flex min-h-11 grow items-center justify-center rounded-full bg-black/5 px-6 text-center font-semibold hover:bg-black/10 sm:grow-0">Modifier</a>
      @if (Route::has('reservations.confirmer'))
        <form action="{{ route('reservations.confirmer') }}" method="post" class="flex grow sm:grow-0">
          @csrf
          <button type="submit" class="appui inline-flex min-h-11 grow items-center justify-center rounded-full bg-rouge px-6 text-center font-semibold text-white hover:bg-rouge-fonce">Confirmer la réservation</button>
        </form>
      @endif
    </div>
  </div>
@endsection
