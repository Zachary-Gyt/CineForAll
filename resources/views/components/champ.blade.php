{{--
  Champ de formulaire au style de la maquette : libellé, saisie, aide facultative, erreur sous le champ.
  Usage : <x-champ nom="email" libelle="Adresse e-mail" type="email" autocomplete="email" />
  Les mots de passe ne sont jamais réaffichés après une erreur.
--}}
@props(['nom', 'libelle', 'type' => 'text', 'aide' => null])
@php
  $erreur = $errors->first($nom);
  $aide = $erreur ? null : $aide;   // en cas d'erreur, le message remplace l'aide
  $decrit = trim(($aide ? "aide-$nom " : '') . ($erreur ? "erreur-$nom" : ''));
@endphp
<div class="flex flex-col gap-1.5">
  <label for="{{ $nom }}" class="text-[0.9375rem] font-semibold">{{ $libelle }}</label>
  <input id="{{ $nom }}" name="{{ $nom }}" type="{{ $type }}"
         @if ($type !== 'password') value="{{ old($nom) }}" @endif
         @if ($erreur) aria-invalid="true" @endif
         @if ($decrit) aria-describedby="{{ $decrit }}" @endif
         {{ $attributes->merge(['class' => 'h-12 w-full rounded-xl bg-fond px-4 text-base outline-offset-0 placeholder:text-second aria-invalid:bg-rouge/5 aria-invalid:outline-2 aria-invalid:outline-rouge']) }}>
  @if ($aide)
    <p id="aide-{{ $nom }}" class="text-[0.8125rem] text-second">{{ $aide }}</p>
  @endif
  @if ($erreur)
    <p id="erreur-{{ $nom }}" class="text-[0.875rem] text-rouge">{{ $erreur }}</p>
  @endif
</div>
