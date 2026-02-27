@extends('layouts.template')

@section('content')

<section class="hero-wrap hero-wrap-2 js-fullheight"
    style="background-image: url('{{ asset('assets/images/bg_1.jpg') }}');" data-stellar-background-ratio="0.5">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
            <div class="col-md-9 ftco-animate pb-5 text-center">
                <h1 class="mb-3 bread">Lugares para Viajar</h1>
                <p class="breadcrumbs">
                    <span class="mr-2"><a href="{{ route('main.index') }}">Inicio <i
                                class="ion-ios-arrow-forward"></i></a></span>
                    <span>Destinos <i class="ion-ios-arrow-forward"></i></span>
                </p>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section ftco-no-pb ftco-no-pt">
    <div class="container">
        <div class="row">
            <div class="col-md-12 mb-5">
                <div class="search-wrap-1 search-wrap-notop ftco-animate p-4">
                    <form action="{{ route('main.destinations') }}" method="GET" class="search-property-1">
                        <div class="row">

                            <div class="col-lg align-items-end">
                                <div class="form-group">
                                    <label for="search">Destino o Título</label>
                                    <div class="form-field">
                                        <div class="icon"><span class="ion-ios-search"></span></div>
                                        <input type="text" name="search" class="form-control"
                                            placeholder="Ej. Japón, Safari..." value="{{ request('search') }}">
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg align-items-end">
                                <div class="form-group">
                                    <label for="tipo_id">Tipo de Viaje</label>
                                    <div class="form-field">
                                        <div class="select-wrap">
                                            <div class="icon"><span class="ion-ios-arrow-down"></span></div>
                                            <select name="tipo_id" class="form-control" style="color: #666 !important;">
                                                <option value="">Todos</option>
                                                @if(isset($tipos))
                                                @foreach($tipos as $tipo)
                                                <option value="{{ $tipo->id }}" {{ request('tipo_id')==$tipo->id ?
                                                    'selected' : '' }}>
                                                    {{ $tipo->nombre }}
                                                </option>
                                                @endforeach
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg align-items-end">
                                <div class="form-group">
                                    <label for="sort_by">Ordenar por</label>
                                    <div class="form-field">
                                        <div class="select-wrap">
                                            <div class="icon"><span class="ion-ios-arrow-down"></span></div>
                                            <select name="sort_by" class="form-control" style="color: #666 !important;">
                                                <option value="created_at" {{ request('sort_by')=='created_at'
                                                    ? 'selected' : '' }}>Más recientes</option>
                                                <option value="precio_asc" {{ request('sort_by')=='precio_asc'
                                                    ? 'selected' : '' }}>Precio: Menor a Mayor</option>
                                                <option value="precio_desc" {{ request('sort_by')=='precio_desc'
                                                    ? 'selected' : '' }}>Precio: Mayor a Menor</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg align-items-end">
                                <div class="form-group">
                                    <label for="precio_max">Presupuesto Máximo</label>
                                    <div class="form-field">
                                        <div class="select-wrap">
                                            <div class="icon"><span class="ion-logo-euro"></span></div>
                                            <input type="number" name="precio_max" class="form-control"
                                                placeholder="Ej. 1500" value="{{ request('precio_max') }}" min="0"
                                                step="1">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg align-self-end">
                                <div class="form-group">
                                    <div class="form-field">
                                        <input type="submit" value="Filtrar" class="form-control btn btn-primary">
                                    </div>
                                </div>
                            </div>

                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section ftco-no-pt">
    <div class="container">
        <div class="row justify-content-center pb-4">
            <div class="col-md-12 heading-section text-center ftco-animate">
                <h2 class="mb-4">Nuestros Destinos</h2>
            </div>
        </div>
        <div class="row">
            @forelse($vacaciones as $vacacion)
            <div class="col-md-4 ftco-animate d-flex align-items-stretch mb-4">
                <div class="project-wrap w-100 d-flex flex-column"
                    onclick="window.location.href='{{ route('vacacion.show', $vacacion) }}'"
                    style="cursor: pointer; box-shadow: 0 5px 20px rgba(0,0,0,0.05); border-radius: 10px; overflow: hidden;">
                    @php
                    $primeraFoto = $vacacion->fotos->first();
                    $urlImagen = $primeraFoto ? route('foto.view', $primeraFoto->id) :
                    asset('assets/images/destination-1.jpg');
                    @endphp

                    <a href="{{ route('vacacion.show', $vacacion) }}" class="img"
                        style="background-image: url('{{ $urlImagen }}'); min-height: 250px;"></a>

                    <div class="text p-4 d-flex flex-column flex-grow-1">
                        <span class="price">{{ number_format($vacacion->precio, 2) }} €</span>
                        <span class="days">{{ $vacacion->tipo->nombre ?? 'Paquete Vacacional' }}</span>

                        <h3><a href="{{ route('vacacion.show', $vacacion->id) }}">{{ $vacacion->titulo }}</a></h3>
                        <p class="location"><span class="ion-ios-map"></span> {{ $vacacion->pais }}</p>

                        <p>{{ Str::limit($vacacion->descripcion, 65) }}</p>

                        <ul class="mt-auto border-top pt-3 d-flex justify-content-between">
                            <li><span class="flaticon-tour-guide"></span>Guía Incl.</li>
                            <li><span class="flaticon-king-size"></span>Hotel Disp.</li>
                        </ul>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center mt-5">
                <h4>No se encontraron destinos con esos criterios.</h4>
                <p>Prueba a modificar los filtros de búsqueda.</p>
            </div>
            @endforelse
        </div>

        @if($vacaciones->hasPages())
        <div class="row mt-5">
            <div class="col text-center">
                <div class="block-27">
                    {{ $vacaciones->withQueryString()->links('main.pagination') }}
                </div>
            </div>
        </div>
        @endif

    </div>
</section>

@endsection