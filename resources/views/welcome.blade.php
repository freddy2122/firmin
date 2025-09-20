@extends('layouts.index')

@section('content')

<style>
    .blog-thumbnail .img {
        width: 100%;
        height: 328px;
        /* hauteur fixe */
        object-fit: cover;
        /* recadre sans déformer */
        border-radius: 8px;
        /* optionnel : coins arrondis */
    }
</style>

<div class="hero-area">
    <!-- Hero Post Slides -->
    <div class="hero-post-slides owl-carousel">

        <!-- Single Slide -->
        <div class="single-slide">
            <div class="container-fluid">
                <div class="row">
                    <!-- Single Blog Post Area -->
                    <div class="col-12 col-md-6">
                        <div class="single-blog-post style-1" data-animation="fadeInUpBig" data-delay="100ms" data-duration="1000ms">
                            <!-- Blog Thumbnail -->
                            <div class="blog-thumbnail bg-overlay">
                                <a href="#"><img src="img/core-img/f4.jpg" alt=""></a>
                            </div>

                            <!-- Blog Content -->
                            <div class="blog-content">

                                <a href="#" class="post-title">N'attends pas que tout soit parfait pour agir.</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <!-- Single Blog Post Area -->
                        <div class="single-blog-post style-1 mb-30" data-animation="fadeInUpBig" data-delay="300ms" data-duration="1000ms">
                            <!-- Blog Thumbnail -->
                            <div class="blog-thumbnail bg-overlay">
                                <a href="#"><img class="img" src="img/core-img/f2.jpg" alt=""></a>
                            </div>

                            <!-- Blog Content -->
                            <div class="blog-content">

                                <a href="#" class="post-title">Le courage d'avancer ouvre des portes invisibles.</a>
                            </div>
                        </div>
                        <!-- Single Blog Post Area -->
                        <div class="single-blog-post style-1" data-animation="fadeInUpBig" data-delay="500ms" data-duration="1000ms">
                            <!-- Blog Thumbnail -->
                            <div class="blog-thumbnail bg-overlay">
                                <a href="#"><img class="img" src="img/core-img/f3.jpg" alt=""></a>
                            </div>

                            <!-- Blog Content -->
                            <div class="blog-content">

                                <a href="#" class="post-title">Quand vous misez sur vos reves, vous esperez.</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Single Slide -->
        <div class="single-slide">
            <div class="container-fluid">
                <div class="row">
                    <!-- Single Blog Post Area -->
                    <div class="col-12 col-md-6">
                        <div class="single-blog-post style-1" data-animation="fadeInUpBig" data-delay="100ms" data-duration="1000ms">
                            <!-- Blog Thumbnail -->
                            <div class="blog-thumbnail bg-overlay">
                                <a href="#"><img src="img/core-img/f6.jpg" alt=""></a>
                            </div>

                            <!-- Blog Content -->
                            <div class="blog-content">

                                <a href="#" class="post-title">Quand vous misez sur vous-meme, vous assurez.</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <!-- Single Blog Post Area -->
                        <div class="single-blog-post style-1 mb-30" data-animation="fadeInUpBig" data-delay="300ms" data-duration="1000ms">
                            <!-- Blog Thumbnail -->
                            <div class="blog-thumbnail bg-overlay">
                                <a href="#"><img src="img/core-img/f5.jpg" alt=""></a>
                            </div>

                            <!-- Blog Content -->
                            <div class="blog-content">

                                <a href="#" class="post-title">Il en tient qu'a chacun  d'etre le heros de l'histoire de sa vie!</a>
                            </div>
                        </div>
                        <!-- Single Blog Post Area -->
                        <div class="single-blog-post style-1" data-animation="fadeInUpBig" data-delay="500ms" data-duration="1000ms">
                            <!-- Blog Thumbnail -->
                            <div class="blog-thumbnail bg-overlay">
                                <a href="#"><img class="img" src="img/core-img/f7.jpg" alt=""></a>
                            </div>

                            <!-- Blog Content -->
                            <div class="blog-content">

                                <a href="#" class="post-title">Sport results for the weekend games</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<section class="intro-news-area section-padding-100-0 mb-70">
    <div class="container">
        <div class="row justify-content-center">
            <!-- Intro News Tabs Area -->
            <div class="col-12 col-lg-8">
                <div class="intro-news-tab">

                    <!-- Intro News Filter -->
                    <div class="intro-news-filter d-flex justify-content-between">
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
                                <!-- Single News Area -->
                               <div class="col-12 col-sm-6">
                                    <div class="single-blog-post style-2 mb-5">
                                        <!-- Blog Thumbnail -->
                                        <div class="blog-thumbnail">
                                            <a href="#"><img style="height:200px" src="/img/core-img/ar.jpg" alt=""></a>
                                        </div>

                                        <!-- Blog Content -->
                                        <div class="blog-content">
                                            <a href="#" class="post-title">Le livre de l'entrepreneur</a>
                                        </div>
                                    </div>
                                </div>

                                <!-- Single News Area -->
                               <div class="col-12 col-sm-6">
                                    <div class="single-blog-post style-2 mb-5">
                                        <!-- Blog Thumbnail -->
                                        <div class="blog-thumbnail">
                                            <a href="#"><img style="height:200px" src="/img/core-img/so.jpg" alt=""></a>
                                        </div>

                                        <!-- Blog Content -->
                                        <div class="blog-content">
                                            <a href="#" class="post-title">Le livre de l'entrepreneur</a>
                                        </div>
                                    </div>
                                </div>

                               
                               
                               
                            </div>
                        </div>

                        <div class="tab-pane fade" id="nav-2" role="tabpanel" aria-labelledby="nav2">
                            <div class="row">
                                <!-- Single News Area -->
                                <div class="col-12 col-sm-6">
                                    <div class="single-blog-post style-2 mb-5">
                                        <!-- Blog Thumbnail -->
                                        <div class="blog-thumbnail">
                                            <a href="#"><img style="height:200px" src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTy8WjwYri36YykXh8ymU3QcPflNxMMRTOj3g&s" alt=""></a>
                                        </div>

                                        <!-- Blog Content -->
                                        <div class="blog-content">
                                            <a href="#" class="post-title">Le livre de l'entrepreneur</a>
                                        </div>
                                    </div>
                                </div>

                                <!-- Single News Area -->
                                <div class="col-12 col-sm-6">
                                    <div class="single-blog-post style-2 mb-5">
                                        <!-- Blog Thumbnail -->
                                        <div class="blog-thumbnail">
                                            <a href="#"><img style="height:200px" src="https://www.lecoindesentrepreneurs.fr/wp-content/uploads/2019/03/business-plan.jpg" alt=""></a>
                                        </div>

                                        <!-- Blog Content -->
                                        <div class="blog-content">
                                            <a href="#" class="post-title">Comment creer son business</a>
                                        </div>
                                    </div>
                                </div>
                                
                            </div>
                        </div>

                        <div class="tab-pane fade" id="nav-3" role="tabpanel" aria-labelledby="nav3">
                            <div class="row">
                                <!-- Single News Area -->
                                <div class="col-12 col-sm-6">
                                    <div class="single-blog-post style-2 mb-5">
                                        <!-- Blog Thumbnail -->
                                        <div class="blog-thumbnail">
                                            <a href="#"><img style="height:200px" src="https://www.umoatitres.org/wp-content/uploads/2018/03/logo_brvm-1.jpg" alt=""></a>
                                        </div>

                                        <!-- Blog Content -->
                                        <div class="blog-content">
                                            
                                            <a href="#" class="post-title">Comment investir sur BRVM</a>
                                        </div>
                                    </div>
                                </div>

                                <!-- Single News Area -->
                                <div class="col-12 col-sm-6">
                                    <div class="single-blog-post style-2 mb-5">
                                        <!-- Blog Thumbnail -->
                                        <div class="blog-thumbnail">
                                            <a href="#"><img style="height:200px" src="https://www.sikafinance.com/i/info/b/BRVM10_4a770dda-4758-42b3-8a42-525656d8ab4a_b.jpg" alt=""></a>
                                        </div>

                                        <!-- Blog Content -->
                                        <div class="blog-content">
                                            <a href="#" class="post-title">La Bourse regionale</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                     

                    </div>
                </div>
            </div>

            <!-- Sidebar Widget -->
            <div class="col-12 col-sm-9 col-md-6 col-lg-4">
                <div class="sidebar-area">

                    <!-- Newsletter Widget -->
                    <div class="single-widget-area newsletter-widget mb-30">
                        <h4>Abonnez-vous à notre newsletter</h4>
                        <form action="#" method="post">
                            <input type="email" name="nl-email" id="nlemail" placeholder="Votre E-mail">
                            <button type="submit" class="btn newsbox-btn w-100">Souscrire</button>
                        </form>
                       
                    </div>

                   

                </div>
            </div>
        </div>
    </div>
