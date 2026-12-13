@extends('layouts.auth')

@section('content')
<div class="card card-auth o-hidden border-0 my-5">
    <div class="card-body p-0">
        <!-- Mismo padding grande que el login -->
        <div class="p-5">
            <div class="text-center mb-5">
                <p class="text-uppercase text-secondary font-weight-bold mb-2 subtitle-text">
                    Recuperación
                </p>
                <h1 class="h4 font-weight-bold mb-3">¿Olvidaste tu contraseña?</h1>
                <p class="mb-4 text-gray-600" style="font-size: 1.1rem;">
                    No te preocupes. Ingresa tu correo institucional y te enviaremos un enlace para restablecerla.
                </p>
            </div>
            
            @if (session('status'))
                <div class="alert alert-success mb-4" role="alert" style="font-size: 1.1rem; border-radius: 10px;">
                    {{ session('status') }}
                </div>
            @endif

            <form class="user" method="POST" action="{{ route('password.email') }}">
                @csrf
                <div class="form-group mb-5">
                    <label class="pl-3" for="exampleInputEmail">Correo Institucional</label>
                    <!-- Se agrega style="font-size: 1.5rem;" explícitamente para asegurar que el texto sea gigante -->
                    <input type="email" class="form-control form-control-user @error('email') is-invalid @enderror"
                        id="exampleInputEmail" aria-describedby="emailHelp"
                        name="email" value="{{ old('email') }}" required autocomplete="email" autofocus
                        placeholder="ejemplo@itsn.edu.mx"
                        style="font-size: 1.5rem;"> 
                    @error('email')
                        <span class="invalid-feedback ml-3" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary btn-user btn-block shadow mt-4">
                    Enviar enlace
                </button>
            </form>
            
            <div class="mt-5 text-center">
                <a class="small font-weight-bold text-decoration-none text-gray-500 hover-primary" href="{{ route('login') }}">
                    <i class="fas fa-arrow-left mr-1"></i> Volver al inicio de sesión
                </a>
            </div>
        </div>
    </div>
</div>
@endsection