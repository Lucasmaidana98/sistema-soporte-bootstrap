@extends('layouts.app')

@section('title', 'Crear Usuario')

@section('content')
<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Crear Nuevo Usuario</h1>
    <a href="{{ route('users.index') }}" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Volver
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Información del Usuario</h6>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('users.store') }}">
                    @csrf
                    
                    <div class="form-group">
                        <label for="name" class="form-label">Nombre Completo</label>
                        <input type="text" 
                               class="form-control @error('name') is-invalid @enderror" 
                               id="name" 
                               name="name" 
                               value="{{ old('name') }}"
                               placeholder="Nombre completo del usuario"
                               required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">Correo Electrónico</label>
                        <input type="email" 
                               class="form-control @error('email') is-invalid @enderror" 
                               id="email" 
                               name="email" 
                               value="{{ old('email') }}"
                               placeholder="usuario@ejemplo.com"
                               required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">Contraseña</label>
                        <input type="password" 
                               class="form-control @error('password') is-invalid @enderror" 
                               id="password" 
                               name="password"
                               placeholder="Contraseña segura"
                               required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">
                            La contraseña debe contener al menos 8 caracteres, una mayúscula, una minúscula, un número y un carácter especial.
                        </small>
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation" class="form-label">Confirmar Contraseña</label>
                        <input type="password" 
                               class="form-control @error('password_confirmation') is-invalid @enderror" 
                               id="password_confirmation" 
                               name="password_confirmation"
                               placeholder="Repetir contraseña"
                               required>
                        @error('password_confirmation')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    @if(auth()->user()->hasAnyRole(['admin', 'support']))
                    <div class="form-group">
                        <label class="form-label">Roles</label>
                        <div class="row">
                            @foreach($roles as $role)
                            <div class="col-md-4">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" 
                                           class="custom-control-input" 
                                           id="role_{{ $role->id }}" 
                                           name="roles[]" 
                                           value="{{ $role->name }}"
                                           {{ in_array($role->name, old('roles', [])) ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="role_{{ $role->id }}">
                                        <span class="badge badge-{{ $role->name === 'admin' ? 'danger' : ($role->name === 'support' ? 'warning' : 'primary') }}">
                                            {{ ucfirst($role->name) }}
                                        </span>
                                        @if($role->description)
                                        <small class="text-muted d-block">{{ $role->description }}</small>
                                        @endif
                                    </label>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @error('roles')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">
                            Si no seleccionas ningún rol, se asignará automáticamente el rol "user".
                        </small>
                    </div>
                    @endif

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Crear Usuario
                        </button>
                        <a href="{{ route('users.index') }}" class="btn btn-secondary">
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
                <h6 class="font-weight-bold">Requisitos de contraseña:</h6>
                <ul class="list-unstyled small">
                    <li><i class="fas fa-check text-success"></i> Mínimo 8 caracteres</li>
                    <li><i class="fas fa-check text-success"></i> Al menos una mayúscula</li>
                    <li><i class="fas fa-check text-success"></i> Al menos una minúscula</li>
                    <li><i class="fas fa-check text-success"></i> Al menos un número</li>
                    <li><i class="fas fa-check text-success"></i> Al menos un carácter especial (@$!%*?&)</li>
                </ul>
                
                <hr>
                
                <h6 class="font-weight-bold mt-3">Roles disponibles:</h6>
                <ul class="list-unstyled small">
                    @foreach($roles as $role)
                    <li class="mb-1">
                        <span class="badge badge-{{ $role->name === 'admin' ? 'danger' : ($role->name === 'support' ? 'warning' : 'primary') }}">
                            {{ ucfirst($role->name) }}
                        </span>
                        @if($role->description)
                        <br><small class="text-muted">{{ $role->description }}</small>
                        @endif
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection