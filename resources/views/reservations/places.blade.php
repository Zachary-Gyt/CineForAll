@extends('layouts.app')

@section('titre', 'Choix des places')

{{-- UC06 étape 1 « Places ». Le plan est servi en HTML ; public/js/reservation.js ajoute la limite de 10 sièges, le tarif réduit et le total en direct. --}}
@section('contenu')
  <div class="mx-auto flex w-full max-w-3xl flex-col gap-6 px-4 pt-8">
    @include('reservations.partials.etapes', ['etape' => 1])
    <h1 class="text-[2rem] leading-tight">Choisis tes places</h1>
    @include('reservations.partials.recap-seance')

    <form action="{{ route('reservations.places', $seance->idSea) }}" method="post" class="flex flex-col gap-6" data-reservation
          data-max="{{ $placesMax }}" data-prix-plein="{{ $prix['plein']->centimes() }}" data-prix-reduit="{{ $prix['reduit']->centimes() }}">
      @csrf
      <input type="hidden" name="reduit" value="{{ $prix['nbReduit'] }}">

      <section aria-labelledby="titre-plan" class="flex flex-col gap-4 rounded-[18px] bg-white p-3 sm:p-5">
        <div class="flex flex-wrap items-baseline justify-between gap-x-4 px-1">
          <h2 id="titre-plan" class="font-sans text-[1.0625rem] tracking-normal">Plan de la salle</h2>
          <p class="text-[0.9375rem] text-second"><span class="font-semibold text-texte">{{ $nbLibres }}</span> {{ $nbLibres > 1 ? 'places libres' : 'place libre' }} · {{ $placesMax }} max.</p>
        </div>
        <div aria-hidden="true" class="flex flex-col items-center gap-1">
          <div class="h-1.5 w-4/5 rounded-full bg-gradient-to-r from-black/5 via-black/25 to-black/5"></div>
          <p class="text-[0.6875rem] font-semibold tracking-[0.3em] text-second uppercase">Écran</p>
        </div>

        {{-- CFA-RES-003 / CFA-RES-009 : sièges occupés et hors service désactivés ; colonne vide = allée --}}
        <div class="-mx-1 overflow-x-auto px-1 py-1">
          <div data-plan @if ($compact) data-compact @endif role="group" aria-label="Sièges de la salle" aria-describedby="aide-plan" class="mx-auto flex w-fit flex-col gap-[3px] sm:gap-1.5">
            @foreach ($plan as $rangee)
              <div class="flex items-center gap-[2px] sm:gap-1.5" role="group" aria-label="Rang {{ $rangee['lettre'] }}">
                <span class="w-4 shrink-0 text-center text-[0.75rem] font-semibold text-second" aria-hidden="true">{{ $rangee['lettre'] }}</span>
                @foreach ($rangee['cases'] as $siege)
                  @if ($siege)
                    @php($pris = !$siege->actSie || isset($occupes[$siege->idSie]))
                    <input type="checkbox" name="sieges[]" value="{{ $siege->idSie }}" class="siege" data-libelle="{{ $siege->libelle() }}"
                           aria-label="Rang {{ $siege->ranSie }}, siège {{ $siege->numSie }}{{ $siege->typSie === 'pmr' ? ', place PMR' : '' }}{{ $pris ? ', occupé' : '' }}"
                           @disabled($pris) @checked(isset($choisis[$siege->idSie]))>
                  @else
                    <span class="allee" aria-hidden="true"></span>
                  @endif
                @endforeach
              </div>
            @endforeach
          </div>
        </div>
        <p id="aide-plan" class="sr-only">Coche les sièges de ton choix. Les sièges occupés ne peuvent pas être choisis.</p>
        <ul class="flex flex-wrap justify-center gap-x-5 gap-y-1 text-[0.8125rem] text-second" aria-label="Légende">
          <li class="flex items-center gap-1.5"><span class="siege" aria-hidden="true"></span>Libre</li>
          <li class="flex items-center gap-1.5"><span class="siege" data-siege="choisi" aria-hidden="true"></span>Ta place</li>
          <li class="flex items-center gap-1.5"><span class="siege" data-siege="occupe" aria-hidden="true"></span>Occupé</li>
        </ul>
        <div class="flex flex-col gap-0.5 border-t border-black/10 px-1 pt-3">
          <p class="text-[0.9375rem]">Tes places : <span class="font-semibold" aria-live="polite" data-champ="sieges">Aucun siège choisi</span></p>
          {{-- CFA-RES-004 : message « 10 places maximum », ou erreur renvoyée par le serveur --}}
          <p data-message-plan role="status" class="text-[0.875rem] font-semibold text-rouge empty:hidden">{{ $errors->first('sieges') ?: $errors->first('reduit') }}</p>
        </div>
      </section>

      {{-- CFA-RES-005 : plein tarif = sièges choisis – places au tarif réduit --}}
      <div class="flex flex-col rounded-[18px] bg-white">
        <div class="flex flex-wrap items-center justify-between gap-4 border-black/10 p-4 not-first:border-t">
          <div><p class="font-semibold">Plein tarif</p><p class="text-[0.9375rem] text-second">{{ \App\Models\Tarif::euros($prix['plein']->centimes()) }}</p></div>
          <output class="w-29 text-center font-semibold tabular-nums" data-champ="quantitePlein">{{ $prix['nbPlein'] }}</output>
        </div>
        <div class="flex flex-wrap items-center justify-between gap-4 border-black/10 p-4 not-first:border-t">
          <div><p class="font-semibold">Tarif réduit</p><p class="text-[0.9375rem] text-second">{{ \App\Models\Tarif::euros($prix['reduit']->centimes()) }} · étudiant, moins de 18 ans</p></div>
          <div class="flex items-center rounded-full bg-fond">
            <button type="button" data-pas="-1" aria-label="Retirer une place, Tarif réduit" class="appui flex size-11 items-center justify-center rounded-full text-xl font-semibold hover:bg-black/5 aria-disabled:cursor-not-allowed aria-disabled:opacity-35 aria-disabled:hover:bg-transparent">−</button>
            <output class="w-7 text-center font-semibold tabular-nums" aria-live="polite" data-champ="quantiteReduit">{{ $prix['nbReduit'] }}</output>
            <button type="button" data-pas="1" aria-label="Ajouter une place, Tarif réduit" class="appui flex size-11 items-center justify-center rounded-full text-xl font-semibold hover:bg-black/5 aria-disabled:cursor-not-allowed aria-disabled:opacity-35 aria-disabled:hover:bg-transparent">+</button>
          </div>
        </div>
      </div>

      <div class="flex flex-wrap items-center justify-between gap-4">
        <p class="text-[1.375rem] font-semibold">Total : <span aria-live="polite" data-champ="total">{{ \App\Models\Tarif::euros($prix['total']) }}</span></p>
        <div class="flex w-full flex-wrap gap-3 sm:w-auto">
          <a href="{{ route('films.show', $seance->idFil) }}#seances" class="appui inline-flex min-h-11 grow items-center justify-center rounded-full bg-black/5 px-6 text-center font-semibold hover:bg-black/10 sm:grow-0">Retour</a>
          <button id="continuer" type="submit" class="appui inline-flex min-h-11 grow items-center justify-center rounded-full bg-rouge px-6 text-center font-semibold text-white hover:bg-rouge-fonce sm:grow-0 disabled:cursor-not-allowed disabled:bg-black/10 disabled:text-second">Continuer</button>
        </div>
      </div>
      @guest
        <p class="-mt-4 text-right text-[0.875rem] text-second">Tu devras te connecter pour valider tes places.</p>
      @endguest
    </form>
  </div>
  <script src="{{ asset('js/reservation.js') }}"></script>
@endsection
