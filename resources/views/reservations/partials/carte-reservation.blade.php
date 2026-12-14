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
    @if ($reservation->estAVenir() && !$reservation->estAnnulable())
      <p class="text-[0.8125rem] text-second">Annulation impossible moins d'1 h avant la séance.</p>
    @endif
    <div class="mt-2 flex flex-wrap gap-2">
      <a href="{{ route('reservations.show', $reservation->idRes) }}" aria-label="Voir le détail de la réservation {{ $reservation->numero() }}" class="appui inline-flex min-h-11 items-center justify-center rounded-full px-5 font-semibold bg-black/5 hover:bg-black/10">Voir le détail</a>
      @if ($reservation->estAnnulable())
        {{-- CFA-ANN-002 : la fenêtre « Oui / Non » s'ouvre sans JavaScript (attribut popovertarget) --}}
        <button type="button" popovertarget="annuler-{{ $reservation->idRes }}" aria-label="Annuler la réservation {{ $reservation->numero() }}" class="appui inline-flex min-h-11 items-center justify-center rounded-full px-5 font-semibold bg-rouge/10 text-rouge hover:bg-rouge/15">Annuler</button>
      @endif
    </div>
  </div>

  @if ($reservation->estAnnulable())
    <div id="annuler-{{ $reservation->idRes }}" popover role="dialog" aria-labelledby="titre-annuler-{{ $reservation->idRes }}" class="dialogue m-auto w-[min(26rem,calc(100vw-2rem))] rounded-[18px] bg-white p-6 text-texte shadow-[0_12px_32px_rgb(0_0_0/0.2)] backdrop:bg-black/40">
      <h2 id="titre-annuler-{{ $reservation->idRes }}" class="text-[1.375rem] leading-tight">Annuler cette réservation ?</h2>
      <p class="mt-2 text-[0.9375rem] text-second">La réservation <span class="font-semibold text-texte">{{ $reservation->numero() }}</span> sera annulée et ses places remises en vente.</p>
      <form action="{{ route('reservations.annuler', $reservation->idRes) }}" method="post" class="mt-6 flex flex-wrap justify-end gap-3">
        @csrf
        {{-- « Non » ferme la fenêtre : rien ne change --}}
        <button type="button" popovertarget="annuler-{{ $reservation->idRes }}" popovertargetaction="hide" autofocus class="appui inline-flex min-h-11 items-center justify-center rounded-full px-5 font-semibold grow bg-black/5 px-6 hover:bg-black/10 sm:grow-0">Non, la garder</button>
        <button type="submit" class="appui inline-flex min-h-11 items-center justify-center rounded-full px-5 font-semibold grow bg-rouge px-6 text-white hover:bg-rouge-fonce sm:grow-0">Oui, annuler</button>
      </form>
    </div>
  @endif
</li>
