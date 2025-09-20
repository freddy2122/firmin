@extends('layouts.index') {{-- Ou votre layout de base --}}

@section('content')
<div class="container text-center py-5">
    <h1 class="mb-4">Paiement Annulé</h1>
    <p class="lead">{{ $message }}</p>
    <div class="my-4">
        <i class="fas fa-times-circle fa-5x text-danger"></i>
    </div>
    <a href="{{ url('/livres') }}" class="btn btn-secondary-custom mt-3">Voir les autres livres</a>
</div>
@endsection