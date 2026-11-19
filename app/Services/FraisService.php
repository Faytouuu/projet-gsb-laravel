<?php

namespace App\Services;

use App\Models\Frais;

class FraisService
{
    public function getListFrais(){
        $liste = Frais::query()->where('id_visiteur', '=', $id_visiteur)->get();
        return $liste;
    }
}
