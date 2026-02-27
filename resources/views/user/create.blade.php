@extends('layouts.template')

@section('content')
<section class="hero-wrap hero-wrap-2"
    style="background-image: url('{{ asset('assets/images/bg_6.jpg') }}'); height: 300px;">
    <div class="overlay" style="height: 300px;"></div>
    <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center" style="height: 300px;">
            <div class="col-md-9 ftco-animate text-center mt-5">
                <h1 class="mb-3 bread">Registrar Usuario</h1>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section contact-section">
    <div class="container">
        <div class="row block-9 justify-content-center">
            <div class="col-md-6 d-flex">
                <form action="{{ route('user.store') }}" method="POST" class="bg-light p-5 contact-form w-100"
                    style="border-radius: 10px; box-shadow: 0 10px 20px rgba(0,0,0,0.05);">
                    @csrf

                    <h3 class="mb-4">Datos del Usuario</h3>

                    <div class="form-group">
                        <label for="name">Nombre Completo *</label>
                        <input type="text" name="name" id="name"
                            class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                        @error('name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label for="email">Correo Electrónico *</label>
                        <input type="email" name="email" id="email"
                            class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}"
                            required>
                        @error('email') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label for="password">Contraseña *</label>
                        <input type="password" name="password" id="password"
                            class="form-control @error('password') is-invalid @enderror" required
                            placeholder="Mínimo 8 caracteres">
                        @error('password') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label for="rol">Rol del Usuario *</label>
                        <select name="rol" id="rol" class="form-control @error('rol') is-invalid @enderror" required>
                            @if(in_array('user', $roles))
                            <option value="user" {{ old('rol')=='user' ? 'selected' : '' }}>Turista (User)</option>
                            @endif
                            @if(in_array('advanced', $roles))
                            <option value="advanced" {{ old('rol')=='advanced' ? 'selected' : '' }}>Gestor (Advanced)
                            </option>
                            @endif
                            @if(in_array('admin', $roles))
                            <option value="admin" {{ old('rol')=='admin' ? 'selected' : '' }}>Administrador Total
                                (Admin)</option>
                            @endif
                        </select>
                        @error('rol') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group mt-4 text-right">
                        <a href="{{ route('user.index') }}" class="btn btn-secondary py-3 px-4 mr-2">Cancelar</a>
                        <button type="submit" class="btn btn-primary py-3 px-4">Crear Usuario</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection