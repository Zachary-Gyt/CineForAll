{{-- Une réservation dans « Mes réservations » (UC07). Attend $reservation. --}}
<li class="flex gap-4 rounded-[18px] bg-white p-4 sm:p-5">
  <img src="{{ asset($reservation->seance->film->affFil) }}" alt="" width="300" height="450" loading="lazy" class="h-28 w-auto shrink-0 self-start rounded-xl object-cover sm:h-32">
  <div class="flex min-w-0 flex-1 flex-col gap-1">
    <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
      <h3 class="text-[1.0625rem] leading-snug">{{ $reservation->seance->film->titFil }}</h3>
      <span data-etat="{{ $reservation->statutClasse() }}" class="rounded-full px-2.5 py-0.5 text-[0.8125rem] font-semibold">{{ $reservation->statutTexte() }}</span>
    </div>
    <p class="text-[0.8125rem] text-second">N° <span class="font-semibold text-texte tabular-nums">{{ $reservation->numero() }}</span></p>
    <p class="text-[0.9375rem] font-semibold first-letter:uppercase">{{ $reservation->quandTexte() }}</p>
    <p class="text-[0.9375rem] text-second">{{ $reservation->seance->salle->cinema->nomCin }}, {{ $reservation->seance->salle->cinema->ville->nomVil }} · Salle {{ $reservation->seance->salle->numSal }}, {{ $reservation->seance->versionTexte() }}</p>
    <p class="text-[0.9375rem] text-second">{{ $reservation->placesTexte() }}</p>
    <div class="mt-2 flex flex-wrap gap-2">
      <a href="{{ route('reservations.show', $reservation->idRes) }}" aria-label="Voir le détail de la réservation {{ $reservation->numero() }}" class="appui inline-flex min-h-11 items-center justify-center rounded-full px-5 font-semibold bg-black/5 hover:bg-black/10">Voir le détail</a>
    </div>
  </div>
</li>
