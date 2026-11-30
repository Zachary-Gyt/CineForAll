<?php

namespace App\DAO;

use App\Models\User;

class User_DAO
{
    /**
     * UC04 : crée un compte membre (rôle « client » par défaut en base).
     * Le mot de passe est haché automatiquement par le cast « hashed » du modèle (bcrypt).
     * created_at est rempli par Laravel (CFA-UTI-003).
     */
    public function creer(string $prenom, string $nom, string $email, string $motDePasse): User
    {
        return User::create([
            'first_name' => $prenom,
            'name'       => $nom,
            'email'      => $email,
            'password'   => $motDePasse,
        ]);
    }
}
