@extends('layouts.app')

@section('titre', 'Créer un compte')

@section('contenu')
  <div class="mx-auto flex w-full max-w-md flex-col gap-6 px-4 pt-10">
    <div class="flex flex-col gap-1">
      <h1 class="text-[2rem] leading-tight">Créer un compte</h1>
      <p class="text-second">Gratuit, et tu peux réserver tout de suite après.</p>
    </div>

    <form action="{{ route('inscription') }}" method="post" novalidate class="flex flex-col gap-4 rounded-[18px] bg-white p-5 sm:p-6">
      @csrf
      <div class="grid gap-4 sm:grid-cols-2">
        <x-champ nom="prenom" libelle="Prénom" autocomplete="given-name" />
        <x-champ nom="nom" libelle="Nom" autocomplete="family-name" />
      </div>
      <x-champ nom="email" libelle="Adresse e-mail" type="email" autocomplete="email" inputmode="email" autocapitalize="off" spellcheck="false" />
      <x-champ nom="password" libelle="Mot de passe" type="password" autocomplete="new-password" aide="Au moins 8 caractères, avec une lettre et un chiffre." />
      <x-champ nom="password_confirmation" libelle="Confirmer le mot de passe" type="password" autocomplete="new-password" />

      <button type="submit" class="appui mt-2 inline-flex min-h-12 w-full items-center justify-center rounded-full bg-rouge px-6 font-semibold text-white hover:bg-rouge-fonce">Créer mon compte</button>
    </form>

    <p class="text-center text-[0.9375rem] text-second">Déjà un compte ? <a href="{{ route('connexion', array_filter(['retour' => $retour])) }}" class="appui inline-flex min-h-11 items-center font-semibold text-rouge hover:underline">Se connecter</a></p>
  </div>
@endsection
