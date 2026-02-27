@extends('layouts.template')

@section('content')

<section class="hero-wrap hero-wrap-2"
    style="background-image: url('{{ asset('assets/images/bg_5.jpg') }}'); height: 450px;"
    data-stellar-background-ratio="0.5">
    <div class="overlay" style="height: 450px;"></div>
    <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center" style="height: 450px;">
            <div class="col-md-9 ftco-animate mt-5 text-center">
                <h1 class="mb-3 bread">Nueva Contraseña</h1>
                <p class="breadcrumbs">
                    <span class="mr-2"><a href="{{ route('main.index') }}">Inicio <i
                                class="ion-ios-arrow-forward"></i></a></span>
                    <span>Restablecer <i class="ion-ios-arrow-forward"></i></span>
                </p>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section contact-section">
    <div class="container">
        <div class="row block-9 justify-content-center">
            <div class="col-md-6 d-flex">

                <form method="POST" action="{{ route('password.update') }}" class="bg-light p-5 contact-form w-100"
                    style="border-radius: 10px; box-shadow: 0 10px 20px rgba(0,0,0,0.05);">
                    @csrf

                    <input type="hidden" name="token" value="{{ $token }}">

                    <div class="text-center mb-4" style="font-size: 40px; color: #f96d00;">
                        <span class="icon-key"></span>
                    </div>

                    <h3 class="mb-3 text-center">Crea tu nueva clave</h3>
                    <p class="text-center text-muted mb-4">Introduce tu correo electrónico y tu nueva contraseña para
                        recuperar el acceso a tu cuenta.</p>

                    <div class="form-group">
                        <label for="email">Correo Electrónico</label>
                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                            name="email" value="{{ $email ?? old('email') }}" required autocomplete="email" autofocus>

                        @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password">Nueva Contraseña</label>
                        <input id="password" type="password"
                            class="form-control @error('password') is-invalid @enderror" name="password" required
                            autocomplete="new-password" placeholder="Mínimo 8 caracteres">

                        @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password-confirm">Confirmar Nueva Contraseña</label>
                        <input id="password-confirm" type="password" class="form-control" name="password_confirmation"
                            required autocomplete="new-password" placeholder="Repite la contraseña">
                    </div>

                    <div class="form-group mt-5">
                        <button type="submit" class="btn btn-primary btn-block py-3">
                            Restablecer Contraseña
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</section>

@endsection