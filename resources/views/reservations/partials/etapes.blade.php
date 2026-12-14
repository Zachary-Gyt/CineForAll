{{-- Indicateur des 3 étapes de la réservation (B.11). Attend $etape : 1, 2 ou 3. --}}
@php($noms = [1 => 'Places', 2 => 'Vérification', 3 => 'Confirmation'])
<ol class="flex flex-wrap gap-x-5 gap-y-2" aria-label="Étapes de la réservation">
  @foreach ($noms as $n => $nom)
    <li class="flex items-center gap-2" @if ($n === $etape) aria-current="step" @endif>
      @if ($n < $etape || $etape === 3)
        <span class="flex size-6 items-center justify-center rounded-full bg-rouge text-white"><svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span>
      @else
        <span class="flex size-6 items-center justify-center rounded-full {{ $n === $etape ? 'bg-rouge text-white' : 'bg-black/10' }} text-[0.8125rem] font-semibold">{{ $n }}</span>
      @endif
      <span class="text-[0.9375rem] {{ $n === $etape ? 'font-semibold' : 'text-second' }}">@if ($n < $etape)<span class="sr-only">Étape terminée : </span>@endif{{ $nom }}</span>
    </li>
  @endforeach
</ol>
