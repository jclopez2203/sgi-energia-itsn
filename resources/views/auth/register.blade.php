@extends('layouts.auth')

@section('content')
<div class="card card-auth o-hidden border-0 shadow-lg my-5">
    <div class="card-body p-0">
        <!-- Nested Row within Card Body -->
        <div class="row">
            <div class="col-lg-5 d-none d-lg-block bg-register-image">
                <i class="fas fa-user-plus bg-icon"></i>
            </div>
            <div class="col-lg-7">
                <div class="p-5">
                    <div class="text-center">
                        <h1 class="h4 text-gray-900 mb-4 font-weight-bold">Crear una Cuenta</h1>
                    </div>
                    <form class="user" method="POST" action="{{ route('register') }}">
                        @csrf
                        
                        <div class="form-group">
                            <input type="text" class="form-control form-control-user @error('name') is-invalid @enderror" 
                                id="exampleFirstName" placeholder="Nombre Completo"
                                name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>
                            @error('name')
                                <span class="invalid-feedback ml-3" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <input type="email" class="form-control form-control-user @error('email') is-invalid @enderror" 
                                id="exampleInputEmail" placeholder="Correo Institucional"
                                name="email" value="{{ old('email') }}" required autocomplete="email">
                            @error('email')
                                <span class="invalid-feedback ml-3" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="form-group row">
                            <div class="col-sm-6 mb-3 mb-sm-0">
                                <input type="password" class="form-control form-control-user @error('password') is-invalid @enderror"
                                    id="exampleInputPassword" placeholder="Contraseña"
                                    name="password" required autocomplete="new-password">
                                @error('password')
                                    <span class="invalid-feedback ml-3" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                            <div class="col-sm-6">
                                <input type="password" class="form-control form-control-user"
                                    id="exampleRepeatPassword" placeholder="Repetir Contraseña"
                                    name="password_confirmation" required autocomplete="new-password">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-user btn-block shadow">
                            Registrar Cuenta
                        </button>
                    </form>
                    <hr>
                    <div class="text-center">
                        <a class="small font-weight-bold" href="{{ route('password.request') }}">¿Olvidaste tu contraseña?</a>
                    </div>
                    <div class="text-center">
                        <a class="small font-weight-bold" href="{{ route('login') }}">¿Ya tienes una cuenta? ¡Inicia Sesión!</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection