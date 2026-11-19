<?php

namespace App\Http\Controllers;

use App\Services\FraisService;
use Illuminate\Http\Request;

class FraisController extends Controller
{
    public function listFrais(){
        $service = new FraisService();
        $id_visiteur = session('id_visiteur');
        $fiches = $service->getListFrais($id_visiteur);
        return view('listFrais', compact('fiches'));
    }
}
