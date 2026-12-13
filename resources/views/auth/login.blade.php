@extends('layouts.auth')

@section('content')
<div class="card card-auth o-hidden border-0 my-5">
    <div class="card-body p-0">
        <!-- Padding aumentado considerablemente para dar mucho aire -->
        <div class="p-5">
            <div class="text-center mb-5">
                <p class="text-uppercase text-secondary font-weight-bold mb-2 subtitle-text">
                    Gestión Energética ITSN
                </p>
                <h1 class="h4 font-weight-bold mb-0">Bienvenido</h1>
            </div>
            
            <form class="user" method="POST" action="{{ route('login') }}">
                @csrf
                
                <div class="form-group mb-5">
                    <label class="pl-3" for="exampleInputEmail">Correo Institucional</label>
                    <!-- Se agrega style="font-size: 1.5rem;" explícitamente -->
                    <input type="email" class="form-control form-control-user @error('email') is-invalid @enderror"
                        id="exampleInputEmail" aria-describedby="emailHelp"
                        name="email" value="{{ old('email') }}" required autocomplete="email" autofocus
                        placeholder="ejemplo@itsn.edu.mx"
                        style="font-size: 1.3rem;">
                    @error('email')
                        <span class="invalid-feedback ml-3" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="form-group mb-5">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="pl-3" for="exampleInputPassword">Contraseña</label>
                    </div>
                    <!-- Se agrega style="font-size: 1.5rem;" explícitamente -->
                    <input type="password" class="form-control form-control-user @error('password') is-invalid @enderror"
                        id="exampleInputPassword" name="password" required autocomplete="current-password"
                        style="font-size: 1.3rem;">
                    @error('password')
                        <span class="invalid-feedback ml-3" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="form-group mb-4">
                    <div class="custom-control custom-checkbox pl-4 ml-2">
                        <input type="checkbox" class="custom-control-input" id="customCheck" name="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="custom-control-label text-gray-600" for="customCheck">Mantener sesión iniciada</label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-user btn-block shadow mt-5">
                    INGRESAR AL SISTEMA
                </button>
            </form>
            
            <div class="mt-5 text-center">
                <a class="small font-weight-bold text-decoration-none text-gray-500 hover-primary" href="{{ route('password.request') }}">
                    ¿Has olvidado tu contraseña?
                </a>
            </div>
        </div>
    </div>
</div>
@endsection