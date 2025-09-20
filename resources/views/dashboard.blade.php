@extends('layouts.dashboard')

@section('title', 'Tableau de bord')

@section('content')
    <div class="card p-6">
        <p class="text-lg text-secondary">Bienvenue sur ton vrai dashboard <span class="text-primary text-xl">🎉</span></p>
    </div>

    {{-- Exemple d'autres cartes ou contenus --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-6">
        <div class="card p-6">
            <h2 class="text-xl font-semibold text-secondary mb-4">Statistiques Rapides</h2>
            <p>Quelques données importantes ici.</p>
        </div>
        <div class="card p-6">
            <h2 class="text-xl font-semibold text-secondary mb-4">Notifications Récentes</h2>
            <ul>
                <li class="mb-2">Nouvel utilisateur enregistré.</li>
                <li>Mise à jour du profil de Jean.</li>
            </ul>
        </div>
        <div class="card p-6">
            <h2 class="text-xl font-semibold text-secondary mb-4">Tâches en Cours</h2>
            <p>Rien pour l'instant !</p>
        </div>
    </div>
@endsection