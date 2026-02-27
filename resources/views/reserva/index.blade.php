@extends('layouts.template')

@section('content')
<section class="hero-wrap hero-wrap-2"
    style="background-image: url('{{ asset('assets/images/bg_6.jpg') }}'); height: 300px;">
    <div class="overlay" style="height: 300px;"></div>
    <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center" style="height: 300px;">
            <div class="col-md-9 ftco-animate text-center mt-5">
                <h1 class="mb-3 bread">Gestión de Reservas</h1>
                <p class="breadcrumbs"><span>Panel de Administración</span></p>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section">
    <div class="container">
        <div class="table-responsive bg-white p-4 shadow-sm" style="border-radius: 10px;">

            <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                <h3 class="m-0" style="color: #333;">Reservas</h3>
            </div>
            <table class="table table-hover text-center text-md-left">
                <thead class="thead-primary bg-primary text-white">
                    <tr>
                        <th class="border-0">ID</th>
                        <th class="border-0">Cliente</th>
                        <th class="border-0">Destino Resevado</th>
                        <th class="border-0">Fecha Reserva</th>
                        <th class="border-0 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reservas as $reserva)
                    <tr>
                        <td class="align-middle text-muted">{{ $reserva->id }}</td>
                        <td class="align-middle">
                            <div class="d-flex align-items-center">
                                {{ $reserva->user->name ?? 'Usuario borrado' }}
                            </div>
                        </td>
                        <td class="align-middle">
                            <span class="font-weight-bold">
                                {{ $reserva->vacacion->titulo ?? 'Destino borrado' }}
                            </span>
                        </td>
                        <td class="align-middle">
                            <span class="ion-ios-calendar mr-1"></span> {{ $reserva->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td class="align-middle text-center">
                            <button type="button" class="btn btn-sm btn-outline-danger" data-toggle="modal"
                                data-target="#modalDeleteReserva{{ $reserva->id }}" title="Cancelar">
                                <span class="ion-ios-close-circle"></span> Cancelar
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-5 text-center">
                            <span class="ion-ios-filing d-block mb-3" style="font-size: 50px; color: #ccc;"></span>
                            <h5 class="text-muted">No hay reservas registradas</h5>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            @if($reservas instanceof \Illuminate\Pagination\LengthAwarePaginator)
            <div class="row mt-4">
                <div class="col text-center">
                    <div class="block-27">
                        {{ $reservas->links('main.pagination') }}
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</section>

@foreach($reservas as $reserva)
<div class="modal fade text-left" id="modalDeleteReserva{{ $reserva->id }}" tabindex="-1" role="dialog"
    aria-hidden="true" style="z-index: 1050;">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 10px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
            <div class="modal-header bg-danger text-white pb-3 pt-4">
                <h5 class="modal-title font-weight-bold">
                    <span class="ion-ios-warning mr-2" style="font-size: 1.5rem; vertical-align: middle;"></span>
                    Confirmar Cancelación
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close"
                    style="opacity: 0.8;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-4 text-center">
                <p class="mb-2" style="font-size: 1.15rem; color: #333;">¿Estás seguro de que deseas cancelar la reserva
                    de <strong>{{ $reserva->user->name ?? 'Usuario' }}</strong> para <strong>{{
                        $reserva->vacacion->titulo ?? 'Desconocido' }}</strong>?</p>
                <p class="text-muted mb-0" style="font-size: 0.95rem;">Esta acción no se puede deshacer.</p>
            </div>
            <div class="modal-footer bg-light px-4 py-3 justify-content-center" style="border-top: none;">
                <button type="button" class="btn btn-outline-secondary font-weight-bold px-4 mx-2"
                    data-dismiss="modal">Volver</button>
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