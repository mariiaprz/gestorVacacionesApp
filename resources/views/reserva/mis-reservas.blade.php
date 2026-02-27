@extends('layouts.template')

@section('content')

<section class="hero-wrap hero-wrap-2"
    style="background-image: url('{{ asset('assets/images/bg_5.jpg') }}'); height: 300px;"
    data-stellar-background-ratio="0.5">
    <div class="overlay" style="height: 300px;"></div>
    <div class="container">
        <div class="row no-gutters slider-text align-items-end justify-content-center" style="height: 300px;">
            <div class="col-md-9 ftco-animate pb-5 text-center">
                <h1 class="mb-3 bread">Mis Reservas</h1>
                <p class="breadcrumbs">
                    <span class="mr-2"><a href="{{ route('main.index') }}">Inicio <i
                                class="ion-ios-arrow-forward"></i></a></span>
                    <span>Mis Reservas <i class="ion-ios-arrow-forward"></i></span>
                </p>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section">
    <div class="container">
        <div class="row justify-content-center pb-4">
            <div class="col-md-12 heading-section text-center ftco-animate">
                <h2 class="mb-4">Tu Historial de Viajes</h2>
                <p>Aquí puedes consultar los paquetes vacacionales que has reservado y gestionar tus cancelaciones.</p>
            </div>
        </div>

        <div class="row">
            @forelse($reservas as $reserva)
            <div class="col-md-4 ftco-animate">
                <div class="project-wrap">
                    @php
                    $primeraFoto = $reserva->vacacion->fotos->first();
                    $portada = $primeraFoto
                    ? route('foto.view', $primeraFoto->id)
                    : asset('assets/images/destination-1.jpg');
                    @endphp

                    <a href="{{ route('vacacion.show', $reserva->vacacion->id) }}" class="img"
                        style="background-image: url('{{ $portada }}');"></a>

                    <div class="text p-4">
                        <span class="days" style="color: #f96d00; font-weight: bold;">
                            <span class="ion-ios-calendar"></span> Reservado el {{ $reserva->created_at->format('d/m/Y')
                            }}
                        </span>
                        <span class="price float-right">{{ number_format($reserva->vacacion->precio, 2) }} €</span>

                        <h3 class="mt-3"><a href="{{ route('vacacion.show', $reserva->vacacion->id) }}">{{
                                $reserva->vacacion->titulo }}</a></h3>
                        <p class="location"><span class="ion-ios-map"></span> {{ $reserva->vacacion->pais }}</p>

                        <hr>

                        <div class="d-flex justify-content-between align-items-center mt-3">
                            @if(!$reserva->isFinalizada())
                            <div>
                                <button type="button" class="btn btn-outline-success btn-sm py-2 px-3 mr-1"
                                    data-toggle="modal" data-target="#modalFinalizarReserva{{ $reserva->id }}">
                                    Finalizar Viaje
                                </button>
                                <button type="button" class="btn btn-outline-danger btn-sm py-2 px-3"
                                    data-toggle="modal" data-target="#modalCancelReserva{{ $reserva->id }}">
                                    Cancelar
                                </button>
                            </div>
                            @else
                            <span class="badge badge-success py-2 px-3" style="font-size: 0.9rem;">
                                <i class="ion-ios-checkmark-circle align-middle"></i> Finalizado
                            </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center mt-5 ftco-animate">
                <div class="icon d-flex align-items-center justify-content-center mb-4"
                    style="font-size: 60px; color: #ccc;">
                    <span class="flaticon-tour-guide"></span>
                </div>
                <h3>Aún no tienes ninguna reserva</h3>
                <p class="mb-4">¡El mundo te espera! Explora nuestros destinos y planifica tu próxima aventura.</p>
                <a href="{{ route('main.destinations') }}" class="btn btn-primary py-3 px-5">Explorar Destinos</a>
            </div>
            @endforelse
        </div>

    </div>
</section>

@foreach($reservas as $reserva)

<!-- Modal finalizar reserva -->
@if(!$reserva->isFinalizada())
<div class="modal fade text-left" id="modalFinalizarReserva{{ $reserva->id }}" tabindex="-1" role="dialog"
    aria-hidden="true" style="z-index: 1050;">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content"
            style="border-radius: 10px; border: none; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
            <div class="modal-header bg-success text-white pb-3 pt-4">
                <h5 class="modal-title font-weight-bold">
                    <span class="ion-ios-checkmark-circle mr-2"
                        style="font-size: 1.5rem; vertical-align: middle;"></span>
                    Confirmar Finalización
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close"
                    style="opacity: 0.8;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-4 text-center">
                <p class="mb-2" style="font-size: 1.15rem; color: #333;">¿Confirmas que ya has realizado tu viaje a
                    <strong>{{ $reserva->vacacion->titulo }}</strong>?
                </p>
                <p class="text-muted mb-0" style="font-size: 0.95rem;">Al finalizarlo, no podrás cancelarlo, pero se te
                    habilitará la opción de dejar un comentario para otros viajeros.</p>
            </div>
            <div class="modal-footer bg-light px-4 py-3 justify-content-center" style="border-top: none;">
                <button type="button" class="btn btn-outline-secondary font-weight-bold px-4 mx-2"
                    data-dismiss="modal">Atrás</button>
                <form action="{{ route('reserva.finalizar', $reserva) }}" method="POST" class="m-0">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="btn btn-success font-weight-bold px-4 shadow-sm mx-2">Sí, Finalizar
                        Viaje</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Modal cancelar reserva -->
<div class="modal fade text-left" id="modalCancelReserva{{ $reserva->id }}" tabindex="-1" role="dialog"
    aria-labelledby="modalCancelReservaTitle{{ $reserva->id }}" aria-hidden="true" style="z-index: 1050;">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content"
            style="border-radius: 10px; border: none; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
            <div class="modal-header bg-danger text-white pb-3 pt-4">
                <h5 class="modal-title font-weight-bold" id="modalCancelReservaTitle{{ $reserva->id }}">
                    <span class="ion-ios-warning mr-2" style="font-size: 1.5rem; vertical-align: middle;"></span>
                    Confirmar Cancelación
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close"
                    style="opacity: 0.8;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-4 text-center">
                <p class="mb-2" style="font-size: 1.15rem; color: #333;">¿Estás seguro de que deseas cancelar tu reserva
                    para <strong>{{ $reserva->vacacion->titulo }}</strong>?</p>
                <p class="text-muted mb-0" style="font-size: 0.95rem;">Esta acción no se puede deshacer y perderás tu
                    plaza para este viaje.</p>
            </div>
            <div class="modal-footer bg-light px-4 py-3 justify-content-center" style="border-top: none;">
                <button type="button" class="btn btn-outline-secondary font-weight-bold px-4 mx-2"
                    data-dismiss="modal">Mantener Reserva</button>
                <form action="{{ route('reserva.destroy', $reserva) }}" method="POST" class="m-0">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger font-weight-bold px-4 shadow-sm mx-2">Sí, Cancelar
                        Reserva</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach

@endsection