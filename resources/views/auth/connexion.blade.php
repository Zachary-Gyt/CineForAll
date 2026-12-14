@extends('layouts.app')

@section('titre', 'Connexion')

@section('contenu')
  <div class="mx-auto flex w-full max-w-md flex-col gap-6 px-4 pt-10">
    <div class="flex flex-col gap-1">
      <h1 class="text-[2rem] leading-tight">Connexion</h1>
      {{-- UC06 5a : le visiteur arrive ici après avoir choisi ses places --}}
      @if (str_contains(session('url.intended', ''), '/reservation/'))
        <p class="text-second">Connecte-toi pour finaliser ta réservation : tes places sont gardées.</p>
      @else
        <p class="text-second">Connecte-toi pour réserver tes séances.</p>
      @endif
    </div>

    {{-- novalidate : messages en français sous chaque champ plutôt que les bulles du navigateur --}}
    <form action="{{ route('connexion') }}" method="post" novalidate class="flex flex-col gap-4 rounded-[18px] bg-white p-5 sm:p-6">
      @csrf
      @error('connexion')
        <p role="alert" class="rounded-xl bg-rouge/10 px-4 py-3 text-[0.9375rem] font-semibold text-rouge">{{ $message }}</p>
      @enderror

      <x-champ nom="email" libelle="Adresse e-mail" type="email" autocomplete="email" inputmode="email" autocapitalize="off" spellcheck="false" />
      <x-champ nom="password" libelle="Mot de passe" type="password" autocomplete="current-password" />

      <button type="submit" class="appui mt-2 inline-flex min-h-12 w-full items-center justify-center rounded-full bg-rouge px-6 font-semibold text-white hover:bg-rouge-fonce">Se connecter</button>
    </form>

    <p class="text-center text-[0.9375rem] text-second">Pas encore de compte ? <a href="{{ route('inscription', array_filter(['retour' => $retour])) }}" class="appui inline-flex min-h-11 items-center font-semibold text-rouge hover:underline">Créer un compte</a></p>
  </div>
@endsection
