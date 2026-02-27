@extends('layouts.template')

@section('content')
<section class="hero-wrap hero-wrap-2"
    style="background-image: url('{{ asset('assets/images/bg_6.jpg') }}'); height: 300px;">
    <div class="overlay" style="height: 300px;"></div>
    <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center" style="height: 300px;">
            <div class="col-md-9 ftco-animate text-center mt-5">
                <h1 class="mb-3 bread">Perfil de Usuario</h1>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm" style="border-radius: 15px; border: none;">
                    <div class="card-body text-center p-5">
                        <div class="icon d-flex align-items-center justify-content-center mb-4 mx-auto"
                            style="font-size: 80px; color: #f96d00; width: 120px; height: 120px; background: #f8f9fa; border-radius: 50%;">
                            <span class="ion-ios-person"></span>
                        </div>

                        <h2 class="mb-1">{{ $user->name }}</h2>
                        <p class="text-muted mb-4" style="font-size: 1.2rem;">{{ $user->email }}</p>

                        <div class="mb-4">
                            <span
                                class="badge {{ $user->rol == 'admin' ? 'badge-danger' : ($user->rol == 'advanced' ? 'badge-warning' : 'badge-info') }} p-2 px-4"
                                style="font-size: 1rem;">
                                Rol: {{ ucfirst($user->rol) }}
                            </span>
                        </div>

                        <hr class="my-4">

                        <div class="row text-center mt-4">
                            <div class="col-md-6">
                                <span class="d-block text-muted">Registrado el</span>
                                <strong>{{ $user->created_at->format('d/m/Y') }}</strong>
                            </div>
                            <div class="col-md-6">
                                <span class="d-block text-muted">Estado de la cuenta</span>
                                @if($user->email_verified_at)
                                <strong class="text-success"><span class="ion-ios-checkmark-circle"></span>
                                    Verificada</strong>
                                @else
                                <strong class="text-warning"><span class="ion-ios-alert"></span> Pendiente</strong>
                                @endif
                            </div>
                        </div>

                        <div class="mt-5">
                            <a href="{{ route('user.index') }}" class="btn btn-secondary py-2 px-4">Volver al
                                Listado</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection