@extends('layouts.template')

@section('content')

<section class="hero-wrap hero-wrap-2" style="background-image: url('{{ $vacacion->getPath() }}'); height: 300px;"
    data-stellar-background-ratio="0.5">
    <div class="overlay" style="height: 300px;"></div>
    <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center" style="height: 300px;">
            <div class="col-md-9 ftco-animate text-center mt-5">
                <h1 class="mb-3 bread">{{ $vacacion->titulo }}</h1>
                <p class="breadcrumbs">
                    <span class="mr-2"><a href="{{ route('main.index') }}">Inicio <i
                                class="ion-ios-arrow-forward"></i></a></span>
                    <span class="mr-2"><a href="{{ route('vacacion.index') }}">Destinos <i
                                class="ion-ios-arrow-forward"></i></a></span>
                    <span>Detalle <i class="ion-ios-arrow-forward"></i></span>
                </p>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section ftco-no-pt ftco-no-pb mt-5">
    <div class="container">
        <div class="row">

            <div class="col-lg-8 ftco-animate py-md-5 mt-md-5">

                <h2 class="mb-3">{{ $vacacion->titulo }}</h2>

                @if($vacacion->fotos->count() > 0)
                <div id="carouselVacacion" class="carousel slide mb-5 mt-4" data-ride="carousel">
                    <div class="carousel-inner"
                        style="border-radius: 10px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                        @foreach($vacacion->fotos as $foto)
                        <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                            <img class="d-block w-100" src="{{ route('foto.view', $foto->id) }}" alt="Foto"
                                style="max-height: 400px; object-fit: cover;">
                        </div>
                        @endforeach
                    </div>

                    @if($vacacion->fotos->count() > 1)
                    <a class="carousel-control-prev" href="#carouselVacacion" role="button" data-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="sr-only">Anterior</span>
                    </a>
                    <a class="carousel-control-next" href="#carouselVacacion" role="button" data-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="sr-only">Siguiente</span>
                    </a>
                    @endif
                </div>
                @endif

                <p>{{ $vacacion->descripcion }}</p>

                <div class="pt-5 mt-5">
                    <h3 class="mb-5">{{ $vacacion->comentarios->count() ?? 0 }} Comentarios</h3>

                    <ul class="comment-list">
                        @forelse($vacacion->comentarios as $comentario)
                        <li class="comment">
                            <div class="vcard bio">
                                <img src="{{ asset('assets/images/user.jpg') }}" alt="Usuario">
                            </div>
                            <div class="comment-body">
                                <h3>{{ $comentario->user->name ?? 'Usuario' }}</h3>
                                <div class="meta">
                                    {{ $comentario->created_at->format('d/m/Y \a \l\a\s H:i') }}
                                    @if($comentario->created_at->ne($comentario->updated_at))
                                    <span style="font-size: 0.8rem;">(Editado)</span>
                                    @endif
                                </div>
                                <p>{{ $comentario->texto }}</p>

                                @auth
                                @if(auth()->user()->id === $comentario->iduser)
                                <div class="mt-2 d-flex align-items-center">
                                    @if($comentario->created_at->diffInMinutes(\Carbon\Carbon::now()) <= 15) <button
                                        type="button" class="btn btn-sm btn-outline-secondary mr-2" data-toggle="modal"
                                        data-target="#modalEditComentario{{ $comentario->id }}">
                                        <span class="ion-ios-create mr-1"></span> Editar
                                        </button>
                                        @endif

                                        <button type="button" class="btn btn-sm btn-outline-danger" data-toggle="modal"
                                            data-target="#modalDeleteComentario{{ $comentario->id }}">
                                            <span class="ion-ios-trash mr-1"></span> Eliminar
                                        </button>
                                </div>
                                @endif
                                @endauth
                            </div>
                        </li>
                        @empty
                        <li class="comment">
                            <div class="comment-body pl-0">
                                <p>No hay valoraciones para este paquete todavía.</p>
                            </div>
                        </li>
                        @endforelse
                    </ul>

                    <div class="comment-form-wrap pt-5">
                        @auth
                        @if(auth()->user()->rol === 'user')
                        @if(!auth()->user()->hasVerifiedEmail())
                        <div class="alert alert-warning" style="font-size: 0.95rem;">
                            <strong>¡Atención!</strong> Debes <a href="{{ route('home') }}"
                                class="font-weight-bold text-dark" style="text-decoration: underline;">verificar tu
                                correo electrónico</a> para poder comentar.
                        </div>
                        @elseif($haReservado && $haFinalizado)
                        <h3 class="mb-5">Deja tu comentario</h3>
                        <form action="{{ route('comentario.store') }}" method="POST" class="p-5 bg-light">
                            @csrf
                            <input type="hidden" name="id_vacacion" value="{{ $vacacion->id }}">
                            <div class="form-group">
                                <label for="texto">Mensaje *</label>
                                <textarea name="texto" id="texto" cols="30" rows="5" class="form-control"
                                    required></textarea>
                            </div>
                            <div class="form-group">
                                <input type="submit" value="Publicar Comentario" class="btn py-3 px-4 btn-primary">
                            </div>
                        </form>
                        @elseif($haReservado && !$haFinalizado)
                        <div class="alert alert-info" style="font-size: 0.95rem;">
                            <i class="ion-ios-information-circle"></i> Debes marcar este viaje como
                            <strong>Finalizado</strong> en tu sección de <a href="{{ route('reserva.mis-reservas') }}"
                                class="font-weight-bold text-dark" style="text-decoration: underline;">Mis Reservas</a>
                            para poder valorarlo.
                        </div>
                        @else
                        <div class="alert alert-info" style="font-size: 0.95rem;">Debes tener una reserva confirmada y
                            finalizada de este paquete para poder valorarlo.</div>
                        @endif
                        @else
                        <div class="alert alert-secondary">Las valoraciones son exclusivas para clientes.</div>
                        @endif
                        @else
                        <div class="alert alert-secondary">
                            <a href="{{ route('login') }}" style="color: #f96d00; font-weight: bold;">Inicia sesión</a>
                            para dejar un comentario.
                        </div>
                        @endauth
                    </div>
                </div>

            </div>

            <div class="col-lg-4 sidebar ftco-animate bg-light py-md-5">

                <div class="sidebar-box pt-md-5">
                    <div class="categories text-center">
                        <h3>Detalles del Viaje</h3>
                        <p class="mb-2" style="font-size: 1.2rem;"><span class="icon-map-marker mr-2"></span> {{
                            $vacacion->pais }}</p>
                        <p class="mb-2" style="font-size: 1.2rem;"><span class="icon-tag mr-2"></span> {{
                            $vacacion->tipo->nombre ?? 'Paquete' }}</p>
                        <h2 class="text-success font-weight-bold mt-4 mb-4">{{ number_format($vacacion->precio, 2) }} €
                        </h2>
                    </div>
                </div>

                <div class="sidebar-box ftco-animate text-center">
                    <h3>¿Listo para viajar?</h3>
                    @auth
                    @if(auth()->user()->rol === 'user')
                    @if(auth()->user()->hasVerifiedEmail())
                    @if($haReservado)
                    <div class="alert alert-success mt-3 text-left" style="font-size: 0.95rem;">
                        <span class="ion-ios-checkmark-circle mr-1"
                            style="font-size: 1.2rem; vertical-align: middle;"></span>
                        <strong>¡Ya tienes plaza!</strong> Has reservado este viaje.
                    </div>
                    <a href="{{ route('reserva.mis-reservas') }}" class="btn btn-secondary btn-block py-3 mt-2">Ver mis
                        reservas</a>
                    @else
                    <form action="{{ route('reserva.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="idvacacion" value="{{ $vacacion->id }}">
                        <button type="submit" class="btn btn-primary btn-block py-3 mt-3 shadow-sm">¡Reservar
                            Ahora!</button>
                    </form>
                    @endif
                    @else
                    <div class="alert alert-warning mt-3 text-left" style="font-size: 0.95rem;">
                        <strong>¡Atención!</strong> Debes <a href="{{ route('home') }}"
                            class="font-weight-bold text-dark" style="text-decoration: underline;">verificar tu correo
                            electrónico</a> para realizar reservas.
                    </div>
                    @endif
                    @else
                    <div class="alert alert-secondary mt-3">
                        Las reservas son exclusivas para cuentas de clientes.
                    </div>
                    @endif
                    @else
                    <p class="mt-3">Debes iniciar sesión para realizar la reserva.</p>
                    <a href="{{ route('login') }}" class="btn btn-primary btn-block py-3">Iniciar Sesión</a>
                    @endauth
                </div>

                <div class="sidebar-box ftco-animate">
                    <h3>Garantía</h3>
                    <p>Todos nuestros viajes incluyen seguro de asistencia básica en viaje y soporte en destino las 24
                        horas.</p>
                </div>

            </div>
        </div>
    </div>
