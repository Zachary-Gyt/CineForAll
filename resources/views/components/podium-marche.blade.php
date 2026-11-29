{{-- Une marche du podium « Mieux notés ». Affichage 4-2-1-3-5, mais le DOM reste dans l'ordre 1 à 5 pour les lecteurs d'écran. --}}
@props(['film', 'rang'])
@php
  // [ordre d'affichage, largeur de l'affiche, hauteur et couleurs de la marche]
  [$ordre, $largeur, $marche] = [
    1 => ['order-3', 'max-w-28', 'h-36 sm:h-44 bg-rouge text-white text-3xl sm:text-4xl'],
    2 => ['order-2', 'max-w-24', 'h-28 sm:h-36 bg-[#DDE1E7] text-[#4B5563] text-2xl sm:text-3xl'],
    3 => ['order-4', 'max-w-24', 'h-22 sm:h-28 bg-[#E7B48A] text-[#7A3E0E] text-2xl sm:text-3xl'],
    4 => ['order-1', 'max-w-20', 'h-16 sm:h-20 bg-white text-second shadow-[0_1px_3px_rgb(0_0_0/0.08)] text-xl sm:text-2xl'],
    5 => ['order-5', 'max-w-20', 'h-11 sm:h-14 bg-white text-second shadow-[0_1px_3px_rgb(0_0_0/0.08)] text-xl sm:text-2xl'],
  ][$rang];
@endphp
<li class="{{ $ordre }} min-w-0 flex-1">
  <a href="{{ route('films.show', $film->idFil) }}" class="appui group flex flex-col items-center text-center">
    <span class="flex w-full flex-col items-center">
      <img src="{{ asset($film->affFil) }}" alt="" width="300" height="450" loading="lazy" class="aspect-[2/3] w-full {{ $largeur }} rounded-lg object-cover shadow-[0_6px_18px_rgb(0_0_0/0.18)] transition-transform motion-safe:group-hover:-translate-y-1">
      <span class="mt-2 line-clamp-2 w-full text-[0.75rem] leading-snug font-semibold sm:text-[0.9375rem]">{{ $film->titFil }}</span>
      <span class="mt-0.5 flex items-center gap-1 text-[0.8125rem] text-second tabular-nums"><svg viewBox="0 0 24 24" class="size-3.5 shrink-0 text-rouge" fill="currentColor" aria-hidden="true"><path d="M12 2.5l2.9 6.1 6.6.8-4.9 4.6 1.3 6.6L12 17.3l-5.9 3.3 1.3-6.6-4.9-4.6 6.6-.8z"/></svg>{{ $film->moyenneTexte() }}<span class="sr-only"> sur 5 de moyenne</span></span>
    </span>
    <span class="mt-2 flex w-full justify-center rounded-t-xl pt-2 font-titre font-semibold tabular-nums {{ $marche }}">{{ $rang }}<span class="sr-only">{{ $rang === 1 ? 're' : 'e' }} place</span></span>
  </a>
</li>
