<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'first_name',
        'email',
        'password',
    ];
    // 'role' n'est volontairement pas fillable : un visiteur ne doit pas pouvoir
    // s'inscrire en admin via le formulaire. On l'affecte explicitement.

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function estAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // EFFECTUE : un utilisateur a 0,n réservations
    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class, 'user_id');
    }

    // NOTER : un utilisateur note 0,n films (valNot, comNot, datNot sur le pivot)
    public function filmsNotes()
    {
        return $this->belongsToMany(Film::class, 'noter', 'user_id', 'idFil')
            ->withPivot('valNot', 'comNot', 'datNot');
    }
}
