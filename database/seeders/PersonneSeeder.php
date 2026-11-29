<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Acteurs et réalisateurs. La clé du tableau sert à les relier aux films dans FilmSeeder.
 * Les personnes sont insérées dans l'ordre du générique : comme JOUE n'a pas de colonne
 * d'ordre, trier le casting par idPer donne l'ordre de saisie (CFA-CAT-002).
 * phoPer reste vide : prévoir une silhouette par défaut dans les vues.
 * Une date de naissance inconnue est laissée à NULL plutôt qu'inventée.
 */
class PersonneSeeder extends Seeder
{
    public const PERSONNES = [
        // clé => [prénom, nom, sexe, naissance, biographie]
        'nakache'     => ['Olivier', 'Nakache', 'H', '1973-04-15', 'Réalisateur et scénariste français, il signe tous ses films en duo avec Éric Toledano.'],
        'toledano'    => ['Éric', 'Toledano', 'H', '1971-07-03', 'Réalisateur et scénariste français, coréalisateur d\'Intouchables avec Olivier Nakache.'],
        'sy'          => ['Omar', 'Sy', 'H', '1978-01-20', 'Acteur français révélé à la télévision, premier acteur noir récompensé par le César du meilleur acteur.'],
        'cluzet'      => ['François', 'Cluzet', 'H', '1955-09-21', 'Acteur français, César du meilleur acteur pour Ne le dis à personne.'],
        'jeunet'      => ['Jean-Pierre', 'Jeunet', 'H', '1953-09-03', 'Réalisateur français à l\'univers visuel très reconnaissable.'],
        'tautou'      => ['Audrey', 'Tautou', 'F', '1976-08-09', 'Actrice française devenue célèbre dans le monde entier grâce au rôle d\'Amélie Poulain.'],
        'kassovitz'   => ['Mathieu', 'Kassovitz', 'H', '1967-08-03', 'Acteur et réalisateur français ; il a reçu le prix de la mise en scène à Cannes pour La Haine.'],
        'cassel'      => ['Vincent', 'Cassel', 'H', '1966-11-23', 'Acteur français à la carrière internationale, révélé par La Haine.'],
        'kounde'      => ['Hubert', 'Koundé', 'H', '1970-12-30', 'Acteur français révélé par La Haine.'],
        'taghmaoui'   => ['Saïd', 'Taghmaoui', 'H', '1973-07-19', 'Acteur français révélé par La Haine, qui a ensuite tourné aux États-Unis.'],
        'triet'       => ['Justine', 'Triet', 'F', '1978-07-17', 'Réalisatrice française, Palme d\'or 2023 pour Anatomie d\'une chute.'],
        'huller'      => ['Sandra', 'Hüller', 'F', '1978-04-30', 'Actrice allemande, également remarquée dans Toni Erdmann.'],
        'arlaud'      => ['Swann', 'Arlaud', 'H', '1981-11-30', 'Acteur français, César du meilleur acteur pour Petit Paysan.'],
        'delapatelliere' => ['Alexandre', 'de La Patellière', 'H', null, 'Réalisateur et scénariste français, souvent associé à Matthieu Delaporte.'],
        'delaporte'   => ['Matthieu', 'Delaporte', 'H', null, 'Réalisateur et scénariste français, coauteur du Prénom.'],
        'niney'       => ['Pierre', 'Niney', 'H', '1989-03-13', 'Acteur français, ancien pensionnaire de la Comédie-Française, César pour Yves Saint Laurent.'],
        'bouillon'    => ['Bastien', 'Bouillon', 'H', null, 'Acteur français, César du meilleur espoir masculin pour La Nuit du 12.'],
        'demoustier'  => ['Anaïs', 'Demoustier', 'F', '1987-09-29', 'Actrice française, César de la meilleure actrice pour Alice et le Maire.'],
        'bourboulon'  => ['Martin', 'Bourboulon', 'H', null, 'Réalisateur français, auteur du diptyque Les Trois Mousquetaires.'],
        'civil'       => ['François', 'Civil', 'H', '1990-01-29', 'Acteur français de la nouvelle génération, à l\'affiche de nombreux succès populaires.'],
        'green'       => ['Eva', 'Green', 'F', '1980-07-06', 'Actrice française à la carrière internationale, James Bond girl dans Casino Royale.'],
        'lellouche'   => ['Gilles', 'Lellouche', 'H', '1972-07-05', 'Acteur et réalisateur français, réalisateur du Grand Bain et de L\'Amour ouf.'],
        'exarchopoulos' => ['Adèle', 'Exarchopoulos', 'F', '1993-11-22', 'Actrice française, Palme d\'or 2013 avec La Vie d\'Adèle.'],
        'nolan'       => ['Christopher', 'Nolan', 'H', '1970-07-30', 'Réalisateur britannique et américain, Oscar du meilleur réalisateur pour Oppenheimer.'],
        'dicaprio'    => ['Leonardo', 'DiCaprio', 'H', '1974-11-11', 'Acteur américain, Oscar du meilleur acteur pour The Revenant.'],
        'gordonlevitt' => ['Joseph', 'Gordon-Levitt', 'H', '1981-02-17', 'Acteur américain, passé par la télévision avant le cinéma.'],
        'cotillard'   => ['Marion', 'Cotillard', 'F', '1975-09-30', 'Actrice française, Oscar de la meilleure actrice pour La Môme.'],
        'hardy'       => ['Tom', 'Hardy', 'H', '1977-09-15', 'Acteur britannique, interprète de Mad Max et de Venom.'],
        'mcconaughey' => ['Matthew', 'McConaughey', 'H', '1969-11-04', 'Acteur américain, Oscar du meilleur acteur pour Dallas Buyers Club.'],
        'hathaway'    => ['Anne', 'Hathaway', 'F', '1982-11-12', 'Actrice américaine, Oscar de la meilleure actrice dans un second rôle pour Les Misérables.'],
        'chastain'    => ['Jessica', 'Chastain', 'F', '1977-03-24', 'Actrice américaine, Oscar de la meilleure actrice pour Dans les yeux de Tammy Faye.'],
        'murphy'      => ['Cillian', 'Murphy', 'H', '1976-05-25', 'Acteur irlandais, Oscar du meilleur acteur pour Oppenheimer.'],
        'blunt'       => ['Emily', 'Blunt', 'F', '1983-02-23', 'Actrice britannique, vue dans Le Diable s\'habille en Prada et Sans un bruit.'],
        'damon'       => ['Matt', 'Damon', 'H', '1970-10-08', 'Acteur et scénariste américain, Oscar du meilleur scénario pour Will Hunting.'],
        'downeyjr'    => ['Robert', 'Downey Jr.', 'H', '1965-04-04', 'Acteur américain, interprète d\'Iron Man, Oscar du meilleur second rôle pour Oppenheimer.'],
        'villeneuve'  => ['Denis', 'Villeneuve', 'H', '1967-10-03', 'Réalisateur québécois, auteur de Premier Contact et de Blade Runner 2049.'],
        'chalamet'    => ['Timothée', 'Chalamet', 'H', '1995-12-27', 'Acteur franco-américain révélé par Call Me by Your Name.'],
        'ferguson'    => ['Rebecca', 'Ferguson', 'F', '1983-10-19', 'Actrice suédoise, vue dans la saga Mission impossible.'],
        'isaac'       => ['Oscar', 'Isaac', 'H', '1979-03-09', 'Acteur américain d\'origine guatémaltèque, vu dans Star Wars.'],
        'zendaya'     => ['', 'Zendaya', 'F', '1996-09-01', 'Actrice et chanteuse américaine, révélée par la série Euphoria.'],
        'butler'      => ['Austin', 'Butler', 'H', '1991-08-17', 'Acteur américain, interprète d\'Elvis Presley dans Elvis.'],
        'gerwig'      => ['Greta', 'Gerwig', 'F', '1983-08-04', 'Actrice et réalisatrice américaine, autrice de Lady Bird et des Filles du docteur March.'],
        'robbie'      => ['Margot', 'Robbie', 'F', '1990-07-02', 'Actrice et productrice australienne.'],
        'gosling'     => ['Ryan', 'Gosling', 'H', '1980-11-12', 'Acteur canadien, vu dans Drive et Blade Runner 2049.'],
        'bong'        => ['Joon-ho', 'Bong', 'H', '1969-09-14', 'Réalisateur sud-coréen, Palme d\'or et Oscar du meilleur film pour Parasite.'],
        'song'        => ['Kang-ho', 'Song', 'H', '1967-01-17', 'Acteur sud-coréen, fidèle du cinéma de Bong Joon-ho.'],
        'cho'         => ['Yeo-jeong', 'Cho', 'F', '1981-02-10', 'Actrice sud-coréenne.'],
        'choi'        => ['Woo-shik', 'Choi', 'H', '1990-03-26', 'Acteur sud-coréen.'],
        'miyazaki'    => ['Hayao', 'Miyazaki', 'H', '1941-01-05', 'Réalisateur japonais de films d\'animation, cofondateur du studio Ghibli.'],
        'unkrich'     => ['Lee', 'Unkrich', 'H', '1967-08-08', 'Réalisateur américain du studio Pixar, auteur de Toy Story 3.'],
        'molina'      => ['Adrian', 'Molina', 'H', null, 'Scénariste et réalisateur américain du studio Pixar.'],
        'mann'        => ['Kelsey', 'Mann', 'H', null, 'Réalisateur américain du studio Pixar.'],
        'eastwood'    => ['Clint', 'Eastwood', 'H', '1930-05-31', 'Acteur et réalisateur américain, figure du western, Oscar du meilleur réalisateur pour Impitoyable.'],
        'vang'        => ['Bee', 'Vang', 'H', null, 'Acteur américain d\'origine hmong, révélé par Gran Torino.'],
        'phillips'    => ['Todd', 'Phillips', 'H', '1970-12-20', 'Réalisateur américain, auteur de Very Bad Trip.'],
        'phoenix'     => ['Joaquin', 'Phoenix', 'H', '1974-10-28', 'Acteur américain, Oscar du meilleur acteur pour Joker.'],
        'deniro'      => ['Robert', 'De Niro', 'H', '1943-08-17', 'Acteur américain, figure du cinéma de Martin Scorsese.'],
        'beetz'       => ['Zazie', 'Beetz', 'F', '1991-06-01', 'Actrice germano-américaine, vue dans la série Atlanta.'],
        'cameron'     => ['James', 'Cameron', 'H', '1954-08-16', 'Réalisateur canadien, auteur de Terminator, Titanic et Avatar.'],
        'winslet'     => ['Kate', 'Winslet', 'F', '1975-10-05', 'Actrice britannique, Oscar de la meilleure actrice pour The Reader.'],
        'worthington' => ['Sam', 'Worthington', 'H', '1976-08-02', 'Acteur australien, interprète de Jake Sully dans Avatar.'],
        'saldana'     => ['Zoe', 'Saldaña', 'F', '1978-06-19', 'Actrice américaine, vue dans Avatar et Les Gardiens de la Galaxie.'],
        'weaver'      => ['Sigourney', 'Weaver', 'F', '1949-10-08', 'Actrice américaine, inoubliable Ellen Ripley de la saga Alien.'],
        'peele'       => ['Jordan', 'Peele', 'H', '1979-02-21', 'Humoriste et réalisateur américain, Oscar du meilleur scénario original pour Get Out.'],
        'kaluuya'     => ['Daniel', 'Kaluuya', 'H', '1989-02-24', 'Acteur britannique, Oscar du meilleur second rôle pour Judas and the Black Messiah.'],
        'williams'    => ['Allison', 'Williams', 'F', '1988-04-13', 'Actrice américaine, révélée par la série Girls.'],
        'chazelle'    => ['Damien', 'Chazelle', 'H', '1985-01-19', 'Réalisateur franco-américain, plus jeune lauréat de l\'Oscar du meilleur réalisateur.'],
        'stone'       => ['Emma', 'Stone', 'F', '1988-11-06', 'Actrice américaine, Oscar de la meilleure actrice pour La La Land et Pauvres Créatures.'],
        'kosinski'    => ['Joseph', 'Kosinski', 'H', '1974-05-03', 'Réalisateur américain, auteur de Tron : L\'Héritage et Oblivion.'],
        'cruise'      => ['Tom', 'Cruise', 'H', '1962-07-03', 'Acteur et producteur américain, héros de la saga Mission impossible.'],
        'teller'      => ['Miles', 'Teller', 'H', '1987-02-20', 'Acteur américain révélé par Whiplash.'],
        'connelly'    => ['Jennifer', 'Connelly', 'F', '1970-12-12', 'Actrice américaine, Oscar du meilleur second rôle pour Un homme d\'exception.'],
        'jackson'     => ['Peter', 'Jackson', 'H', '1961-10-31', 'Réalisateur néo-zélandais de la trilogie du Seigneur des anneaux.'],
        'wood'        => ['Elijah', 'Wood', 'H', '1981-01-28', 'Acteur américain, interprète de Frodon.'],
        'mckellen'    => ['Ian', 'McKellen', 'H', '1939-05-25', 'Acteur britannique de théâtre et de cinéma, interprète de Gandalf et de Magneto.'],
        'mortensen'   => ['Viggo', 'Mortensen', 'H', '1958-10-20', 'Acteur américano-danois, interprète d\'Aragorn.'],
        'arusso'      => ['Anthony', 'Russo', 'H', '1970-02-03', 'Réalisateur américain, coréalisateur avec son frère Joe de plusieurs films Avengers.'],
        'jrusso'      => ['Joe', 'Russo', 'H', '1971-07-18', 'Réalisateur américain, coréalisateur avec son frère Anthony de plusieurs films Avengers.'],
        'hemsworth'   => ['Chris', 'Hemsworth', 'H', '1983-08-11', 'Acteur australien, interprète de Thor.'],
        'evans'       => ['Chris', 'Evans', 'H', '1981-06-13', 'Acteur américain, interprète de Captain America.'],
        'pattinson'   => ['Robert', 'Pattinson', 'H', '1986-05-13', 'Acteur britannique, révélé par Twilight, interprète de Batman.'],
    ];

    public function run(): void
    {
        $lignes = [];
        foreach (self::PERSONNES as [$prenom, $nom, $sexe, $naissance, $bio]) {
            $lignes[] = [
                'prePer' => $prenom,
                'nomPer' => $nom,
                'sexPer' => $sexe,
                'naiPer' => $naissance,
                'phoPer' => null,
                'bioPer' => $bio,
            ];
        }
        DB::table('personne')->insert($lignes);
    }

    /** Correspondance clé => idPer, à utiliser après le run(). */
    public static function ids(): array
    {
        $ids = DB::table('personne')->orderBy('idPer')->pluck('idPer')->all();

        return array_combine(array_keys(self::PERSONNES), $ids);
    }
}
