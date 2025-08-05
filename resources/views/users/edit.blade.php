@extends('layouts.app')

@section('title', 'Editar Usuario')

@section('content')
<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Editar Usuario: {{ $user->name }}</h1>
    <a href="{{ route('users.show', $user) }}" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Volver
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Actualizar Información del Usuario</h6>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('users.update', $user) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group">
                        <label for="name" class="form-label">Nombre Completo</label>
                        <input type="text" 
                               class="form-control @error('name') is-invalid @enderror" 
                               id="name" 
                               name="name" 
                               value="{{ old('name', $user->name) }}"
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
                               value="{{ old('email', $user->email) }}"
                               placeholder="usuario@ejemplo.com"
                               required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">Nueva Contraseña</label>
                        <input type="password" 
                               class="form-control @error('password') is-invalid @enderror" 
                               id="password" 
                               name="password"
                               placeholder="Dejar en blanco para mantener la actual">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">
                            Solo completa este campo si deseas cambiar la contraseña.
                        </small>
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation" class="form-label">Confirmar Nueva Contraseña</label>
                        <input type="password" 
                               class="form-control @error('password_confirmation') is-invalid @enderror" 
                               id="password_confirmation" 
                               name="password_confirmation"
                               placeholder="Repetir nueva contraseña">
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
                                           {{ in_array($role->name, old('roles', $userRoles)) ? 'checked' : '' }}>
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
                            Los roles actuales del usuario se mantendrán si no se hacen cambios.
                        </small>
                    </div>
                    @endif

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Actualizar Usuario
                        </button>
                        <a href="{{ route('users.show', $user) }}" class="btn btn-secondary">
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
                <h6 class="m-0 font-weight-bold text-info">Información Actual</h6>
            </div>
            <div class="card-body text-center">
                <img class="img-profile rounded-circle mb-3" 
                     src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&size=128&background=858796&color=fff"
                     style="width: 128px; height: 128px;">
                <h5 class="font-weight-bold">{{ $user->name }}</h5>
                <p class="text-gray-600">{{ $user->email }}</p>
                
                <hr>
                
                <div class="text-left">
                    <p><strong>Roles actuales:</strong></p>
                    @foreach($user->roles as $role)
                        <span class="badge badge-{{ $role->name === 'admin' ? 'danger' : ($role->name === 'support' ? 'warning' : 'primary') }} mr-1">
                            {{ ucfirst($role->name) }}
                        </span>
                    @endforeach
                    @if($user->roles->isEmpty())
                        <span class="text-muted">Sin roles asignados</span>
                    @endif
                </div>
                
                <div class="text-left mt-3">
                    <small class="text-gray-600">
                        <strong>Registrado:</strong> {{ $user->created_at->format('d/m/Y') }}<br>
                        <strong>Última actualización:</strong> {{ $user->updated_at->format('d/m/Y H:i') }}
                    </small>
                </div>
            </div>
        </div>
        
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-warning">Requisitos de Contraseña</h6>
            </div>
            <div class="card-body">
                <ul class="list-unstyled small">
                    <li><i class="fas fa-check text-success"></i> Mínimo 8 caracteres</li>
                    <li><i class="fas fa-check text-success"></i> Al menos una mayúscula</li>
                    <li><i class="fas fa-check text-success"></i> Al menos una minúscula</li>
                    <li><i class="fas fa-check text-success"></i> Al menos un número</li>
                    <li><i class="fas fa-check text-success"></i> Al menos un carácter especial (@$!%*?&)</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection