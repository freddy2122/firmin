@extends('layouts.index')

@section('content')
<section class="container my-5">
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold">Podcast : Réussir à tout prix</h1>
        <p class="lead text-muted">
            Des conseils pratiques en entrepreneuriat, business et investissement par 
            Monyévèdo Firmin TOVODOUNON, CEO de EIG Groupe.
        </p>
        <hr class="mx-auto" style="width: 60px; border-top: 3px solid #dc3545;">
    </div>

    <div class="row justify-content-center">
        <!-- Episode 1 -->
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="ratio ratio-16x9">
                    <iframe width="100%" height="200px" src="https://www.youtube.com/embed/hhlEQGsqqp0?si=esuG-JklpbG5JhUr"
                            title="Épisode 1 : Comment lancer son entreprise"
                            allowfullscreen></iframe>
                </div>
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title mt-3">Poadcast 001 : Comment nous avons perdu de l’argent… qui ne nous appartenait pas ?</h5>
                    <p class="text-muted small mb-2">
                        Publié le 14 déc. 2024 | Durée : 6 min
                    </p>
                    <p class="card-text mb-3">
                        Dans cet épisode, Monyévèdo Firmin TOVODOUNON vous emmène dans les coulisses d'une expérience marquante.
                    </p>
                    <a href="#" class="btn btn-danger text-white mt-auto">S'abonner à la newsletter</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
