<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * 27 films réels : classiques, films récents et 2 sorties à venir (16/12/2026).
 * Remplit film, classer (genres), realise et joue (avec le personnage).
 *
 * affFil = chemin de l'affiche dans public/ : déposer les images dans public/IMG/affiches/
 * avec le nom indiqué (ou afficher une image par défaut si le fichier n'existe pas).
 * Les 3 films d'animation n'ont volontairement pas d'acteurs (JOUE est en 0,n côté FILM).
 */
class FilmSeeder extends Seeder
{
    public const FILMS = [
        [
            'tit' => 'Intouchables', 'dur' => 112, 'dat' => '2011-11-02', 'age' => 0, 'img' => 'intouchables',
            'syn' => 'Après un accident de parapente, Philippe, riche aristocrate devenu tétraplégique, engage comme aide à domicile Driss, un jeune de banlieue tout juste sorti de prison. Entre ces deux hommes que tout oppose naît une amitié aussi improbable que solide.',
            'gen' => ['Comédie', 'Drame'], 'rea' => ['nakache', 'toledano'],
            'cast' => [['sy', 'Driss'], ['cluzet', 'Philippe']],
        ],
        [
            'tit' => 'Le Fabuleux Destin d\'Amélie Poulain', 'dur' => 122, 'dat' => '2001-04-25', 'age' => 0, 'img' => 'amelie-poulain',
            'syn' => 'À Montmartre, Amélie, jeune serveuse rêveuse, décide d\'améliorer en secret la vie des gens qui l\'entourent. Jusqu\'au jour où elle croise Nino, un jeune homme qui collectionne les photos d\'identité abandonnées.',
            'gen' => ['Comédie', 'Romance'], 'rea' => ['jeunet'],
            'cast' => [['tautou', 'Amélie Poulain'], ['kassovitz', 'Nino Quincampoix']],
        ],
        [
            'tit' => 'La Haine', 'dur' => 98, 'dat' => '1995-05-31', 'age' => 12, 'img' => 'la-haine',
            'syn' => 'Au lendemain d\'une nuit d\'émeutes en banlieue, Vinz, Hubert et Saïd errent pendant vingt-quatre heures entre leur cité et Paris. Vinz a récupéré l\'arme d\'un policier et jure de s\'en servir si leur ami blessé ne survit pas.',
            'gen' => ['Drame', 'Policier'], 'rea' => ['kassovitz'],
            'cast' => [['cassel', 'Vinz'], ['kounde', 'Hubert'], ['taghmaoui', 'Saïd']],
        ],
        [
            'tit' => 'Anatomie d\'une chute', 'dur' => 151, 'dat' => '2023-08-23', 'age' => 0, 'img' => 'anatomie-d-une-chute',
            'syn' => 'Un homme est retrouvé mort au pied de son chalet isolé. Sa femme, romancière, est soupçonnée puis jugée : le procès dissèque leur couple sous le regard de leur fils malvoyant, seul témoin du drame.',
            'gen' => ['Drame', 'Thriller'], 'rea' => ['triet'],
            'cast' => [['huller', 'Sandra Voyter'], ['arlaud', 'Vincent Renzi']],
        ],
        [
            'tit' => 'Le Comte de Monte-Cristo', 'dur' => 178, 'dat' => '2024-06-28', 'age' => 0, 'img' => 'le-comte-de-monte-cristo',
            'syn' => 'Victime d\'un complot le jour de ses noces, Edmond Dantès est enfermé sans procès au château d\'If. Quatorze ans plus tard, il s\'évade, découvre un trésor et revient sous une nouvelle identité pour se venger.',
            'gen' => ['Aventure', 'Historique'], 'rea' => ['delapatelliere', 'delaporte'],
            'cast' => [['niney', 'Edmond Dantès'], ['bouillon', 'Fernand de Morcerf'], ['demoustier', 'Mercédès Herrera']],
        ],
        [
            'tit' => 'Les Trois Mousquetaires : D\'Artagnan', 'dur' => 121, 'dat' => '2023-04-05', 'age' => 0, 'img' => 'les-trois-mousquetaires-d-artagnan',
            'syn' => 'Jeune Gascon fougueux monté à Paris, d\'Artagnan se lie d\'amitié avec les mousquetaires Athos, Porthos et Aramis et se retrouve au cœur d\'un complot qui menace la couronne de France.',
            'gen' => ['Aventure', 'Action', 'Historique'], 'rea' => ['bourboulon'],
            'cast' => [['civil', 'D\'Artagnan'], ['cassel', 'Athos'], ['green', 'Milady de Winter']],
        ],
        [
            'tit' => 'L\'Amour ouf', 'dur' => 166, 'dat' => '2024-10-16', 'age' => 0, 'img' => 'l-amour-ouf',
            'syn' => 'Dans le nord de la France des années 1980, Jackie et Clotaire tombent amoureux au lycée. La violence et la prison les séparent, mais leur histoire refuse de s\'éteindre.',
            'gen' => ['Drame', 'Romance'], 'rea' => ['lellouche'],
            'cast' => [['civil', 'Clotaire'], ['exarchopoulos', 'Jackie']],
        ],
        [
            'tit' => 'Inception', 'dur' => 148, 'dat' => '2010-07-21', 'age' => 0, 'img' => 'inception',
            'syn' => 'Dom Cobb est un voleur capable de dérober des secrets enfouis dans les rêves. On lui propose une mission inverse : implanter une idée dans l\'esprit de l\'héritier d\'un empire industriel.',
            'gen' => ['Science-fiction', 'Action', 'Thriller'], 'rea' => ['nolan'],
            'cast' => [['dicaprio', 'Dom Cobb'], ['gordonlevitt', 'Arthur'], ['cotillard', 'Mal'], ['hardy', 'Eames']],
        ],
        [
            'tit' => 'Interstellar', 'dur' => 169, 'dat' => '2014-11-05', 'age' => 0, 'img' => 'interstellar',
            'syn' => 'Alors que la Terre se meurt, un ancien pilote rejoint une expédition qui franchit un trou de ver à la recherche d\'une planète habitable, en laissant derrière lui ses enfants.',
            'gen' => ['Science-fiction', 'Drame', 'Aventure'], 'rea' => ['nolan'],
            'cast' => [['mcconaughey', 'Cooper'], ['hathaway', 'Amelia Brand'], ['chastain', 'Murph adulte']],
        ],
        [
            'tit' => 'Oppenheimer', 'dur' => 180, 'dat' => '2023-07-19', 'age' => 0, 'img' => 'oppenheimer',
            'syn' => 'Le parcours du physicien J. Robert Oppenheimer, de la direction du projet Manhattan et de la mise au point de la première bombe atomique aux auditions qui mettront en cause sa loyauté.',
            'gen' => ['Drame', 'Historique'], 'rea' => ['nolan'],
            'cast' => [['murphy', 'J. Robert Oppenheimer'], ['blunt', 'Kitty Oppenheimer'], ['damon', 'Leslie Groves'], ['downeyjr', 'Lewis Strauss']],
        ],
        [
            'tit' => 'Dune', 'dur' => 155, 'dat' => '2021-09-15', 'age' => 0, 'img' => 'dune',
            'syn' => 'Fils du duc Leto, Paul Atréides suit sa famille sur Arrakis, planète désertique où se récolte l\'Épice, la ressource la plus précieuse de l\'univers. Trahi, il trouve refuge auprès du peuple fremen.',
            'gen' => ['Science-fiction', 'Aventure'], 'rea' => ['villeneuve'],
            'cast' => [['chalamet', 'Paul Atréides'], ['ferguson', 'Dame Jessica'], ['isaac', 'Duc Leto Atréides'], ['zendaya', 'Chani']],
        ],
        [
            'tit' => 'Dune : Deuxième partie', 'dur' => 166, 'dat' => '2024-02-28', 'age' => 0, 'img' => 'dune-deuxieme-partie',
            'syn' => 'Réfugié parmi les Fremen avec sa mère, Paul Atréides apprend leur mode de vie aux côtés de Chani et prépare sa revanche contre les Harkonnen, tout en redoutant la guerre sainte que lui annoncent ses visions.',
            'gen' => ['Science-fiction', 'Aventure', 'Action'], 'rea' => ['villeneuve'],
            'cast' => [['chalamet', 'Paul Atréides'], ['zendaya', 'Chani'], ['ferguson', 'Dame Jessica'], ['butler', 'Feyd-Rautha Harkonnen']],
        ],
        [
            'tit' => 'Barbie', 'dur' => 114, 'dat' => '2023-07-19', 'age' => 0, 'img' => 'barbie',
            'syn' => 'Barbie mène une vie parfaite à Barbieland jusqu\'à ce que des questions existentielles la poussent à partir dans le monde réel, accompagnée de Ken.',
            'gen' => ['Comédie', 'Fantastique'], 'rea' => ['gerwig'],
            'cast' => [['robbie', 'Barbie'], ['gosling', 'Ken']],
        ],
        [
            'tit' => 'Parasite', 'dur' => 132, 'dat' => '2019-06-05', 'age' => 0, 'img' => 'parasite',
            'syn' => 'Membre après membre, une famille pauvre de Séoul parvient à se faire embaucher au service d\'une riche famille. Mais le stratagème va déraper.',
            'gen' => ['Thriller', 'Drame'], 'rea' => ['bong'],
            'cast' => [['song', 'Kim Ki-taek'], ['choi', 'Kim Ki-woo'], ['cho', 'Park Yeon-kyo']],
        ],
        [
            'tit' => 'Le Voyage de Chihiro', 'dur' => 125, 'dat' => '2002-04-10', 'age' => 0, 'img' => 'le-voyage-de-chihiro',
            'syn' => 'En route vers leur nouvelle maison, Chihiro et ses parents pénètrent dans un monde peuplé d\'esprits. Ses parents changés en cochons, la fillette doit travailler dans un établissement de bains pour les sauver.',
            'gen' => ['Animation', 'Fantastique', 'Familial'], 'rea' => ['miyazaki'],
            'cast' => [],
        ],
        [
            'tit' => 'Coco', 'dur' => 105, 'dat' => '2017-11-29', 'age' => 0, 'img' => 'coco',
            'syn' => 'Miguel rêve de devenir musicien malgré l\'interdiction de sa famille. Le jour de la fête des morts, il se retrouve au pays des ancêtres et part sur les traces de son arrière-arrière-grand-père.',
            'gen' => ['Animation', 'Familial', 'Aventure'], 'rea' => ['unkrich', 'molina'],
            'cast' => [],
        ],
        [
            'tit' => 'Vice-versa 2', 'dur' => 96, 'dat' => '2024-06-19', 'age' => 0, 'img' => 'vice-versa-2',
            'syn' => 'Riley devient adolescente et de nouvelles émotions, menées par Anxiété, s\'installent dans son esprit et bousculent Joie et ses compagnons.',
            'gen' => ['Animation', 'Familial', 'Comédie'], 'rea' => ['mann'],
            'cast' => [],
        ],
        [
            'tit' => 'Gran Torino', 'dur' => 116, 'dat' => '2009-02-25', 'age' => 0, 'img' => 'gran-torino',
            'syn' => 'Walt Kowalski, vétéran de la guerre de Corée, veuf et bougon, voit son quartier changer. Il se lie malgré lui avec ses jeunes voisins hmong, menacés par un gang.',
            'gen' => ['Drame'], 'rea' => ['eastwood'],
            'cast' => [['eastwood', 'Walt Kowalski'], ['vang', 'Thao']],
        ],
        [
            'tit' => 'Joker', 'dur' => 122, 'dat' => '2019-10-09', 'age' => 12, 'img' => 'joker',
            'syn' => 'À Gotham, Arthur Fleck, comique raté et isolé, sombre peu à peu dans la folie et la violence jusqu\'à devenir le Joker.',
            'gen' => ['Drame', 'Thriller'], 'rea' => ['phillips'],
            'cast' => [['phoenix', 'Arthur Fleck'], ['deniro', 'Murray Franklin'], ['beetz', 'Sophie Dumond']],
        ],
        [
            'tit' => 'Titanic', 'dur' => 194, 'dat' => '1998-01-07', 'age' => 0, 'img' => 'titanic',
            'syn' => 'En 1912, à bord du paquebot réputé insubmersible, Rose, jeune femme de la haute société, tombe amoureuse de Jack, un artiste sans le sou, quelques jours avant le naufrage.',
            'gen' => ['Drame', 'Romance', 'Historique'], 'rea' => ['cameron'],
            'cast' => [['dicaprio', 'Jack Dawson'], ['winslet', 'Rose DeWitt Bukater']],
        ],
        [
            'tit' => 'Avatar', 'dur' => 162, 'dat' => '2009-12-16', 'age' => 0, 'img' => 'avatar',
            'syn' => 'Sur la lune Pandora, Jake Sully, ancien marine paraplégique, pilote un corps d\'avatar pour infiltrer le peuple na\'vi, avant de devoir choisir son camp.',
            'gen' => ['Science-fiction', 'Aventure', 'Action'], 'rea' => ['cameron'],
            'cast' => [['worthington', 'Jake Sully'], ['saldana', 'Neytiri'], ['weaver', 'Grace Augustine']],
        ],
        [
            'tit' => 'Get Out', 'dur' => 104, 'dat' => '2017-05-03', 'age' => 12, 'img' => 'get-out',
            'syn' => 'Chris, jeune photographe noir, part rencontrer la famille de sa petite amie Rose. Derrière un accueil un peu trop chaleureux se cachent des intentions inquiétantes.',
            'gen' => ['Horreur', 'Thriller'], 'rea' => ['peele'],
            'cast' => [['kaluuya', 'Chris Washington'], ['williams', 'Rose Armitage']],
        ],
        [
            'tit' => 'La La Land', 'dur' => 128, 'dat' => '2017-01-25', 'age' => 0, 'img' => 'la-la-land',
            'syn' => 'À Los Angeles, Mia, aspirante actrice, et Sebastian, pianiste de jazz, tombent amoureux tout en poursuivant leurs rêves.',
            'gen' => ['Comédie musicale', 'Romance'], 'rea' => ['chazelle'],
            'cast' => [['gosling', 'Sebastian'], ['stone', 'Mia']],
        ],
        [
            'tit' => 'Top Gun : Maverick', 'dur' => 131, 'dat' => '2022-05-25', 'age' => 0, 'img' => 'top-gun-maverick',
            'syn' => 'Après plus de trente ans de service, Pete « Maverick » Mitchell revient former un groupe de jeunes pilotes d\'élite pour une mission périlleuse, parmi lesquels le fils de son ancien coéquipier.',
            'gen' => ['Action'], 'rea' => ['kosinski'],
            'cast' => [['cruise', 'Pete « Maverick » Mitchell'], ['teller', 'Bradley « Rooster » Bradshaw'], ['connelly', 'Penny Benjamin']],
        ],
        [
            'tit' => 'Le Seigneur des anneaux : La Communauté de l\'anneau', 'dur' => 178, 'dat' => '2001-12-19', 'age' => 0, 'img' => 'le-seigneur-des-anneaux-1',
            'syn' => 'Le hobbit Frodon hérite d\'un anneau maléfique convoité par le seigneur des ténèbres Sauron. Accompagné de huit compagnons, il part le détruire.',
            'gen' => ['Fantastique', 'Aventure'], 'rea' => ['jackson'],
            'cast' => [['wood', 'Frodon Sacquet'], ['mckellen', 'Gandalf'], ['mortensen', 'Aragorn']],
        ],
        // --- Prochaines sorties (dates françaises annoncées, à vérifier avant la démo) ---
        [
            'tit' => 'Avengers : Doomsday', 'dur' => 165, 'dat' => '2026-12-16', 'age' => 0, 'img' => 'avengers-doomsday',
            'syn' => 'Les Avengers et de nouveaux alliés venus de tout le multivers doivent s\'unir face à une menace sans précédent : Victor von Doom.',
            'gen' => ['Action', 'Aventure', 'Science-fiction'], 'rea' => ['arusso', 'jrusso'],
            'cast' => [['downeyjr', 'Victor von Doom'], ['hemsworth', 'Thor'], ['evans', 'Steve Rogers / Captain America']],
        ],
        [
            'tit' => 'Dune : Troisième partie', 'dur' => 151, 'dat' => '2026-12-16', 'age' => 0, 'img' => 'dune-troisieme-partie',
            'syn' => 'Des années après sa prise de pouvoir, Paul Atréides règne en empereur. Mais les complots se multiplient contre lui et ses visions de l\'avenir se font de plus en plus sombres.',
            'gen' => ['Science-fiction', 'Aventure', 'Action'], 'rea' => ['villeneuve'],
            'cast' => [['chalamet', 'Paul Atréides'], ['zendaya', 'Chani'], ['pattinson', 'Scytale']],
        ],
    ];

    public function run(): void
    {
        $idGen = DB::table('genre')->pluck('idGen', 'libGen')->all();
        $idPer = PersonneSeeder::ids();

        foreach (self::FILMS as $f) {
            $idFil = DB::table('film')->insertGetId([
                'titFil' => $f['tit'],
                'synFil' => $f['syn'],
                'durFil' => $f['dur'],
                'datFil' => $f['dat'],
                'affFil' => 'IMG/affiches/' . $f['img'] . '.jpg',
                'ageFil' => $f['age'],
            ], 'idFil');

            DB::table('classer')->insert(array_map(
                fn ($g) => ['idFil' => $idFil, 'idGen' => $idGen[$g]], $f['gen']));

            DB::table('realise')->insert(array_map(
                fn ($p) => ['idFil' => $idFil, 'idPer' => $idPer[$p]], $f['rea']));

            if ($f['cast']) {
                DB::table('joue')->insert(array_map(
                    fn ($c) => ['idFil' => $idFil, 'idPer' => $idPer[$c[0]], 'perJou' => $c[1]], $f['cast']));
            }
        }
    }
}
