@extends('layouts.app')

@section('titre', 'Réservation ' . $reservation->numero())

{{-- UC06 étape 3 « Confirmation » ; sert aussi de détail d'une réservation depuis « Mes réservations » --}}
@section('contenu')
  <div class="mx-auto flex w-full max-w-2xl flex-col gap-6 px-4 pt-8">
    @if ($nouvelle)
      @include('reservations.partials.etapes', ['etape' => 3])
    @endif
    <div class="flex flex-col items-center gap-2 py-4 text-center">
      @if ($nouvelle)
        <span class="flex size-14 items-center justify-center rounded-full bg-rouge text-white"><svg viewBox="0 0 24 24" class="size-7" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span>
        <h1 class="mt-2 text-[2rem] leading-tight">Ta réservation est confirmée</h1>
      @else
        <h1 class="text-[2rem] leading-tight">Ta réservation</h1>
        <span data-etat="{{ $reservation->statutClasse() }}" class="rounded-full px-2.5 py-0.5 text-[0.8125rem] font-semibold">{{ $reservation->statutTexte() }}</span>
      @endif
      {{-- CFA-RES-010 : numéro à présenter à la caisse --}}
      <p class="mt-2 text-[0.9375rem] text-second">Numéro de réservation</p>
      <p class="font-titre text-[2rem] font-semibold tracking-wide">{{ $reservation->numero() }}</p>
      @if ($reservation->estAVenir())
        <p class="mt-1 max-w-md">Présente ce numéro à la caisse du cinéma et règle tes places sur place.</p>
      @endif
    </div>

    @include('reservations.partials.recap-seance')
    @include('reservations.partials.detail-prix', ['siegesTexte' => $reservation->siegesTexte()])

    <div class="flex flex-wrap justify-end gap-3">
      <a href="{{ route('accueil') }}" class="appui inline-flex min-h-11 grow items-center justify-center rounded-full bg-black/5 px-6 text-center font-semibold hover:bg-black/10 sm:grow-0">Retour à l'accueil</a>
      @if (Route::has('reservations.index'))
        <a href="{{ route('reservations.index') }}" class="appui inline-flex min-h-11 grow items-center justify-center rounded-full bg-rouge px-6 text-center font-semibold text-white hover:bg-rouge-fonce sm:grow-0">Voir mes réservations</a>
      @endif
    </div>
  </div>
@endsection
