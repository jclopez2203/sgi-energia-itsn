@extends('layouts.admin')

@section('title', 'Mi Perfil')

@section('content')
<h1 class="h3 mb-4 text-gray-800">Mi Perfil</h1>

<div class="row">
    <div class="col-lg-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Información del Usuario</h6>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <div class="rounded-circle bg-primary text-white d-inline-flex justify-content-center align-items-center shadow" style="width: 100px; height: 100px; font-size: 3rem;">
                        <i class="fas fa-user"></i>
                    </div>
                </div>
                
                <form>
                    <div class="form-group">
                        <label class="small mb-1 font-weight-bold">Nombre Completo</label>
                        <input class="form-control" type="text" value="{{ Auth::user()->name }}" readonly>
                    </div>
                    <div class="form-group">
                        <label class="small mb-1 font-weight-bold">Correo Institucional</label>
                        <input class="form-control" type="text" value="{{ Auth::user()->email }}" readonly>
                    </div>
                    <div class="form-group">
                        <label class="small mb-1 font-weight-bold">Rol</label>
                        <input class="form-control" type="text" value="{{ Auth::user()->role }}" readonly>
                    </div>
                    <div class="form-group">
                        <label class="small mb-1 font-weight-bold">Fecha de Registro</label>
                        <input class="form-control" type="text" value="{{ Auth::user()->created_at->format('d M Y') }}" readonly>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection