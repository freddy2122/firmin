@extends('layouts.index')

@section('content')

<div class="container">
    <div class="row">
        <div class="col-md-4"></div>
        <div class="col-md-4 text-center">
            <h1>Coaching</h1>
            <div>Quand vous misez sur vos reves, vous esperez. </br>Quand vous misez sur vous meme, vous assurez.</div>
            
        </div>
        <div class="col-md-4"></div>
    </div>
</div>


<section class="container my-5">
    <div class="row align-items-center">

        <div class=" col-md-4  mb-4 mb-md-0">
            <div class="sidebar-area">

                <!-- Newsletter Widget -->
                <div class="single-widget-area newsletter-widget mb-30">
                    <h3>Vous n'etes plus seul</h3>

                    <div class="mt-30">Un accompagnement personnalise qui vous guide vers la reussite de votre business et l'attente de vos objectifs .</div>
                </div>

            </div>
        </div>

        <!-- Partie droite : Vidéo -->
        <div class="col-md-8 text-center">
            <div class="ratio ratio-16x9">
            <img src="/img/core-img/coach.jpg" alt="Image de présentation" class="img-fluid w-100 h-100 object-fit-cover">
        </div>
        </div>

    </div>
</section>
@if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

{{-- Nouvelle section pour les types de coaching --}}
<section class="container my-5 ">
    {{-- Offres de coaching personnalisées --}}
    <div class="text-center mb-5 my-5">
        <h2 class="fw-bold">Choisissez l’accompagnement qui vous propulse</h2>
        <p class="text-muted">Trouvez le type de coaching qui correspond à votre profil et vos objectifs — que vous soyez étudiant, professionnel ou entrepreneur.</p>
    </div>

    <div class="row justify-content-center"> {{-- Centrer les cartes --}}

        {{-- Carte pour le Coaching Étudiant --}}
      @foreach($offres as $offre)
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="card h-100 shadow-sm border-0 position-relative">
            {{-- Badge Prix --}}
            <span class="position-absolute top-0 end-0 m-2 py-2 badge bg-danger text-white">
                {{ number_format($offre->prix) }} FCFA
            </span>

            <div class="card-body text-center">
                {{-- Icône --}}
                <h6 class="card-title">{{ $offre->titre }}</h6>
                <p class="card-text">{{ $offre->description }}</p>

                <button class="btn btn-dark mt-3" 
                        data-bs-toggle="modal" 
                        data-bs-target="#reservationModal" 
                        data-offre-id="{{ $offre->id }}"
                        data-offre-prix="{{ $offre->prix }}"
                        data-offre-titre="{{ $offre->titre }}">
                    Réserver
                </button>
            </div>
        </div>
    </div>
    
    
        @endforeach

        {{-- Carte pour le Coaching Professionnel --}}
        <!--<div class="col-lg-4 col-md-6 mb-4">-->
        <!--    <div class="card h-100 shadow-sm border-0">-->
        <!--        <div class="card-body text-center">-->
        <!--            <i class="fa fa-briefcase fa-2x text-dark mb-3"></i> {{-- Icône professionnel --}}-->
        <!--            <h6 class="card-title">Coaching Professionnel</h6>-->
        <!--            <p class="card-text">Conçu pour les professionnels cherchant à avancer dans leur carrière, améliorer leurs performances ou résoudre des défis spécifiques.</p>-->
        <!--            <a href="" class="btn btn-dark mt-3">Réserver un Coaching</a>-->
        <!--        </div>-->
        <!--    </div>-->
        <!--</div>-->

        {{-- Carte pour le Coaching Entreprise --}}
        <!--<div class="col-lg-4 col-md-6 mb-4">-->
        <!--    <div class="card h-100 shadow-sm border-0">-->
        <!--        <div class="card-body text-center">-->
        <!--            <i class="fa fa-building fa-2x text-dark mb-3"></i> {{-- Icône entreprise --}}-->
        <!--            <h6 class="card-title">Offre business</h6>-->
        <!--            <p class="card-text">Pour les entreprises qui veulent améliorer la cohésion d'équipe, le leadership ou la stratégie de leurs dirigeants et managers.</p>-->
        <!--            <a href="" class="btn btn-dark mt-3">Réserver un Coaching</a> -->
        <!--        </div>-->
        <!--    </div>-->
        <!--</div>-->

    </div>
</section>

<!-- Modal de Réservation -->
<div class="modal fade" id="reservationModal" tabindex="-1" aria-labelledby="reservationModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('fedapay.checkout') }}">
            @csrf
            <input type="hidden" name="offre_id" id="modal_offre_id">
            <input type="hidden" name="prix" id="modal_offre_prix">

            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Réserver</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="name">Nom complet</label>
                        <input type="text" class="form-control" name="nom" required>
                    </div>

                    <div class="mb-3">
                        <label for="email">Adresse Email</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>

                    <div class="mb-3">
                        <label for="objectif">Votre objectif pour cette séance</label>
                        <textarea name="objectif" class="form-control" rows="4" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Payer maintenant</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Fin de la nouvelle section --}}


<script>
    const reservationModal = document.getElementById('reservationModal');
    reservationModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const offreId = button.getAttribute('data-offre-id');
        const prix = button.getAttribute('data-offre-prix');
        const titre = button.getAttribute('data-offre-titre');

        document.getElementById('modal_offre_id').value = offreId;
        document.getElementById('modal_offre_prix').value = prix;
        document.getElementById('modalTitle').innerText = `Réserver : ${titre}`;
    });
</script>

@endsection