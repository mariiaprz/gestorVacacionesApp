@extends('layouts.template')

@section('content')

<section class="hero-wrap hero-wrap-2"
    style="background-image: url('{{ asset('assets/images/bg_5.jpg') }}'); height: 450px;"
    data-stellar-background-ratio="0.5">
    <div class="overlay" style="height: 450px;"></div>
    <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center" style="height: 450px;">
            <div class="col-md-9 ftco-animate mt-5 text-center">
                <h1 class="mb-3 bread">Verificar Cuenta</h1>
                <p class="breadcrumbs">
                    <span class="mr-2"><a href="{{ route('main.index') }}">Inicio <i
                                class="ion-ios-arrow-forward"></i></a></span>
                    <span>Verificación <i class="ion-ios-arrow-forward"></i></span>
                </p>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section contact-section">
    <div class="container">
        <div class="row block-9 justify-content-center">
            <div class="col-md-8 d-flex text-center">

                <div class="bg-light p-5 contact-form w-100"
                    style="border-radius: 10px; box-shadow: 0 10px 20px rgba(0,0,0,0.05);">

                    <div class="icon d-flex align-items-center justify-content-center mb-4"
                        style="font-size: 50px; color: #f96d00;">
                        <span class="icon-envelope"></span>
                    </div>

                    <h3 class="mb-4">Verifica tu Correo Electrónico</h3>

                    @if (session('resent'))
                    <div class="alert alert-success mt-3 mb-4" role="alert">
                        ¡Listo! Se ha enviado un nuevo enlace de verificación a tu dirección de correo electrónico.
                    </div>
                    @endif

                    <p class="text-muted" style="font-size: 1.1rem;">
                        Para poder reservar viajes y disfrutar de todas las funcionalidades, necesitamos confirmar tu
                        identidad.
                        <strong>Antes de continuar, por favor revisa tu bandeja de entrada y haz clic en el enlace de
                            verificación.</strong>
                    </p>

                    <hr class="my-4">

                    <p class="mb-3">¿No has recibido el correo o ha caducado?</p>

                    <form class="d-inline" method="POST" action="{{ route('verification.resend') }}">
                        @csrf
                        <button type="submit" class="btn btn-primary py-3 px-5">
                            Solicitar nuevo enlace
                        </button>
                    </form>

                </div>

            </div>
        </div>
    </div>
</section>

@endsection