@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
</div>

<!-- Content Row -->
<div class="row">
    <!-- Bienvenida Card -->
    <div class="col-xl-12 col-md-12 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Bienvenido</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ $user->name }}
                        </div>
                        <div class="text-xs text-gray-600 mt-1">
                            Rol: <span class="badge badge-primary">{{ ucfirst($userRole) }}</span>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-user fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Content Row -->
<div class="row">
    @if($user->hasRole('admin'))
    <!-- Admin Panel -->
    <div class="col-xl-6 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Panel de Administración</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">Acceso completo</div>
                        <small class="text-gray-600">Gestiona usuarios y roles del sistema</small>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-cog fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    @if($user->hasAnyRole(['admin', 'support']))
    <!-- Support Panel -->
    <div class="col-xl-6 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Sistema de Soporte</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">Activo</div>
                        <small class="text-gray-600">Gestiona tickets y usuarios</small>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-headset fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Content Row -->
<div class="row">
    <!-- Quick Actions -->
    <div class="col-lg-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Acciones Rápidas</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <a href="{{ route('users.index') }}" class="btn btn-outline-primary btn-block">
                            <i class="fas fa-users fa-sm"></i> Ver Usuarios
                        </a>
                    </div>
                    @if($user->hasRole('admin'))
                    <div class="col-md-4 mb-3">
                        <a href="{{ route('roles.index') }}" class="btn btn-outline-success btn-block">
                            <i class="fas fa-user-tag fa-sm"></i> Gestionar Roles
                        </a>
                    </div>
                    <div class="col-md-4 mb-3">
                        <a href="{{ route('users.create') }}" class="btn btn-outline-info btn-block">
                            <i class="fas fa-user-plus fa-sm"></i> Crear Usuario
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection