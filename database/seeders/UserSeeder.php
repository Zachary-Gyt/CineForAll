<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Comptes de démonstration (UC04, UC05). Les mots de passe respectent CFA-UTI-002
 * (8 caractères minimum, lettre et chiffre).
 *   admin@cineforall.test / Admin1234   (rôle admin)
 *   lea.martin@cineforall.test / Membre1234, etc. (rôle client)
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Comptes créés il y a 3 mois, pour que leurs notes (datées des 60 derniers jours) soient cohérentes
        $inscription = date('Y-m-d H:i:s', strtotime('-90 days'));
        $mdpMembre = Hash::make('Membre1234');

        $users = [[
            'name' => 'Admin', 'first_name' => 'CinéForAll', 'email' => 'admin@cineforall.test',
            'password' => Hash::make('Admin1234'), 'role' => 'admin',
        ]];

        $membres = [
            ['Martin', 'Léa'], ['Durand', 'Thomas'], ['Bernard', 'Camille'], ['Petit', 'Hugo'],
            ['Moreau', 'Inès'], ['Garcia', 'Lucas'], ['Roux', 'Chloé'], ['Fournier', 'Nathan'],
            ['Girard', 'Manon'], ['Benali', 'Yanis'], ['Lefèvre', 'Sarah'], ['Bonnet', 'Mathis'],
        ];
        foreach ($membres as [$nom, $prenom]) {
            $users[] = [
                'name' => $nom, 'first_name' => $prenom,
                'email' => self::email($prenom, $nom),
                'password' => $mdpMembre, 'role' => 'client',
            ];
        }

        foreach ($users as &$u) {
            $u['email_verified_at'] = $inscription;
            $u['created_at'] = $inscription;
            $u['updated_at'] = $inscription;
        }
        unset($u);
        DB::table('users')->insert($users);
    }

    /** « Léa », « Lefèvre » → lea.lefevre@cineforall.test */
    private static function email(string $prenom, string $nom): string
    {
        $ascii = fn ($s) => strtolower(strtr($s, ['é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e', 'É' => 'e',
            'à' => 'a', 'â' => 'a', 'î' => 'i', 'ï' => 'i', 'ô' => 'o', 'ù' => 'u', 'û' => 'u', 'ç' => 'c']));

        return $ascii($prenom) . '.' . $ascii($nom) . '@cineforall.test';
    }
}
