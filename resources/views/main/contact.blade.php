@extends('layouts.template')

@section('content')

<section class="hero-wrap hero-wrap-2 js-fullheight"
    style="background-image: url('{{ asset('assets/images/bg_7.jpg') }}');" data-stellar-background-ratio="0.5">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
            <div class="col-md-9 ftco-animate pb-5 text-center">
                <h1 class="mb-3 bread">Contacto</h1>
                <p class="breadcrumbs">
                    <span class="mr-2"><a href="{{ route('main.index') }}">Inicio <i
                                class="ion-ios-arrow-forward"></i></a></span>
                    <span>Contacto <i class="ion-ios-arrow-forward"></i></span>
                </p>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section ftco-no-pb contact-section">
    <div class="container">
        <div class="row d-flex contact-info">
            <div class="col-md-3 d-flex">
                <div class="align-self-stretch box p-4 text-center">
                    <div class="icon d-flex align-items-center justify-content-center">
                        <span class="icon-map-signs"></span>
                    </div>
                    <h3 class="mb-2">Dirección</h3>
                    <p><a href="#">Calle 123, Madrid, España</p>
                </div>
            </div>
            <div class="col-md-3 d-flex">
                <div class="align-self-stretch box p-4 text-center">
                    <div class="icon d-flex align-items-center justify-content-center">
                        <span class="icon-phone2"></span>
                    </div>
                    <h3 class="mb-2">Teléfono</h3>
                    <p><a href="#">+ 1235 2355 98</a></p>
                </div>
            </div>
            <div class="col-md-3 d-flex">
                <div class="align-self-stretch box p-4 text-center">
                    <div class="icon d-flex align-items-center justify-content-center">
                        <span class="icon-paper-plane"></span>
                    </div>
                    <h3 class="mb-2">Email</h3>
                    <p><a href="#">info@vacationagency.com</a></p>
                </div>
            </div>
            <div class="col-md-3 d-flex">
                <div class="align-self-stretch box p-4 text-center">
                    <div class="icon d-flex align-items-center justify-content-center">
                        <span class="icon-globe"></span>
                    </div>
                    <h3 class="mb-2">Sitio Web</h3>
                    <p><a href="#">vacationagency.com</a></p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section contact-section">
    <div class="container">
        <div class="row block-9">

            <div class="col-md-6 order-md-last d-flex">
                <form action="{{ route('main.contact') }}" class="bg-light p-5 contact-form">
                    @csrf
                    <div class="form-group">
                        <input type="text" name="name" class="form-control" placeholder="Tu Nombre" required
                            value="{{ old('name') }}">
                    </div>
                    <div class="form-group">
                        <input type="email" name="email" class="form-control" placeholder="Tu Email" required
                            value="{{ old('email') }}">
                    </div>
                    <div class="form-group">
                        <input type="text" name="subject" class="form-control" placeholder="Asunto" required
                            value="{{ old('subject') }}">
                    </div>
                    <div class="form-group">
                        <textarea name="message" id="message" cols="30" rows="7" class="form-control"
                            placeholder="Escribe tu mensaje..." required>{{ old('message') }}</textarea>
                    </div>
                    <div class="form-group">
                        <input type="submit" value="Enviar Mensaje" class="btn btn-primary py-3 px-5">
                    </div>
                </form>
            </div>

            <div class="col-md-6 d-flex">
                <div class="bg-white"
                    style="width: 100%; background-image: url('{{ asset('assets/images/google-maps.jpg') }}'); background-size: cover; background-position: center; min-height: 400px; border-radius: 5px;">
                </div>
            </div>

        </div>
    </div>
</section>

@endsection