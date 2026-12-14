@extends('layouts.app')

@section('titre', 'Mes réservations')

{{-- UC07 (CFA-RES-007) : à venir d'abord, puis passées et annulées --}}
@section('contenu')
  <div class="mx-auto flex w-full max-w-3xl flex-col gap-8 px-4 pt-10">
    <h1 class="text-[2rem] leading-tight">Mes réservations</h1>

    @if ($aVenir->isEmpty() && $passees->isEmpty())
      <div class="flex flex-col items-center gap-3 rounded-[18px] bg-white px-4 py-12 text-center">
        <p class="text-xl font-semibold">Tu n'as pas encore de réservation.</p>
        <a href="{{ route('films.index') }}" class="appui inline-flex min-h-11 items-center justify-center rounded-full px-5 font-semibold bg-rouge text-white hover:bg-rouge-fonce">Voir les films</a>
      </div>
    @endif

    @if ($aVenir->isNotEmpty())
      <section aria-labelledby="titre-a-venir" class="flex flex-col gap-3">
        <h2 id="titre-a-venir" class="text-[1.375rem] leading-tight">À venir</h2>
        <ul class="flex flex-col gap-3">
          @foreach ($aVenir as $reservation)
            @include('reservations.partials.carte-reservation')
          @endforeach
        </ul>
      </section>
    @endif

    @if ($passees->isNotEmpty())
      <section aria-labelledby="titre-passees" class="flex flex-col gap-3">
        <h2 id="titre-passees" class="text-[1.375rem] leading-tight">Passées et annulées</h2>
        <ul class="flex flex-col gap-3">
          @foreach ($passees as $reservation)
            @include('reservations.partials.carte-reservation')
          @endforeach
        </ul>
      </section>
    @endif
  </div>
@endsection
