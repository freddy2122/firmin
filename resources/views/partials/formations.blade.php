@extends('layouts.index')

@section('content')
<style>
    .custom-card {
        display: block;
        background: #fff;
        border: none;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        color: #333;
        text-decoration: none;
        transition: all 0.3s ease;
    }



    .custom-card .card-title,
    .custom-card .card-text {
        transition: color 0.3s ease;
    }
</style>
<div class="container">
    <div class="row">
        <div class="col-md-4"></div>
        <div class="col-md-4  text-center">
            <h1>Formations</h1>
            <div>N'attends pas que tout soit parfait pour agir. </br> Le courage d'avancer ouvre des portes invisibles.</div>
            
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
                    <h3>Retrouvez toutes les formations ci-dessous</h3>

                    <p class="mt-30">Decouvrez nos formations en cliquant ci-dessous.</p>
                </div>



            </div>
        </div>

        <!-- Partie droite : Vidéo -->
        <div class="col-md-8 text-center">
            <div class="ratio ratio-16x9">
                <!-- Exemple avec une vidéo YouTube -->
                <iframe width="100%" height="430" src="https://www.youtube.com/embed/hhlEQGsqqp0?si=esuG-JklpbG5JhUr"
                    title="Vidéo de présentation"
                    allowfullscreen></iframe>
            </div>
        </div>

    </div>
</section>

<section class="intro-news-area section-padding-100-0 mb-70">
    <div class="container">
        <div class="row justify-content-center">
            <!-- Intro News Tabs Area -->
            <div class="col-12 col-lg-12">
                <div class="intro-news-tab">

                    <!-- Intro News Filter -->
                    <div class="intro-news-filter d-flex justify-content-between text-center">
                        <h6>Toutes nos formations</h6>
                        <nav>
                            <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                <a class="nav-item nav-link active" id="nav1" data-toggle="tab" href="#nav-1" role="tab" aria-controls="nav-1" aria-selected="true">Entreprenariat</a>
                                <a class="nav-item nav-link" id="nav2" data-toggle="tab" href="#nav-2" role="tab" aria-controls="nav-2" aria-selected="false">Immobilier</a>
                                <a class="nav-item nav-link" id="nav3" data-toggle="tab" href="#nav-3" role="tab" aria-controls="nav-3" aria-selected="false">Investissement en bourse</a>

                            </div>
                        </nav>
                    </div>

                    <div class="tab-content" id="nav-tabContent">

                        <div class="tab-pane fade show active" id="nav-1" role="tabpanel" aria-labelledby="nav1">
                            <div class="row">
                                <div class="col-md-4 mb-4 ">
                                    <a href="#" class="card text-center  custom-card h-100 ">
                                        <div class="card-body d-flex flex-column justify-content-center">

                                            <div class="card-text">Comment demarrer un business de A a Z sans capital.</div>
                                        </div>
                                    </a>
                                </div>

                                <!-- Card 2 -->
                                <div class="col-md-4 mb-4 ">
                                    <a href="#" class="card text-center custom-card h-100">
                                        <div class="card-body d-flex flex-column justify-content-center">

                                            <div class="card-text">Comment lancer un business sans quitter son emploi.</div>
                                        </div>
                                    </a>
                                </div>

                                <!-- Card 3 -->
                                <div class="col-md-4 mb-4 ">
                                    <a href="#" class="card text-center custom-card h-100">
                                        <div class="card-body d-flex flex-column justify-content-center">

                                            <div class="card-text">Comment lancer et reussir un business de location meuble.</div>
                                        </div>
                                    </a>
                                </div>

                                <div class="col-md-4 mb-4 ">
                                    <a href="#" class="card text-center custom-card h-100">
                                        <div class="card-body d-flex flex-column justify-content-center">

                                            <div class="card-text">Comment se concentrer pour exceller.</div>
                                        </div>
                                    </a>
                                </div>

                                <div class="col-md-4 mb-4 ">
                                    <a href="#" class="card text-center custom-card h-100">
                                        <div class="card-body d-flex flex-column justify-content-center">

                                            <div class="card-text">Comment augmenter ses ventes et multiplier son chiffre d'affaire par 10.</div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="nav-2" role="tabpanel" aria-labelledby="nav2">
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="#" class="card text-center custom-card h-100">
                                        <div class="card-body d-flex flex-column justify-content-center">

                                            <div class="card-text">Comment lancer et reussir un business de location meuble.</div>
                                        </div>
                                    </a>
                                </div>

                            </div>
                        </div>

                        <div class="tab-pane fade" id="nav-3" role="tabpanel" aria-labelledby="nav3">
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="#" class="card text-center custom-card h-100">
                                        <div class="card-body d-flex flex-column justify-content-center">

                                            <div class="card-text">Comment investir a la BRVM.</div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>



                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection