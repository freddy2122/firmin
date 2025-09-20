@extends('layouts.index')

@section('content')

<style>
    /* Styles améliorés pour les cartes */
    .fixed-img {
        height: 250px;
        width: 100%;
        object-fit: cover;
        border-radius: 8px 8px 0 0;
    }

    .book-card {
        transition: all 0.3s ease;
        border: none;
        border-radius: 12px;
        overflow: hidden;
        background: #fff;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .book-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
    }

    .book-card img {
        transition: transform 0.4s ease;
    }

    .book-card:hover img {
        transform: scale(1.08);
    }

    .btn-download {
        border-radius: 8px;
        font-weight: 500;
        padding: 10px 20px;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
        text-align: center;
    }

    .btn-primary-custom {
        background: linear-gradient(135deg, #000 0%, #333 100%);
        border: none;
        color: white;
    }

    .btn-primary-custom:hover {
        background: linear-gradient(135deg, #333 0%, #555 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
    }

    .btn-secondary-custom {
        background: linear-gradient(135deg, #d60000 0%, #ff0000 100%);
        border: none;
        color: white;
    }

    .btn-secondary-custom:hover {
        transform: translateY(-2px);
        color: white;
    }

    .card-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 0.75rem;
        line-height: 1.3;
    }

    .card-text {
        font-size: 0.9rem;
        line-height: 1.5;
        color: #6c757d;
    }

    .badge-new {
        position: absolute;
        top: 15px;
        right: 15px;
        background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%);
        color: white;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 500;
        z-index: 2;
    }

    @media (max-width: 768px) {
        .fixed-img {
            height: 200px;
        }

        .card-title {
            font-size: 1rem;
        }

        .btn-download {
            padding: 8px 16px;
            font-size: 0.9rem;
        }
    }

    @media (max-width: 576px) {
        .fixed-img {
            height: 180px;
        }

        .book-card:hover {
            transform: translateY(-4px);
        }
    }

    .section-title {
        font-size: 2.5rem;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 3rem;
        position: relative;
    }

    .section-title::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 4px;
        background: linear-gradient(135deg, #d60000 0%, #ff0000 100%);
        border-radius: 2px;
    }

    .hero-contact-area {
        position: relative;
        min-height: 400px;
    }

    .hero-contact-area::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1;
    }

    .hero-contact-area .container-fluid {
        position: relative;
        z-index: 2;
    }

    .fade-in-up {
        opacity: 0;
        transform: translateY(30px);
        animation: fadeInUp 0.8s ease forwards;
    }

    @keyframes fadeInUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .book-card:nth-child(1) { animation-delay: 0.1s; }
    .book-card:nth-child(2) { animation-delay: 0.2s; }
    .book-card:nth-child(3) { animation-delay: 0.3s; }
</style>

<!-- Hero Section -->
<div class="hero-contact-area bg-overlay clearfix" style="background-image: url('https://business-cool.com/wp-content/uploads/2021/07/livre-article.jpeg')">
    <div class="container-fluid h-100">
        <div class="row h-100 align-items-center">
            <div class="col-12 col-lg-8">
                <div class="post-content text-white">
                    <h1 class="post-title display-4 font-weight-bold mb-4"> Livres pour Réussir</h1>
                    <p class="lead mt-3 mb-4">
                        Découvrez une sélection de livres inspirants sur l'entrepreneuriat, le business et l'investissement.
                        Chaque ouvrage est choisi pour vous donner les clés du succès et transformer vos idées en résultats concrets.
                    </p>
                    <div class="d-flex align-items-center mt-4">
                        <span class="badge badge-danger p-2 mr-3" style="font-size: 0.9rem;">Nouveautés</span>
                        <span class="post-date" style="font-size: 1.1rem;">Sélection exclusive</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Livres Section -->
<section class="container my-5 py-4">
    <h2 class="section-title text-center"> Nos Livres à Découvrir</h2>
    <div class="row justify-content-center">
        @foreach($livres as $livre)
            <div class="col-12 col-sm-6 col-lg-4 mb-4">
                <div class="card h-100 book-card fade-in-up position-relative">
                    @if($livre->is_gratuit)
                        <span class="badge-new">Gratuit</span>
                    @endif

                    <img src="{{ $livre->image ? asset($livre->image) : '/img/core-img/default-book.jpg' }}"
                         class="fixed-img"
                         alt="{{ $livre->titre }}">

                    <div class="card-body d-flex flex-column p-4">
                        <h6 class="card-title">{{ $livre->titre }}</h6>

                        <p class="card-text flex-grow-1 mb-3">
                            {{ \Illuminate\Support\Str::words($livre->description, 10, '...') }}
                        </p>

                        @if(!$livre->is_gratuit)
                            <p class="mb-3">
                                @if($livre->prix_promo && $livre->prix > $livre->prix_promo)
                                    <span class="text-muted text-decoration-line-through me-2">
                                        {{ number_format($livre->prix, 2) }} FCFA
                                    </span>
                                    /
                                    <span class="text-danger fw-bold">
                                        {{ number_format($livre->prix_promo, 2) }} FCFA
                                    </span>
                                @else
                                    <span class="fw-bold">
                                        {{ number_format($livre->prix, 2) }} FCFA
                                    </span>
                                @endif
                            </p>
                        @endif

                        <div class="d-grid gap-2 mt-auto">
                            @if($livre->is_gratuit)
                                <a href="{{ asset($livre->pdf_gratuit) }}"
                                   class="btn btn-download btn-primary-custom w-100"
                                   target="_blank"
                                   download>
                                   Télécharger
                                </a>
                            @else
                               
                                
                               <form action="{{ route('livres.acheter', $livre->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-download btn-secondary-custom w-100">
                                        Acheter
                                    </button>
                                </form>

                               @error('fedapay')
            <p class="mt-4 text-red-600 font-semibold">{{ $message }}</p>
            @enderror

                            @endif
                        </div>
                    </div>
                </div>
            </div>

        @endforeach

        @if($livres->isEmpty())
            <p class="text-center">Aucun livre disponible pour le moment.</p>
        @endif
    </div>
</section>

<!-- Modal d'achat -->


@endsection
