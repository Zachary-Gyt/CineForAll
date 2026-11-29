<?php

namespace App\Http\Controllers;

use App\DAO\Film_DAO;
use App\DAO\Region_DAO;
use Illuminate\View\View;

class AccueilController extends Controller
{
    public function __construct(
        private Film_DAO $filmDao,
        private Region_DAO $regionDao,
    ) {}

    public function index(): View
    {
        $aLAffiche = $this->filmDao->aLAffiche();
        $regions = $this->regionDao->avecNombreCinemas();

        return view('accueil', [
            'carrousel'  => $aLAffiche->take(4),          // le 1er est « À la une »
            'aLAffiche'  => $aLAffiche->take(6),
            'mieuxNotes' => $this->filmDao->mieuxNotes(5),
            'sorties'    => $this->filmDao->prochainesSorties(),
            'metropole'  => $regions->reject->estOutreMer(),
            'outreMer'   => $regions->filter->estOutreMer(),
        ]);
    }
}
