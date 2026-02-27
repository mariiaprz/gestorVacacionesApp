@extends('layouts.template')

@section('content')

<section class="hero-wrap hero-wrap-2"
    style="background-image: url('{{ asset('assets/images/bg_4.jpg') }}'); height: 300px;"
    data-stellar-background-ratio="0.5">
    <div class="overlay" style="height: 300px;"></div>
    <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center" style="height: 300px;">
            <div class="col-md-9 ftco-animate text-center mt-5">
                <h1 class="mb-3 bread">Mi Perfil</h1>
                <p class="breadcrumbs">
                    <span class="mr-2"><a href="{{ route('main.index') }}">Inicio <i
                                class="ion-ios-arrow-forward"></i></a></span>
                    <span>Panel de control <i class="ion-ios-arrow-forward"></i></span>
                </p>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section contact-section bg-light">
    <div class="container">

        @if(auth()->user() && !auth()->user()->hasVerifiedEmail())
        <div class="row justify-content-center mb-4">
            <div class="col-md-8">
                <div class="alert alert-warning alert-dismissible fade show shadow-sm" role="alert"
                    style="border-left: 5px solid #f96d00;">
                    <h5 class="alert-heading"><span class="ion-ios-warning mr-2"></span>¡Atención!</h5>
                    <p class="mb-0">Aún no has verificado tu correo electrónico (<strong>{{ auth()->user()->email
                            }}</strong>).</p>
                    <form class="d-inline mt-2" method="POST" action="{{ route('verification.resend') }}">
                        @csrf
                        <button type="submit"
                            class="btn btn-link p-0 m-0 align-baseline text-warning font-weight-bold">Haz clic aquí para
                            enviar un enlace de verificación</button>.
                    </form>
                </div>
            </div>
        </div>
        @endif

        <div class="row justify-content-center">
            <div class="col-md-8 text-center">

                <div class="bg-white p-5 w-100" style="border-radius: 10px; box-shadow: 0 10px 20px rgba(0,0,0,0.05);">

                    @if (session('status'))
                    <div class="alert alert-success" role="alert">
                        {{ session('status') }}
                    </div>
                    @endif

                    <div class="icon d-flex align-items-center justify-content-center mb-4"
                        style="font-size: 60px; color: #f96d00;">
                        <span class="icon-user-circle-o"></span>
                    </div>

                    <h2 class="mb-3">¡Hola, {{ auth()->user()->name }}!</h2>
                    <p class="text-muted mb-4" style="font-size: 1.1rem;">Bienvenido a tu perfil en Vacation Travel.</p>

                    @if(in_array(auth()->user()->rol, ['admin', 'advanced']))
                    <span class="badge {{ auth()->user()->rol == 'admin' ? 'badge-danger' : 'badge-warning' }} mb-4"
                        style="font-size: 1rem; padding: 10px 20px;">
                        Rol: {{ ucfirst(auth()->user()->rol) }}
                    </span>
                    @endif

                    <hr class="my-4">

                    @if(auth()->user()->rol === 'admin' || auth()->user()->rol === 'advanced')

                    <h4 class="mb-4">Opciones de Administración</h4>
                    <div class="d-flex justify-content-center flex-wrap mb-3">
                        <a href="{{ route('vacacion.index') }}" class="btn btn-primary py-3 px-4 m-2 shadow-sm">
                            <span class="ion-ios-paper-plane mr-2"></span> Gestionar Destinos
                        </a>

                        @if(auth()->user()->rol === 'admin')
                        <a href="{{ route('user.index') }}" class="btn btn-outline-primary py-3 px-4 m-2">
                            <span class="ion-ios-people mr-2"></span> Gestionar Usuarios
                        </a>
                        @endif

                        <a href="{{ route('reserva.index') }}" class="btn btn-outline-secondary py-3 px-4 m-2">
                            <span class="ion-ios-calendar mr-2"></span> Gestor de Reservas
                        </a>
                    </div>

                    <p class="text-muted mb-0" style="font-size: 0.9rem;">
                        <span class="ion-ios-information-circle-outline mr-1"></span>
                        Encuentra más opciones y listados completos en la barra de navegación superior.
                    </p>

                    @else

                    <h4 class="mb-4">¿Qué te apetece hacer hoy?</h4>
                    <div class="d-flex justify-content-center flex-wrap">
                        <a href="{{ route('main.destinations') }}" class="btn btn-primary py-3 px-4 m-2 shadow-sm">
                            <span class="ion-ios-search mr-2"></span> Explorar Destinos
                        </a>

                        <a href="{{ route('reserva.mis-reservas') }}" class="btn btn-outline-secondary py-3 px-4 m-2">
                            <span class="ion-ios-briefcase mr-2"></span> Mis Reservas
                        </a>
                    </div>

                    @endif

                    <hr class="my-4">

                    <h5 class="mb-3">Ajustes de Cuenta</h5>
                    <div class="d-flex justify-content-center">
                        <a href="{{ route('home.edit') }}" class="btn btn-outline-dark py-2 px-4 m-2">
                            <span class="ion-ios-settings mr-2"></span> Editar Perfil
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

@endsection