{{--
  Un horaire de séance (fiche film, fiche cinéma), lien vers le choix des places. Usage : <x-horaire :seance="$seance" />
  CFA-RES-011 : une séance complète est barrée et n'est pas cliquable
  (attend Seance_DAO::completerPlacesLibres).
--}}
@props(['seance'])
@if ($seance->estComplete())
  <span class="flex min-h-11 flex-col items-center justify-center rounded-xl px-4 py-1 text-second">
    <span class="font-semibold line-through">{{ $seance->heureTexte() }}</span>
    <span class="text-[0.8125rem]">{{ $seance->versionTexte() }}, complet</span>
  </span>
@else
  {{-- UC06 étape 1 : un clic sur l'horaire ouvre le choix des places --}}
  <a href="{{ route('reservations.places', $seance->idSea) }}" class="appui flex min-h-11 flex-col items-center justify-center rounded-xl bg-fond px-4 py-1 font-semibold hover:bg-black/10">
    <span>{{ $seance->heureTexte() }}</span>
    <span class="text-[0.8125rem] font-normal text-second">{{ $seance->versionTexte() }}</span>
  </a>
@endif
