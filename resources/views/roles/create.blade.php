@extends('layouts.app')

@section('title', 'Crear Rol')

@section('content')
<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Crear Nuevo Rol</h1>
    <a href="{{ route('roles.index') }}" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Volver
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Información del Rol</h6>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('roles.store') }}">
                    @csrf
                    
                    <div class="form-group">
                        <label for="name" class="form-label">Nombre del Rol</label>
                        <input type="text" 
                               class="form-control @error('name') is-invalid @enderror" 
                               id="name" 
                               name="name" 
                               value="{{ old('name') }}"
                               placeholder="Ej: moderator, editor, etc."
                               required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">
                            El nombre debe empezar con una letra y solo puede contener letras, números y guiones bajos.
                        </small>
                    </div>

                    <div class="form-group">
                        <label for="description" class="form-label">Descripción</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" 
                                  name="description" 
                                  rows="3"
                                  placeholder="Descripción del rol y sus responsabilidades...">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" 
                                   class="custom-control-input" 
                                   id="active" 
                                   name="active" 
                                   value="1" 
                                   {{ old('active', true) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="active">Rol activo</label>
                        </div>
                        <small class="form-text text-muted">
                            Solo los roles activos pueden ser asignados a usuarios.
                        </small>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Crear Rol
                        </button>
                        <a href="{{ route('roles.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-info">Información</h6>
            </div>
            <div class="card-body">
                <h6 class="font-weight-bold">Convenciones de nombres:</h6>
                <ul class="list-unstyled">
                    <li><i class="fas fa-check text-success"></i> admin</li>
                    <li><i class="fas fa-check text-success"></i> user_manager</li>
                    <li><i class="fas fa-check text-success"></i> support123</li>
                </ul>
                
                <h6 class="font-weight-bold mt-3">No válidos:</h6>
                <ul class="list-unstyled">
                    <li><i class="fas fa-times text-danger"></i> 123admin</li>
                    <li><i class="fas fa-times text-danger"></i> user-manager</li>
                    <li><i class="fas fa-times text-danger"></i> support role</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection