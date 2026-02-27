@extends('layouts.template')

@section('content')
<section class="hero-wrap hero-wrap-2"
    style="background-image: url('{{ asset('assets/images/bg_6.jpg') }}'); height: 300px;">
    <div class="overlay" style="height: 300px;"></div>
    <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center" style="height: 300px;">
            <div class="col-md-9 ftco-animate text-center mt-5">
                <h1 class="mb-3 bread">Editar Tipo</h1>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section contact-section">
    <div class="container">
        <div class="row block-9 justify-content-center">
            <div class="col-md-6 d-flex">
                <form action="{{ route('tipo.update', $tipo) }}" method="POST" class="bg-light p-5 contact-form w-100"
                    style="border-radius: 10px; box-shadow: 0 10px 20px rgba(0,0,0,0.05);">
                    @csrf
                    @method('PUT')

                    <h3 class="mb-4">Modificar Tipo</h3>

                    <div class="form-group">
                        <label for="nombre">Nombre del Tipo *</label>
                        <input type="text" name="nombre" id="nombre"
                            class="form-control @error('nombre') is-invalid @enderror"
                            value="{{ old('nombre', $tipo->nombre) }}" required>
                        @error('nombre') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group mt-4 text-right">
                        <a href="{{ route('tipo.index') }}" class="btn btn-secondary py-3 px-4 mr-2">Cancelar</a>
                        <button type="submit" class="btn btn-primary py-3 px-4">Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection