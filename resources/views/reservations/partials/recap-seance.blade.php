{{-- Récapitulatif de la séance (B.11) : affiche, film, cinéma, ville, salle, langue, date et heure. Attend $seance. --}}
<div class="flex flex-wrap gap-4 rounded-[18px] bg-white p-4">
  <img src="{{ asset($seance->film->affFil) }}" alt="" width="300" height="450" class="h-32 w-auto rounded-xl">
  <div class="min-w-0 flex-1 basis-36">
    <h2 class="font-sans text-[1.0625rem] tracking-normal">{{ $seance->film->titFil }}</h2>
    <p class="text-[0.9375rem] text-second">{{ $seance->salle->cinema->nomCin }}, {{ $seance->salle->cinema->ville->nomVil }}</p>
    <p class="text-[0.9375rem] text-second">Salle {{ $seance->salle->numSal }}, {{ $seance->versionTexte() }}</p>
    <p class="mt-1 text-[0.9375rem] font-semibold first-letter:uppercase">{{ $seance->jourTexte() }} à {{ $seance->heureTexte() }}</p>
  </div>
</div>
