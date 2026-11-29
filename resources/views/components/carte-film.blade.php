{{-- Carte affiche + titre + ligne d'info. Usage : <x-carte-film :film="$film" /> ou :info="'2024 · Ken'" --}}
@props(['film', 'info' => null, 'titre' => 'h3'])
<a href="{{ route('films.show', $film->idFil) }}" {{ $attributes->merge(['class' => 'appui group block']) }}>
  <img src="{{ asset($film->affFil) }}" alt="" width="300" height="450" loading="lazy" class="aspect-[2/3] w-full rounded-xl object-cover shadow-[0_2px_12px_rgb(0_0_0/0.12)] transition-transform motion-safe:group-hover:scale-[1.02]">
  <{{ $titre }} class="mt-3 font-sans text-[0.9375rem] leading-snug font-semibold tracking-normal">{{ $film->titFil }}</{{ $titre }}>
  <p class="text-[0.8125rem] text-second">{{ $info ?? $film->genrePrincipal() . ' · ' . $film->dureeTexte() }}</p>
</a>
