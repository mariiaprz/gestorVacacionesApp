@extends('layouts.template')

@section('content')
<section class="hero-wrap hero-wrap-2"
    style="background-image: url('{{ asset('assets/images/bg_6.jpg') }}'); height: 300px;">
    <div class="overlay" style="height: 300px;"></div>
    <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center" style="height: 300px;">
            <div class="col-md-9 ftco-animate text-center mt-5">
                <h1 class="mb-3 bread">Gestión de Tipos</h1>
                <p class="breadcrumbs"><span>Panel de Administración</span></p>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="table-responsive bg-white p-4 shadow-sm" style="border-radius: 10px;">

                    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                        <h3 class="m-0" style="color: #333; font-size: 1.5rem;">Listado de Tipos</h3>
                        <a href="{{ route('tipo.create') }}" class="btn btn-primary py-2 px-4">
                            <span class="ion-ios-add-circle mr-2"></span>Nuevo Tipo
                        </a>
                    </div>

                    <table class="table table-hover text-center">
                        <thead class="thead-primary bg-primary text-white">
                            <tr>
                                <th class="border-0">ID</th>
                                <th class="border-0 text-left">Nombre</th>
                                <th class="border-0 text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tipos as $tipo)
                            <tr>
                                <td class="align-middle text-muted">{{ $tipo->id }}</td>
                                <td class="align-middle text-left"><span class="font-weight-bold">{{ $tipo->nombre
                                        }}</span></td>
                                <td class="align-middle text-center">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('tipo.edit', $tipo) }}" class="btn btn-sm btn-outline-primary"
                                            title="Editar">
                                            <span class="ion-ios-create"></span> Editar
                                        </a>

                                        <button type="button" class="btn btn-sm btn-outline-danger" data-toggle="modal"
                                            data-target="#modalDelete{{ $tipo->id }}" title="Borrar">
                                            <span class="ion-ios-trash"></span> Borrar
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="py-5 text-center">
                                    <span class="ion-ios-folder-open d-block mb-3"
                                        style="font-size: 50px; color: #ccc;"></span>
                                    <h5 class="text-muted">No hay categorías registradas</h5>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>

                    @if($tipos instanceof \Illuminate\Pagination\LengthAwarePaginator)
                    <div class="row mt-4">
                        <div class="col text-center">
                            <div class="block-27">
                                {{ $tipos->links('main.pagination') }}
                            </div>
                        </div>
                    </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</section>

@foreach($tipos as $tipo)
<div class="modal fade text-left" id="modalDelete{{ $tipo->id }}" tabindex="-1" role="dialog" aria-hidden="true"
    style="z-index: 1050;">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 10px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
            <div class="modal-header bg-danger text-white pb-3 pt-4">
                <h5 class="modal-title font-weight-bold">
                    <span class="ion-ios-warning mr-2" style="font-size: 1.5rem; vertical-align: middle;"></span>
                    Confirmar Eliminación
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close"
                    style="opacity: 0.8;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-4 text-center">
                <p class="mb-2" style="font-size: 1.15rem; color: #333;">¿Estás seguro de que deseas eliminar la
                    categoría <strong>{{ $tipo->nombre }}</strong>?</p>
                <p class="text-muted mb-0" style="font-size: 0.95rem;">Esto podría afectar a los viajes asociados. Esta
                    acción no se puede deshacer.</p>
            </div>
            <div class="modal-footer bg-light px-4 py-3 justify-content-center" style="border-top: none;">
                <button type="button" class="btn btn-outline-secondary font-weight-bold px-4 mx-2"
                    data-dismiss="modal">Cancelar</button>
                <form action="{{ route('tipo.destroy', $tipo) }}" method="POST" class="m-0">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger font-weight-bold px-4 shadow-sm mx-2">Sí,
                        Eliminar</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach

@endsection