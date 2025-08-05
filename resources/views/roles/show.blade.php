@extends('layouts.app')

@section('title', 'Ver Rol')

@section('content')
<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Detalles del Rol</h1>
    <div>
        @if(auth()->user()->hasRole('admin'))
        <a href="{{ route('roles.edit', $role) }}" class="d-none d-sm-inline-block btn btn-sm btn-warning shadow-sm">
            <i class="fas fa-edit fa-sm text-white-50"></i> Editar
        </a>
        @endif
        <a href="{{ route('roles.index') }}" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Volver
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <!-- Role Details -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Información del Rol</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <strong>Nombre:</strong>
                        <p class="text-gray-800">{{ $role->name }}</p>
                    </div>
                    <div class="col-md-6">
                        <strong>Estado:</strong>
                        <p>
                            @if($role->active)
                                <span class="badge badge-success">Activo</span>
                            @else
                                <span class="badge badge-secondary">Inactivo</span>
                            @endif
                        </p>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12">
                        <strong>Descripción:</strong>
                        <p class="text-gray-800">{{ $role->description ?: 'Sin descripción' }}</p>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <strong>Creado:</strong>
                        <p class="text-gray-600">{{ $role->created_at->format('d/m/Y H:i:s') }}</p>
                    </div>
                    <div class="col-md-6">
                        <strong>Actualizado:</strong>
                        <p class="text-gray-600">{{ $role->updated_at->format('d/m/Y H:i:s') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Users with this role -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    Usuarios con este rol ({{ $users->total() }})
                </h6>
            </div>
            <div class="card-body">
                @if($users->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Fecha de Registro</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <a href="{{ route('users.show', $user) }}" class="btn btn-info btn-sm">
                                        <i class="fas fa-eye"></i> Ver
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <div class="d-flex justify-content-center">
                    {{ $users->links() }}
                </div>
                @else
                <div class="text-center text-gray-500">
                    <i class="fas fa-users fa-3x mb-3"></i>
                    <p>No hay usuarios asignados a este rol.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-info">Estadísticas</h6>
            </div>
            <div class="card-body">
                <div class="text-center">
                    <div class="mb-3">
                        <i class="fas fa-users fa-2x text-primary"></i>
                    </div>
                    <h4 class="font-weight-bold text-primary">{{ $role->users_count }}</h4>
                    <p class="text-gray-600">Usuario{{ $role->users_count != 1 ? 's' : '' }} asignado{{ $role->users_count != 1 ? 's' : '' }}</p>
                </div>
            </div>
        </div>
        
        @if(auth()->user()->hasRole('admin'))
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-danger">Zona de Peligro</h6>
            </div>
            <div class="card-body">
                <p class="text-gray-600 small">
                    Una vez eliminado, este rol no se puede recuperar. Por favor, ten cuidado.
                </p>
                <form method="POST" action="{{ route('roles.destroy', $role) }}" 
                      onsubmit="return confirm('¿Estás seguro de eliminar este rol? Esta acción no se puede deshacer.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" 
                            {{ $role->users_count > 0 ? 'disabled title=No se puede eliminar un rol con usuarios asignados' : '' }}>
                        <i class="fas fa-trash"></i> Eliminar Rol
                    </button>
                </form>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection