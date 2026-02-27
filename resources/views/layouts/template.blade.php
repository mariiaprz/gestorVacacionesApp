<!DOCTYPE html>
<html lang="es">

<head>
    <title>Vacation - Agencia de Viajes</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800,900" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/open-iconic-bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/owl.theme.default.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/aos.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/ionicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/jquery.timepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/flaticon.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/icomoon.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
        <div class="container">
            <a class="navbar-brand" href="{{ route('main.index') }}">Vacation<span>Travel Agency</span></a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav"
                aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="oi oi-menu"></span> Menú
            </button>

            <div class="collapse navbar-collapse" id="ftco-nav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item"><a href="{{ route('main.index') }}" class="nav-link">Inicio</a></li>
                    <li class="nav-item"><a href="{{ route('main.destinations') }}" class="nav-link">Destinos</a></li>
                    <li class="nav-item"><a href="{{ route('main.contact') }}" class="nav-link">Contacto</a></li>

                    @guest
                    <li class="nav-item"><a href="{{ route('login') }}" class="nav-link">Iniciar Sesión</a></li>
                    <li class="nav-item cta"><a href="{{ route('register') }}"
                            class="nav-link"><span>Registrarse</span></a></li>
                    @endguest

                    @auth
                    @if(auth()->user()->rol === 'user')
                    <li class="nav-item"><a href="{{ route('reserva.mis-reservas') }}" class="nav-link">Mis Reservas</a></li>
                    @endif

                    @if(in_array(auth()->user()->rol, ['advanced', 'admin']))
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="dropdownGestor" data-toggle="dropdown"
                            aria-haspopup="true" aria-expanded="false">
                            Gestión
                        </a>
                        <div class="dropdown-menu" aria-labelledby="dropdownGestor"
                            style="border-radius: 8px; border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                            <a class="dropdown-item" href="{{ route('vacacion.index') }}">Destinos</a>
                            <a class="dropdown-item" href="{{ route('tipo.index') }}">Tipos</a>
                            <a class="dropdown-item" href="{{ route('reserva.index') }}">Reservas</a>
                            <a class="dropdown-item" href="{{ route('comentario.index') }}">Comentarios</a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="{{ route('user.index') }}">Usuarios</a>
                        </div>
                    </li>
                    @endif

                    <li class="nav-item dropdown cta">
                        <a class="nav-link dropdown-toggle" href="#" id="dropdownPerfil" data-toggle="dropdown"
                            aria-haspopup="true" aria-expanded="false" style="color: white !important;">
                            <span>{{ auth()->user()->name }}</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownPerfil"
                            style="border-radius: 8px; border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                            <a class="dropdown-item" href="{{ route('home') }}">Mi Perfil</a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                Cerrar Sesión
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                @csrf
                            </form>
                        </div>
                    </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    @yield('modalcontent')

    <div style="position: absolute; top: 100px; width: 100%; z-index: 9999; pointer-events: none;">
        <div class="container" style="pointer-events: auto;">
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            @endif

            @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show shadow" role="alert">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            @endif
        </div>
    </div>

    @yield('content')

    <footer class="ftco-footer bg-bottom" style="background-image: url({{ asset('assets/images/footer-bg.jpg') }});">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <p>Copyright &copy; 2026. Todos los derechos reservados</p>
                </div>
            </div>
        </div>
    </footer>

    <div id="ftco-loader" class="show fullscreen">
        <svg class="circular" width="48px" height="48px">
            <circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee" />
            <circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10"
                stroke="#F96D00" />
        </svg>
    </div>

    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery-migrate-3.0.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/popper.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.easing.1.3.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.waypoints.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.stellar.min.js') }}"></script>
    <script src="{{ asset('assets/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('assets/js/aos.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.animateNumber.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap-datepicker.js') }}"></script>
    <script src="{{ asset('assets/js/scrollax.min.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
</body>

</html>