@extends('layouts.master')

@section('content')
    <div class="container">
        <h1>Liste des fiches de frais</h1>
    </div>
    <table class="table table-bordered table-striped">
        <thead>
        <tr>
            <th>Mois</th>
            <th>Montant saisi</th>
            <th>Nb justificatifs</th>
            <th>Montant validé</th>
            <th>Etat</th>
            <th>Modifier</th>
        </tr>
        </thead>
        @foreach($fiches as $frais)
            <tr>
                <td>{{$emp->mois}}</td>
                <td>{{$emp->montant}}</td>
                <td>{{$emp->nbjustificatifs}}</td>
                <td>{{$emp->montantvalide}}</td>
                <td>{{$emp->etat}}</td>
                <td>{{$emp->modifier}}</td>
            </tr>
        @endforeach
    </table>
@endsection
