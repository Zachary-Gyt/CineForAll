{{-- Photo de la personne, ou ses initiales tant que phoPer est vide. La taille vient de l'attribut class. --}}
@props(['personne'])
@if ($personne->phoPer)
  <img src="{{ asset($personne->phoPer) }}" alt="" {{ $attributes->merge(['class' => 'rounded-full object-cover']) }}>
@else
  <span aria-hidden="true" {{ $attributes->merge(['class' => 'flex items-center justify-center rounded-full bg-black/10 font-semibold text-second']) }}>{{ $personne->initiales() }}</span>
@endif
