
@extends('layouts.master')

@section('content')
    <h1 class="mt-4 mb-3">Authentification</h1>

    <form method="POST" action="{{ url('/authentifier') }}">
        @csrf
        <div class="card bg-light">
            <div class="card-body">
                <div class="mb-1">
                    <label for="login" class="form-label small mb-1">Identifiant</label>
                    <input type="text" id="login" name="login"
                           class="form-control form-control-sm w-50"
                           placeholder="votre identifiant">
                </div>

                <div class="mb-3">
                    <label for="pwd" class="form-label small mb-1">Mot de passe</label>
                    <input type="password" id="pwd" name="pwd"
                           class="form-control form-control-sm w-50"
                           placeholder="votre mot de passe">
                </div>

                <hr>

                <button type="submit" class="btn btn-primary btn-sm">Se connecter</button>
                <a href="{{ url('/') }}" class="btn btn-secondary btn-sm">Annuler</a>
            </div>
        </div>
    </form>

    @if(isset($erreur))
        <div class="alert alert-danger mt-3" role="alert">
            {{ $erreur }}
        </div>
    @endif
@endsection
