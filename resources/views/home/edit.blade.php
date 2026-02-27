@extends('layouts.template')

@section('content')
<section class="hero-wrap hero-wrap-2"
    style="background-image: url('{{ asset('assets/images/bg_4.jpg') }}'); height: 300px;" data-stellar-background-ratio="0.5">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text align-items-end justify-content-center" style="height: 300px;">
            <div class="col-md-9 ftco-animate pb-5 text-center">
                <h1 class="mb-3 bread">Editar Perfil</h1>
                <p class="breadcrumbs">
                    <span class="mr-2"><a href="{{ route('main.index') }}">Inicio <i
                                class="ion-ios-arrow-forward"></i></a></span>
                    <span>Perfil <i class="ion-ios-arrow-forward"></i></span>
                </p>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="bg-white p-5 contact-form shadow-sm" style="border-radius: 10px;">
                    <h3 class="mb-4 text-center">Tus Datos Personales</h3>

                    <form action="{{ route('home.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="name" class="font-weight-bold">Nombre Completo</label>
                            <input type="text" name="name" id="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $user->name) }}" required>
                            @error('name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group">
                            <label for="email" class="font-weight-bold">Correo Electrónico</label>
                            <input type="email" name="email" id="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', $user->email) }}" required>
                            <small class="form-text text-muted">Si cambias tu correo, tendrás que volver a verificar tu
                                cuenta.</small>
                            @error('email') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>

                        <hr class="my-4">
                        <h5 class="mb-3">Cambiar Contraseña <small class="text-muted">(Opcional)</small></h5>

                        <div class="form-group">
                            <label for="password">Nueva Contraseña</label>
                            <input type="password" name="password" id="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Déjalo en blanco para mantener la actual">
                            @error('password') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group">
                            <label for="password_confirmation">Confirmar Nueva Contraseña</label>
                            <input type="password" name="password_confirmation" id="password_confirmation"
                                class="form-control" placeholder="Repite la nueva contraseña">
                        </div>

                        <div class="form-group text-center mt-5">
                            <a href="{{ route('home') }}" class="btn btn-outline-secondary py-3 px-4 mr-2">Cancelar</a>
                            <button type="submit" class="btn btn-primary py-3 px-5">Guardar Cambios</button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection