<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Title SEO -->
    <title>Réussir à tout prix | Entrepreneuriat, Business & Bourse - Monyévèdo Firmin TOVODOUNON</title>

    <!-- Meta Description SEO -->
    <meta name="description" content="Réussir à tout prix est une plateforme dédiée à l'entrepreneuriat, au business et à l'investissement en bourse. Fondée par Monyévèdo Firmin TOVODOUNON, CEO de EIG Groupe, elle vous inspire et vous guide vers la réussite.">

    <!-- Keywords (optionnel mais moins utilisé aujourd'hui) -->
    <meta name="keywords" content="entrepreneuriat, business, bourse, entreprendre, réussir, investissement, startup, Réussir à tout prix">

    <!-- Author -->
    <meta name="author" content="Monyévèdo Firmin TOVODOUNON, CEO de EIG Groupe">

    <!-- Open Graph (SEO pour Facebook & LinkedIn) -->
    <meta property="og:title" content="Réussir à tout prix | Entrepreneuriat, Business & Bourse">
    <meta property="og:description" content="Découvrez des conseils en entrepreneuriat, business et investissement avec Monyévèdo Firmin TOVODOUNON, CEO de EIG Groupe.">
    <meta property="og:image" content="https://reussiratoutprix.com/img/core-img/ll.png"> <!-- mets ton logo ou une image -->
    <meta property="og:url" content="https://reussiratoutprix.com">
    <meta property="og:type" content="website">

    <!-- Twitter Card (SEO pour Twitter/X) -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Réussir à tout prix | Entrepreneuriat, Business & Bourse">
    <meta name="twitter:description" content="Fondée par Monyévèdo Firmin TOVODOUNON, CEO de EIG Groupe. Suivez nos conseils pour réussir en entrepreneuriat et en bourse.">
    <meta name="twitter:image" content="https://reussiratoutprix.com/img/core-img/ll.png">

    <!-- Favicon -->
    <link rel="icon" href="/img/core-img/ll.png" type="image/png">
<script src="https://cdn.fedapay.com/checkout.js?v=1.1.7"></script>
    <!-- Stylesheet -->
    <link rel="stylesheet" href="style.css">

    <style>
        .vvv {
            height: 100px;
        }
        .classynav ul li.active > a {
    color: #dc3545 !important; /* rouge bootstrap */
    font-weight: 600;
}
.classynav ul li > a:hover {
    color: #dc3545;
    transition: color 0.3s;
}
    </style>

    <!-- Calendly widget styles & script (officiel) -->
    <link href="https://assets.calendly.com/assets/external/widget.css" rel="stylesheet">
    <script src="https://assets.calendly.com/assets/external/widget.js" async></script>

    <!-- Floating booking button -->
    <style>
        /* Container fixed bottom-left */
        .booking-fab {
            position: fixed;
            left: 80%;
            bottom: 20px;
            z-index: 1050;
            display: flex;
            align-items: center;
            gap: 10px;
            pointer-events: auto;
        }

        /* Round icon */
        .booking-fab .fab-btn {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: #dc3545;
            /* couleur principale (rouge bootstrap) */
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 18px rgba(220, 53, 69, 0.25);
            transition: transform .18s ease, box-shadow .18s ease, background .18s ease;
            cursor: pointer;
            border: none;
        }

        .booking-fab .fab-btn:focus {
            outline: 3px solid rgba(220, 53, 69, 0.18);
            outline-offset: 2px;
        }

        .booking-fab .fab-btn:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 26px rgba(220, 53, 69, 0.28);
        }

        /* Tooltip label */
        .booking-label {
            background: rgba(0, 0, 0, 0.8);
            color: #fff;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 0.95rem;
            white-space: nowrap;
            transform-origin: left center;
            transition: transform .16s ease, opacity .16s ease;
            opacity: 0;
            transform: translateX(-8px) scale(0.95);
            pointer-events: none;
        }

        /* show on hover for pointer devices */
        .booking-fab:hover .booking-label,
        .booking-fab:focus-within .booking-label {
            opacity: 1;
            transform: translateX(0) scale(1);
        }

        /* mobile: always hide tooltip (not useful), rely on icon tap */
        @media (max-width: 576px) {
            .booking-label {
                display: none;
            }

            .booking-fab {
                left: 14px;
                bottom: 14px;
            }

            .booking-fab .fab-btn {
                width: 50px;
                height: 50px;
            }
        }

        /* optional small bounce on appear */
        .booking-fab {
            animation: pop-in .35s cubic-bezier(.2, .8, .2, 1);
        }

        @keyframes pop-in {
            from {
                transform: translateY(14px) scale(.98);
                opacity: 0;
            }

            to {
                transform: translateY(0) scale(1);
                opacity: 1;
            }
        }
    </style>
</head>


