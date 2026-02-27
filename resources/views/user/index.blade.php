@extends('layouts.template')

@section('content')
<section class="hero-wrap hero-wrap-2"
    style="background-image: url('{{ asset('assets/images/bg_6.jpg') }}'); height: 300px;">
    <div class="overlay" style="height: 300px;"></div>
    <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center" style="height: 300px;">
            <div class="col-md-9 ftco-animate text-center mt-5">
                <h1 class="mb-3 bread">Gestión de Usuarios</h1>
                <p class="breadcrumbs"><span>Panel de Administración</span></p>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section">
    <div class="container">
        <div class="table-responsive bg-white p-4 shadow-sm" style="border-radius: 10px;">

            <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                <h3 class="m-0" style="color: #333;">Usuarios Registrados</h3>
                <a href="{{ route('user.create') }}" class="btn btn-primary py-2 px-4">
                    <span class="ion-ios-add-circle mr-2"></span>Nuevo Usuario
                </a>
            </div>
            <table class="table table-hover text-center text-md-left">
                <thead class="thead-primary bg-primary text-white">
                    <tr>
                        <th class="border-0">Nombre</th>
                        <th class="border-0">Email</th>
                        <th class="border-0 text-center">Rol</th>
                        <th class="border-0 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td class="align-middle font-weight-bold">{{ $user->name }}</td>
                        <td class="align-middle">{{ $user->email }}</td>
                        <td class="align-middle text-center">
                            <span
                                class="badge badge-pill {{ $user->rol == 'admin' ? 'badge-danger' : ($user->rol == 'advanced' ? 'badge-warning text-white' : 'badge-success') }} px-3 py-2">
                                {{ ucfirst($user->rol) }}
                            </span>
                        </td>
                        <td class="align-middle text-center">
                            <div class="btn-group" role="group">
                                <a href="{{ route('user.show', $user) }}" class="btn btn-sm btn-outline-info"
                                    title="Ver">
                                    <span class="ion-ios-eye"></span> Ver
                                </a>

                                @if(auth()->user()->rol === 'admin' || (auth()->user()->rol === 'advanced' && $user->rol
                                === 'user'))
                                <a href="{{ route('user.edit', $user) }}" class="btn btn-sm btn-outline-primary"
                                    title="Editar">
                                    <span class="ion-ios-create"></span> Editar
                                </a>

                                @if($user->id !== auth()->id())
                                <button type="button" class="btn btn-sm btn-outline-danger" data-toggle="modal"
                                    data-target="#modalDeleteUser{{ $user->id }}" title="Borrar">
                                    <span class="ion-ios-trash"></span> Borrar
                                </button>
                                @endif
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-5 text-center">
                            <span class="ion-ios-people d-block mb-3" style="font-size: 50px; color: #ccc;"></span>
                            <h5 class="text-muted">No hay usuarios registrados</h5>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            @if($users instanceof \Illuminate\Pagination\LengthAwarePaginator)
            <div class="row mt-4">
                <div class="col text-center">
                    <div class="block-27">
                        {{ $users->links('main.pagination') }}
                    </div>
                </div>
            </div>
            @endif

        </div>
    </div>
</section>

@foreach($users as $user)
@if(auth()->user()->rol === 'admin' || (auth()->user()->rol === 'advanced' && $user->rol === 'user'))
@if($user->id !== auth()->id())
<div class="modal fade text-left" id="modalDeleteUser{{ $user->id }}" tabindex="-1" role="dialog" aria-hidden="true"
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
                <p class="mb-2" style="font-size: 1.15rem; color: #333;">¿Estás seguro de que deseas eliminar a
                    <strong>{{ $user->name }}</strong>?</p>
                <p class="text-muted mb-0" style="font-size: 0.95rem;">Esta acción no se puede deshacer.</p>
            </div>
            <div class="modal-footer bg-light px-4 py-3 justify-content-center" style="border-top: none;">
                <button type="button" class="btn btn-outline-secondary font-weight-bold px-4 mx-2"
                    data-dismiss="modal">Cancelar</button>
                <form action="{{ route('user.destroy', $user) }}" method="POST" class="m-0">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger font-weight-bold px-4 shadow-sm mx-2">Sí,
                        Eliminar</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endif
@endif
@endforeach

@endsection