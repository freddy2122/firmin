
@extends('layouts.index')

@section('content')
    


<section class="container my-5">
    <div class="row">
        <!-- Image du livre -->
        <div class="col-md-5">
            <img src="https://d1rluokkqqu56n.cloudfront.net/wpapp/uploads/2019/12/22122654/TABLE-LIVRES.jpeg.webp" class="img-fluid shadow rounded" alt="Livre détail">
        </div>

        <!-- Description du livre -->
        <div class="col-md-7">
            <h2 class="mb-3">Réussir en Business</h2>
            <p class="text-muted">
                Ce livre vous donne les bases solides pour comprendre le monde des affaires, 
                lancer votre entreprise et éviter les erreurs fréquentes des débutants.
            </p>
            <p class="fw-bold">
                <span class="text-muted text-decoration-line-through">10 000 FCFA / </span>
                <span class="text-danger fs-4 ms-2">7 500 FCFA</span>
            </p>
            <button class="btn btn-danger btn-lg mt-3"> Acheter Maintenant</button>
        </div>
    </div>
</section>


@endsection