<body>

    <div class="booking-fab" aria-hidden="false">
        <div class="booking-label" id="bookingLabel">Prendre rendez-vous</div>

        <button class="fab-btn" id="openCalendly" aria-label="Prendre rendez-vous avec Calendly" title="Prendre rendez-vous">
            <!-- Icône : Calendrier simple en SVG (tu peux remplacer par Bootstrap Icons ou FontAwesome) -->
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h.5A1.5 1.5 0 0 1 15 2.5v10A1.5 1.5 0 0 1 13.5 14H2.5A1.5 1.5 0 0 1 1 12.5v-10A1.5 1.5 0 0 1 2.5 1H3V.5a.5.5 0 0 1 .5-.5zM2.5 2A.5.5 0 0 0 2 2.5V3h12v-.5a.5.5 0 0 0-.5-.5H13v.5a.5.5 0 0 1-1 0V2H4v.5a.5.5 0 0 1-1 0V2H2.5z" />
            </svg>
        </button>
    </div>
    <!-- Preloader -->

    <div class="preloader d-flex align-items-center justify-content-center">
        <div class="lds-ellipsis">
            <div></div>
            <div></div>
            <div></div>
            <div></div>
        </div>
    </div>

    <!-- ##### Header Area Start ##### -->
    <header class="header-area">
        <!-- Navbar Area -->
        <div class="newsbox-main-menu">
            <div class="classy-nav-container breakpoint-off">
                <div class="container-fluid">
                    <!-- Menu -->
                    <nav class="classy-navbar justify-content-between" id="newsboxNav">

                        <!-- Nav brand -->
                        <a href="/" class="nav-brand"><img src="img/core-img/ll.png" alt=""></a>

                        <!-- Navbar Toggler -->
                        <div class="classy-navbar-toggler">
                            <span class="navbarToggler"><span></span><span></span><span></span></span>
                        </div>

                        <!-- Menu -->
                        <div class="classy-menu">

                            <!-- Close Button -->
                            <div class="classycloseIcon">
                                <div class="cross-wrap"><span class="top"></span><span class="bottom"></span></div>
                            </div>

                            <!-- Nav Start -->
                            <div class="classynav">
                                <ul>
                                    <li class="{{ request()->routeIs('/') ? 'active' : '' }}"><a href="/">Accueil</a></li>
                                    <li class="{{ request()->routeIs('formations') ? 'active' : '' }}"><a href="{{route('formations')}}">Formations</a></li>
                                    <li class="{{ request()->routeIs('coaching') ? 'active' : '' }}"><a href="{{route('coaching')}}">Coaching</a></li>
                                    <li class="{{ request()->routeIs('conference') ? 'active' : '' }}"><a href="{{route('conference')}}">Conferences</a></li>
                                    <li class="{{ request()->routeIs('livres') ? 'active' : '' }}"><a href="{{route('livres')}}">Livres</a></li>
                                    <li class="{{ request()->routeIs('contact') ? 'active' : '' }}"><a href="{{route('contact')}}">Contact</a></li>
                                </ul>


                                <!-- Header Add Area -->
                                <div class="header-add-area">
                                    <a href="{{route('poadcast')}}" class="btn newsbox-btn text-white">Poadcast: Reussir a tout prix

                                    </a>
                                </div>
                            </div>
                            <!-- Nav End -->

                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="footer-area">
        <!-- Footer Logo -->
        <div class="footer-logo ">
            <a href="/"><img src="img/core-img/ll.png" class="vvv" alt=""></a>
        </div>
        <!-- Footer Content -->
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="footer-content text-center">
                        <!-- Footer Nav -->
                        <div class="footer-nav">
                            <ul>
                                <li><a href="{{route('formations')}}">Formations</a></li>
                                <li><a href="{{route('coaching')}}">Coaching</a></li>
                                <li><a href="{{route('conference')}}">Conferences</a></li>
                                <li><a href="{{route('livres')}}">Livres</a></li>
                                <li><a href="{{route('contact')}}">Contact</a></li>
                            </ul>
                        </div>
                        <!-- Social Info -->
                        <div class="footer-social-info">
                            <a href="#" data-toggle="tooltip" data-placement="top" title="facebook"><i class="fa fa-facebook" aria-hidden="true"></i></a>
                            <a href="#" data-toggle="tooltip" data-placement="top" title="youtube"><i class="fa fa-youtube" aria-hidden="true"></i></a>
                            <a href="#" data-toggle="tooltip" data-placement="top" title="behance"><i class="fa fa-behance" aria-hidden="true"></i></a>
                            <a href="#" data-toggle="tooltip" data-placement="top" title="linkedin"><i class="fa fa-linkedin" aria-hidden="true"></i></a>
                        </div>


                        <!-- Copywrite Text -->
                        <p class="copywrite-text"><a href="#">
                                <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                                Copyright &copy;<script>
                                    document.write(new Date().getFullYear());
                                </script> Tout droits reserves | <i class="fa fa-heart-o" aria-hidden="true"></i> by <a href="https://reussiratoutprix.com" target="_blank">Reussir a tout prix</a>
                                <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. --></p>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- ##### Footer Area Start ##### -->

    <!-- ##### All Javascript Script ##### -->
    <!-- jQuery-2.2.4 js -->
    <script src="/js/jquery/jquery-2.2.4.min.js"></script>
    <!-- Popper js -->
    <script src="/js/bootstrap/popper.min.js"></script>
    <!-- Bootstrap js -->
    <script src="/js/bootstrap/bootstrap.min.js"></script>
    <!-- All Plugins js -->
    <script src="/js/plugins/plugins.js"></script>
    <!-- Active js -->
    <script src="/js/active.js"></script>
<!-- Bootstrap Bundle JS (inclut Popper.js nécessaire aux modals) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Remplace par ton URL Calendly (ex: 'https://calendly.com/toncompte/30min')
        const CALENDLY_URL = 'https://calendly.com/firmintovodounnon/60mins/';

        document.getElementById('openCalendly').addEventListener('click', function(e) {
            e.preventDefault();
            // Si le script Calendly est chargé, lance le popup officiel
            if (window.Calendly && typeof Calendly.initPopupWidget === 'function') {
                Calendly.initPopupWidget({
                    url: CALENDLY_URL
                });
            } else {
                // fallback : ouvrir dans un nouvel onglet
                window.open(CALENDLY_URL, '_blank', 'noopener');
            }
        });

        // Accessibilité: ouvrir Calendly au clavier via Enter/Space
        document.getElementById('openCalendly').addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                this.click();
            }
        });
    </script>
</body>

</html>