@extends('layouts.index') {{-- Ou votre layout de base --}}

@section('content')
<div class="container text-center py-5">
    <h1 class="mb-4">Paiement Réussi !</h1>
    <p class="lead">{{ $message }}</p>
    <div class="my-4">
        <i class="fas fa-check-circle fa-5x text-success"></i>
    </div>
    <a href="{{ url('/') }}" class="btn btn-primary-custom mt-3">Retour à l'accueil</a>
    {{-- Vous pouvez aussi offrir un lien direct pour télécharger le livre ici si la logique le permet --}}
</div>
@endsection