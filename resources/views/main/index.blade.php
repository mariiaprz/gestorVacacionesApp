@extends('layouts.template')

@section('content')

<div class="hero-wrap js-fullheight" style="background-image: url('{{ asset('assets/images/bg_2.jpg') }}');"
    data-stellar-background-ratio="0.5">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text js-fullheight align-items-center justify-content-center"
            data-scrollax-parent="true">
            <div class="col-md-9 text text-center ftco-animate" data-scrollax=" properties: { translateY: '70%' }">
                <p class="caps" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }">Viaja a cualquier rincón
                    del mundo, sin dar vueltas</p>
                <h1 data-scrollax="properties: { translateY: '30%', opacity: 1.6 }">Haz que tu viaje sea increíble con
                    nosotros</h1>
            </div>
        </div>
    </div>
</div>

<section class="ftco-section ftco-no-pb ftco-no-pt">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="search-wrap-1 ftco-animate p-4">
                    <form action="{{ route('main.destinations') }}" method="GET" class="search-property-1">
                        <div class="row">
                            <div class="col-lg align-items-end">
                                <div class="form-group">
                                    <label for="#">Destino</label>
                                    <div class="form-field">
                                        <div class="icon"><span class="ion-ios-search"></span></div>
                                        <input type="text" name="search" class="form-control"
                                            placeholder="Buscar lugar">
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg align-items-end">
                                <div class="form-group">
                                    <label for="#">Tipo de Viaje</label>
                                    <div class="form-field">
                                        <div class="select-wrap">
                                            <div class="icon"><span class="ion-ios-arrow-down"></span></div>
                                            <select name="tipo_id" class="form-control" style="color: #666 !important;">
                                                <option value="">Cualquiera</option>
                                                @foreach($tipos as $tipo)
                                                <option value="{{ $tipo->id }}">{{ $tipo->nombre }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg align-items-end">
                                <div class="form-group">
                                    <label for="#">Ordenar por</label>
                                    <div class="form-field">
                                        <div class="select-wrap">
                                            <div class="icon"><span class="ion-ios-arrow-down"></span></div>
                                            <select name="sort_by" class="form-control" style="color: #666 !important;">
                                                <option value="created_at">Más recientes</option>
                                                <option value="precio_asc">Precio (Menor a Mayor)</option>
                                                <option value="precio_desc">Precio (Mayor a Menor)</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg align-items-end">
                                <div class="form-group">
                                    <label for="#">Presupuesto Max.</label>
                                    <div class="form-field">
                                        <div class="select-wrap">
                                            <div class="icon"><span class="ion-ios-arrow-down"></span></div>
                                            <input type="number" name="precio_max" class="form-control"
                                                placeholder="Ej: 2000" min="0" step="1">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg align-self-end">
                                <div class="form-group">
                                    <div class="form-field">
                                        <input type="submit" value="Buscar" class="form-control btn btn-primary">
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

<section class="ftco-section services-section bg-light">
    <div class="container">
        <div class="row d-flex">
            <div class="col-md-6 order-md-last heading-section pl-md-5 ftco-animate">
                <h2 class="mb-4">Es hora de empezar tu aventura</h2>
                <p>Preparamos los mejores paquetes vacacionales para que no tengas que preocuparte de nada. Solo elige
                    tu destino, reserva y disfruta de la experiencia.</p>
                <p><a href="{{ route('main.destinations') }}" class="btn btn-primary py-3 px-4">Ver Todos los
                        Destinos</a></p>
            </div>
            <div class="col-md-6">
                <div class="row">
                    <div class="col-md-6 d-flex align-self-stretch ftco-animate">
                        <div class="media block-6 services d-block">
                            <div class="icon"><span class="flaticon-paragliding"></span></div>
                            <div class="media-body">
                                <h3 class="heading mb-3">Actividades</h3>
                                <p>Aventuras emocionantes preparadas en cada destino que elijas.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 d-flex align-self-stretch ftco-animate">
                        <div class="media block-6 services d-block">
                            <div class="icon"><span class="flaticon-route"></span></div>
                            <div class="media-body">
                                <h3 class="heading mb-3">Organización</h3>
                                <p>Viajes estructurados milimétricamente para tu máxima comodidad.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 d-flex align-self-stretch ftco-animate">
                        <div class="media block-6 services d-block">
                            <div class="icon"><span class="flaticon-tour-guide"></span></div>
                            <div class="media-body">
                                <h3 class="heading mb-3">Guías Privados</h3>
                                <p>Expertos locales te mostrarán los secretos de cada país.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 d-flex align-self-stretch ftco-animate">
                        <div class="media block-6 services d-block">
                            <div class="icon"><span class="flaticon-map"></span></div>
                            <div class="media-body">
                                <h3 class="heading mb-3">Mejores Rutas</h3>
                                <p>Aprovecha el tiempo visitando los enclaves más emblemáticos.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="ftco-counter img" id="section-counter">
    <div class="container">
        <div class="row d-flex">
            <div class="col-md-6 d-flex">
                <div class="img d-flex align-self-stretch"
                    style="background-image:url({{ asset('assets/images/about.jpg') }});"></div>
            </div>
            <div class="col-md-6 pl-md-5 py-5">
                <div class="row justify-content-start pb-3">
                    <div class="col-md-12 heading-section ftco-animate">
                        <h2 class="mb-4">Haz que tu viaje sea memorable y seguro con nosotros</h2>
                        <p>Miles de clientes avalan la calidad de nuestros servicios turísticos año tras año.</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 justify-content-center counter-wrap ftco-animate">
                        <div class="block-18 text-center mb-4">
                            <div class="text">
                                <strong class="number" data-number="300">0</strong>
                                <span>Tours Exitosos</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 justify-content-center counter-wrap ftco-animate">
                        <div class="block-18 text-center mb-4">
                            <div class="text">
                                <strong class="number" data-number="24000">0</strong>
                                <span>Turistas Felices</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 justify-content-center counter-wrap ftco-animate">
                        <div class="block-18 text-center mb-4">
                            <div class="text">
                                <strong class="number" data-number="200">0</strong>
                                <span>Lugares Explorados</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section">
    <div class="container">
        <div class="row justify-content-center pb-4">
            <div class="col-md-12 heading-section text-center ftco-animate">
                <h2 class="mb-4">Top Destinos Más Populares</h2>
            </div>
        </div>
        <div class="row">
            @foreach($topPaises as $index => $lugar)
            @php $imgNum = ($index % 4) + 1; @endphp
            <div class="col-md-3 ftco-animate">
                <div class="project-destination">
                    <a href="{{ route('main.destinations', ['search' => $lugar->pais]) }}" class="img"
                        style="background-image: url({{ asset('assets/images/place-'.$imgNum.'.jpg') }});">
                        <div class="text">
                            <h3>{{ $lugar->pais }}</h3>
                            <span>{{ $lugar->total }} Paquetes disponibles</span>
                        </div>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="ftco-section ftco-no-pt">
    <div class="container">
        <div class="row justify-content-center pb-4">
            <div class="col-md-12 heading-section text-center ftco-animate">
                <h2 class="mb-4">Descubre Nuestras Opciones</h2>
            </div>
        </div>
        <div class="row d-flex flex-wrap">
            @foreach($destinosAzar as $vacacion)

            @php
            // Buscamos la primera foto de la galería de esta vacación
            $fotoModel = $vacacion->fotos->first();

            // Si existe, generamos la ruta al FotoController, si no, la de repuesto
            $urlFinal = $fotoModel
            ? route('foto.view', $fotoModel->id)
            : asset('assets/images/destination-1.jpg');
            @endphp

            <div class="col-md-4 ftco-animate d-flex align-items-stretch mb-4">

                <div class="project-wrap w-100 d-flex flex-column"
                    onclick="window.location.href='{{ route('vacacion.show', $vacacion) }}'"
                    style="cursor: pointer; box-shadow: 0 5px 20px rgba(0,0,0,0.05); border-radius: 10px; overflow: hidden;">

                    <a href="{{ route('vacacion.show', $vacacion) }}" class="img"
                        style="background-image: url('{{ $urlFinal }}'); min-height: 250px;"></a>

                    <div class="text p-4 d-flex flex-column flex-grow-1">
                        <span class="price">{{ number_format($vacacion->precio, 2) }} €</span>
                        <span class="days">{{ $vacacion->tipo->nombre ?? 'Pack' }}</span>
                        <h3><a href="{{ route('vacacion.show', $vacacion) }}">{{ $vacacion->titulo }}</a></h3>
                        <p class="location"><span class="ion-ios-map"></span> {{ $vacacion->pais }}</p>

                        <ul class="mt-auto border-top pt-3 d-flex justify-content-between">
                            <li><span class="flaticon-tour-guide"></span>Guía Incl.</li>
                            <li><span class="flaticon-king-size"></span>Hotel Disp.</li>
                        </ul>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="ftco-section testimony-section bg-bottom"
    style="background-image: url({{ asset('assets/images/bg_3.jpg') }});">
    <div class="container">
        <div class="row justify-content-center pb-4">
            <div class="col-md-7 text-center heading-section ftco-animate">
                <h2 class="mb-4">Opiniones de Nuestros Clientes</h2>
            </div>
        </div>
        <div class="row ftco-animate">
            <div class="col-md-12">
                <div class="carousel-testimony owl-carousel ftco-owl">
                    @forelse($ultimosComentarios as $index => $comentario)
                    @php $avatarNum = ($index % 3) + 1; @endphp
                    <div class="item">
                        <div class="testimony-wrap py-4">
                            <div class="text">
                                <p class="mb-4">"{{ \Illuminate\Support\Str::limit($comentario->texto, 120) }}"</p>
                                <div class="d-flex align-items-center">
                                    <div class="user-img"
                                        style="background-image: url({{ asset('assets/images/person_'.$avatarNum.'.jpg') }})">
                                    </div>
                                    <div class="pl-3">
                                        <p class="name">{{ $comentario->user->name }}</p>
                                        <span class="position">Viajó a: <br> <strong>{{ $comentario->vacacion->pais ??
                                                'Destino'
                                                }}</strong></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="item">
                        <p class="text-center text-white">Aún no hay valoraciones recientes.</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>

@endsection