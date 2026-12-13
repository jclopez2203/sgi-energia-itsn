@extends('layouts.auth')

@section('content')
<div class="card card-auth o-hidden border-0 my-5">
    <div class="card-body p-0">
        <!-- Mismo estilo de padding que en email.blade.php -->
        <div class="p-5">
            <div class="text-center mb-5">
                <p class="text-uppercase text-secondary font-weight-bold mb-2 subtitle-text">
                    Restablecer Acceso
                </p>
                <h1 class="h4 font-weight-bold mb-3">{{ __('Reset Password') }}</h1>
                <p class="mb-4 text-gray-600">
                    Ingresa tu correo y tu nueva contraseña para recuperar el acceso.
                </p>
            </div>

            <form class="user" method="POST" action="{{ route('password.update') }}">
                @csrf

                <input type="hidden" name="token" value="{{ $token }}">

                <!-- Email -->
                <div class="form-group mb-3">
                    <input id="email" type="email" class="form-control form-control-user @error('email') is-invalid @enderror" 
                           name="email" value="{{ $email ?? old('email') }}" required autocomplete="email" autofocus
                           placeholder="Correo Institucional (@itsn.edu.mx)"
                           style="font-size: 1.1rem;">

                    @error('email')
                        <span class="invalid-feedback ml-3" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <!-- Password -->
                <div class="form-group mb-3">
                    <input id="password" type="password" class="form-control form-control-user @error('password') is-invalid @enderror" 
                           name="password" required autocomplete="new-password"
                           placeholder="Nueva Contraseña">

                    @error('password')
                        <span class="invalid-feedback ml-3" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div class="form-group mb-4">
                    <input id="password-confirm" type="password" class="form-control form-control-user" 
                           name="password_confirmation" required autocomplete="new-password"
                           placeholder="Confirmar Nueva Contraseña">
                </div>

                <button type="submit" class="btn btn-primary btn-user btn-block shadow mt-4">
                    {{ __('Reset Password') }}
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