</section>

<section class="video-area bg-img bg-overlay bg-fixed" style="background-image: url(img/bg-img/eigcouv.png);">


    <!-- Video Slideshow -->
    <div class="video-slideshow py-5">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <!-- Video Slides -->
                    <div class="video-slides owl-carousel">

                        <!-- Single News Area -->
                        <div class="single-blog-post style-3">
                            <!-- Vignette vidéo -->
                            <div class="blog-thumbnail">
                                
                                <iframe width="100%" height="240" src="https://www.youtube.com/embed/hhlEQGsqqp0?si=esuG-JklpbG5JhUr" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                            </div>
                            <!-- Blog Content -->
                            <div class="blog-content">

                                <p class="post-title">Podcast 001 : Comment nous avons perdu de l’argent… qui ne nous appartenait pas ?</p>
                            </div>
                        </div>

                        <!-- Single News Area -->
                        <div class="single-blog-post style-3">
                            <!-- Blog Thumbnail -->
                            <div class="blog-thumbnail">
                                <iframe width="100%" height="240" src="https://www.youtube.com/embed/8MO_QzB9T04?si=hnKVcU5WklDOIQDO" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                            </div>

                            <!-- Blog Content -->
                            <div class="blog-content">

                                <p class="post-title">“On a gagné des millions pendant des années sans travailler”- Nasty Nesta, Olsen, Firmin & Beni </p>
                                
                            </div>
                        </div>

                        <!-- Single News Area -->
                        <div class="single-blog-post style-3">
                            <!-- Blog Thumbnail -->
                            <div class="blog-thumbnail">
                                <iframe width="100%" height="240" src="https://www.youtube.com/embed/EhPptDYXMIA?si=HcNRVHr1tKmQRAH1" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                            </div>

                            <!-- Blog Content -->
                            <div class="blog-content">

                                <p class="post-title">Philippe Simo révèle tout sur sa spiritualité, la gestion de ses finances et le business N*1 en 2025</p>

                            </div>
                        </div>

                        <!-- Single News Area -->
                        <div class="single-blog-post style-3">
                            <!-- Blog Thumbnail -->
                            <div class="blog-thumbnail">
                                <iframe width="100%" height="240" src="https://www.youtube.com/embed/3wNcAK40X7A?si=RhtYHg0ocQuh9rCs" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                            </div>

                            <!-- Blog Content -->
                            <div class="blog-content">

                                <p class="post-title">De 23.000 F de salaire à Entrepreneur à Succès : L'Histoire de TOVODOUNNON, Fondateur de l'EIG</p>

                            </div>
                        </div>

                        <!-- Single News Area -->
                        <div class="single-blog-post style-3">-->
                            <div class="blog-thumbnail">-->
                               <iframe width="100%" height="240" src="https://www.youtube.com/embed/R665dV6XfDM?si=5Ldn3t2g_Q_iUJ04" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                            </div>

                            <div class="blog-content">
                               
                                <p class="post-title">Firmin T: De 0 a multimillionnaire grâce au graphisme au Benin </p>

                            </div>
                        </div

                        <!-- Single News Area -->
                        <!--<div class="single-blog-post style-3">-->
                        <!--    <div class="blog-thumbnail">-->
                        <!--        <iframe width="100%" height="240" src="https://www.youtube.com/embed/g-_vUa6qmCQ?si=nrAT16rwdjq1TU5f" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>-->
                        <!--    </div>-->

                        <!--    <div class="blog-content">-->

                        <!--        <p class="post-title">Dow falls 287 points as trade war fears escalate</p>-->

                        <!--    </div>-->
                        <!--</div>-->

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>



<!-- <div class="big-add-area mb-100">
    <div class="container-fluid">
        <a href="#"><img src="img/bg-img/add2.png" alt=""></a>
    </div>
</div> -->



@endsection