</section>


@auth
@foreach($vacacion->comentarios as $comentario)
<!-- Modal de edición de comentario -->
@if(auth()->user()->id === $comentario->iduser && $comentario->created_at->diffInMinutes(\Carbon\Carbon::now()) <= 15)
    <div class="modal fade text-left" id="modalEditComentario{{ $comentario->id }}" tabindex="-1" role="dialog"
    aria-hidden="true" style="z-index: 1050;">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 10px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
            <div class="modal-header bg-light pb-3 pt-4">
                <h5 class="modal-title font-weight-bold">
                    <span class="ion-ios-create mr-2" style="font-size: 1.5rem; vertical-align: middle;"></span>
                    Editar Comentario
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('comentario.update', $comentario) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="form-group mb-0">
                        <label for="texto_{{ $comentario->id }}" class="font-weight-bold text-dark">Tu mensaje:</label>
                        <textarea name="texto" id="texto_{{ $comentario->id }}" rows="4" class="form-control mt-2"
                            required maxlength="1000">{{ $comentario->texto }}</textarea>
                        <small class="form-text text-muted mt-2">Tienes 15 minutos desde la publicación original para
                            editar el mensaje.</small>
                    </div>
                </div>
                <div class="modal-footer bg-light px-4 py-3 justify-content-end" style="border-top: none;">
                    <button type="button" class="btn btn-outline-secondary font-weight-bold px-4"
                        data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary font-weight-bold px-4 shadow-sm">Guardar
                        Cambios</button>
                </div>
            </form>
        </div>
    </div>
    </div>
    @endif

    <!-- Modal eliminar ccomentario -->
    @if(auth()->user()->id === $comentario->iduser)
    <div class="modal fade text-left" id="modalDeleteComentario{{ $comentario->id }}" tabindex="-1" role="dialog"
        aria-hidden="true" style="z-index: 1050;">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content"
                style="border-radius: 10px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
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
                    <p class="mb-2" style="font-size: 1.15rem; color: #333;">¿Estás seguro de que deseas eliminar tu
                        comentario?</p>
                    <p class="text-muted mb-0" style="font-size: 0.95rem;">Esta acción no se puede deshacer.</p>
                </div>
                <div class="modal-footer bg-light px-4 py-3 justify-content-center" style="border-top: none;">
                    <button type="button" class="btn btn-outline-secondary font-weight-bold px-4 mx-2"
                        data-dismiss="modal">Cancelar</button>
                    <form action="{{ route('comentario.destroy', $comentario) }}" method="POST" class="m-0">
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
    @endforeach
    @endauth

    @endsection