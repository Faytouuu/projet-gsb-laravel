<?php

namespace App\Services;


use App\Http\Controllers\Controller;
use App\Models\Visiteur;
use Illuminate\Support\Facades\Session;

class VisiteurService extends Controller
{
    public function signIn($login, $pwd)
    {
        $visiteur = Visiteur::query()->where('login_visiteur', '=', $login)->first();

        if ($visiteur && $visiteur->pwd_visiteur == $pwd) {
            Session::put('id_visiteur', $visiteur->id_visiteur);
            Session::put('visiteur', "$visiteur->prenom_visiteur $visiteur->nom_visiteur");
            return true;
        }
        return false;
    }
    public function signOut(){
    Session::remove('id_visiteur');
    }
}
