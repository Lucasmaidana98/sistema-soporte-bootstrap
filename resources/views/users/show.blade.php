@extends('layouts.app')

@section('title', 'Ver Usuario')

@section('content')
<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Perfil de Usuario</h1>
    <div>
        @if(auth()->user()->hasAnyRole(['admin', 'support']) || auth()->id() === $user->id)
        <a href="{{ route('users.edit', $user) }}" class="d-none d-sm-inline-block btn btn-sm btn-warning shadow-sm">
            <i class="fas fa-edit fa-sm text-white-50"></i> Editar
        </a>
        @endif
        <a href="{{ route('users.index') }}" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Volver
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <!-- User Details -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Información del Usuario</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <strong>Nombre:</strong>
                        <p class="text-gray-800">{{ $user->name }}</p>
                    </div>
                    <div class="col-md-6">
                        <strong>Email:</strong>
                        <p class="text-gray-800">{{ $user->email }}</p>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <strong>Roles asignados:</strong>
                        <p>
                            @foreach($user->roles as $role)
                                <span class="badge badge-{{ $role->name === 'admin' ? 'danger' : ($role->name === 'support' ? 'warning' : 'primary') }} mr-1">
                                    {{ ucfirst($role->name) }}
                                </span>
                            @endforeach
                            @if($user->roles->isEmpty())
                                <span class="text-muted">Sin roles asignados</span>
                            @endif
                        </p>
                    </div>
                    <div class="col-md-6">
                        <strong>Estado de email:</strong>
                        <p>
                            @if($user->email_verified_at)
                                <span class="badge badge-success">Verificado</span>
                                <small class="text-muted d-block">{{ $user->email_verified_at->format('d/m/Y H:i') }}</small>
                            @else
                                <span class="badge badge-warning">No verificado</span>
                            @endif
                        </p>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <strong>Registrado:</strong>
                        <p class="text-gray-600">{{ $user->created_at->format('d/m/Y H:i:s') }}</p>
                    </div>
                    <div class="col-md-6">
                        <strong>Última actualización:</strong>
                        <p class="text-gray-600">{{ $user->updated_at->format('d/m/Y H:i:s') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-info">Avatar</h6>
            </div>
            <div class="card-body text-center">
                <img class="img-profile rounded-circle mb-3" 
                     src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&size=128&background=858796&color=fff"
                     style="width: 128px; height: 128px;">
                <h5 class="font-weight-bold">{{ $user->name }}</h5>
                <p class="text-gray-600">{{ $user->email }}</p>
            </div>
        </div>
        
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-info">Estadísticas</h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-12 mb-3">
                        <i class="fas fa-user-tag fa-2x text-primary"></i>
                        <h4 class="font-weight-bold text-primary mt-2">{{ $user->roles->count() }}</h4>
                        <p class="text-gray-600 small">Rol{{ $user->roles->count() != 1 ? 'es' : '' }} asignado{{ $user->roles->count() != 1 ? 's' : '' }}</p>
                    </div>
                </div>
                
                <div class="row text-center">
                    <div class="col-12">
                        <small class="text-gray-600">
                            <i class="fas fa-calendar"></i> 
                            Miembro desde {{ $user->created_at->format('M Y') }}
                        </small>
                    </div>
                </div>
            </div>
        </div>
        
        @if(auth()->user()->hasRole('admin') && auth()->id() !== $user->id)
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-danger">Zona de Peligro</h6>
            </div>
            <div class="card-body">
                <p class="text-gray-600 small">
                    Una vez eliminado, este usuario no se puede recuperar. Por favor, ten cuidado.
                </p>
                <form method="POST" action="{{ route('users.destroy', $user) }}" 
                      onsubmit="return confirm('¿Estás seguro de eliminar este usuario? Esta acción no se puede deshacer.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="fas fa-trash"></i> Eliminar Usuario
                    </button>
                </form>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection