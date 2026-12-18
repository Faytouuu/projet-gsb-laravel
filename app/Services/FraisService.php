<?php

namespace App\Services;

use App\Exceptions\UserException;
use App\Models\Etat;
use App\Models\Frais;
use Illuminate\Database\QueryException;

class FraisService
{
    public function getListFrais($id_visiteur){
        try {
            $liste = Frais::query()
                ->select('Frais.*', 'Etat.lib_etat')
                ->join('Etat', 'Etat.id_etat', '=', 'Frais.id_etat')
                ->where('id_visiteur', '=', $id_visiteur)
                ->get();
            return $liste;
        } catch (QueryException $exception) {
            $userMessage = "Erreur d'accès à la base de données";
            throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
        }
    }

    public function getListEtats(){
        try {
            $liste = Etat::query()->get();
            return $liste;
        } catch (QueryException $exception) {
            $userMessage = "Erreur d'accès à la base de données";
            throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
        }
    }

    public function saveFrais(Frais $frais){
        try {
            $frais->save();
        } catch (QueryException $exception) {
            $userMessage = "Erreur d'accès à la base de données";
            throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
        }
    }

    public function deleteFrais($id){
        try {
            $frais = Frais::query()->find($id);
            $frais->delete();
        } catch (QueryException $exception) {
            if ($exception->getCode() == 23000) {
                $userMessage = "Impossible de supprimer une fiche avec des frais saisis";
            } else {
                $userMessage = "Erreur de suppression dans la base de données";
            }
            throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
        }
    }

    public function getFrais($id){
        try {
            $frais = Frais::query()->find($id);
            if (!$frais) {
                throw new UserException("Cette fiche de frais n'existe pas.");
            }
            return $frais;
        } catch (QueryException $exception) {
            $userMessage = "Erreur d'accès à la base de données";
            throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
        }
    }
}
