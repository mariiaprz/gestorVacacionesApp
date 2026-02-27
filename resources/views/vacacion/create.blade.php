@extends('layouts.template')

@section('content')
<section class="hero-wrap hero-wrap-2"
    style="background-image: url('{{ asset('assets/images/bg_6.jpg') }}'); height: 300px;">
    <div class="overlay" style="height: 300px;"></div>
    <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center" style="height: 300px;">
            <div class="col-md-9 ftco-animate text-center mt-5">
                <h1 class="mb-3 bread">Nuevo Destino</h1>
                <p class="breadcrumbs">
                    <span class="mr-2"><a href="#">Panel Admin <i class="ion-ios-arrow-forward"></i></a></span>
                    <span>Crear Viaje</span>
                </p>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section contact-section">
    <div class="container">
        <div class="row block-9 justify-content-center">
            <div class="col-md-8 d-flex">
                <form action="{{ route('vacacion.store') }}" method="POST" enctype="multipart/form-data"
                    class="bg-light p-5 contact-form w-100"
                    style="border-radius: 10px; box-shadow: 0 10px 20px rgba(0,0,0,0.05);">
                    @csrf

                    <h3 class="mb-4">Datos del Paquete Vacacional</h3>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="titulo">Título del Viaje *</label>
                            <input type="text" name="titulo" id="titulo"
                                class="form-control @error('titulo') is-invalid @enderror" value="{{ old('titulo') }}"
                                required placeholder="Ej. Escapada a París">
                            @error('titulo') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>

                        <div class="col-md-6 form-group">
                            <label for="pais">País *</label>
                            <input type="text" name="pais" id="pais"
                                class="form-control @error('pais') is-invalid @enderror" value="{{ old('pais') }}"
                                required placeholder="Ej. Francia">
                            @error('pais') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="precio">Precio (€) *</label>
                            <input type="number" step="0.01" name="precio" id="precio"
                                class="form-control @error('precio') is-invalid @enderror" value="{{ old('precio') }}"
                                required placeholder="Ej. 450.50">
                            @error('precio') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>

                        <div class="col-md-6 form-group">
                            <label for="idtipo">Categoría (Tipo) *</label>
                            <select name="idtipo" id="idtipo" class="form-control @error('idtipo') is-invalid @enderror"
                                required>
                                <option value="">-- Selecciona un tipo --</option>
                                @foreach($tipos as $tipo)
                                <option value="{{ $tipo->id }}" {{ old('idtipo')==$tipo->id ? 'selected' : '' }}>{{
                                    $tipo->nombre }}</option>
                                @endforeach
                            </select>
                            @error('idtipo') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="descripcion">Descripción del Viaje *</label>
                        <textarea name="descripcion" id="descripcion" cols="30" rows="5"
                            class="form-control @error('descripcion') is-invalid @enderror" required
                            placeholder="Detalla el itinerario, hoteles, etc.">{{ old('descripcion') }}</textarea>
                        @error('descripcion') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label for="fotos">Imágenes del destino</label>
                        <input type="file" name="fotos[]" id="fotos"
                            class="form-control-file @error('fotos.*') is-invalid @enderror" accept="image/*" multiple>
                        <small class="form-text text-muted">Sube imágenes atractivas para el catálogo.</small>
                        @error('fotos.*') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group mt-4 text-right">
                        <a href="{{ route('vacacion.index') }}" class="btn btn-secondary py-3 px-4 mr-2">Cancelar</a>
                        <button type="submit" class="btn btn-primary py-3 px-4">Guardar Destino</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection