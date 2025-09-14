@extends('layouts.app')

@section('title', 'Dashboard')

@push('styles')
    <link rel="stylesheet" href="{{ asset('template/assets/vendor/libs/apex-charts/apex-charts.css') }}" />
    <link rel="stylesheet" href="{{ asset('template/assets/vendor/css/pages/cards-advance.css') }}" />
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <h4 class="fw-bold py-3 mb-4">Dashboard</h4>
    </div>
</div>

<div class="row">
    <div class="col-md-4 col-sm-6 mb-4">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between pb-0">
                <div class="card-title mb-0">
                    <h5 class="m-0 me-2">Usuarios</h5>
                </div>
                <div class="dropdown">
                    <i class="ti ti-users text-primary ti-lg"></i>
                </div>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="d-flex flex-column align-items-center gap-1">
                        <h2 class="mb-2">{{ $totalUsers }}</h2>
                        <span>Total de Usuarios</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4 col-sm-6 mb-4">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between pb-0">
                <div class="card-title mb-0">
                    <h5 class="m-0 me-2">Productos</h5>
                </div>
                <div class="dropdown">
                    <i class="ti ti-package text-success ti-lg"></i>
                </div>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="d-flex flex-column align-items-center gap-1">
                        <h2 class="mb-2">{{ $totalProducts }}</h2>
                        <span>Total de Productos</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4 col-sm-6 mb-4">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between pb-0">
                <div class="card-title mb-0">
                    <h5 class="m-0 me-2">Clientes</h5>
                </div>
                <div class="dropdown">
                    <i class="ti ti-building text-warning ti-lg"></i>
                </div>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="d-flex flex-column align-items-center gap-1">
                        <h2 class="mb-2">{{ $totalClients }}</h2>
                        <span>Total de Clientes</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <h5 class="card-header">Acciones Rápidas</h5>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <a href="{{ route('users.create') }}" class="btn btn-primary w-100">
                            <i class="ti ti-user-plus me-2"></i>Crear Usuario
                        </a>
                    </div>
                    <div class="col-md-4 mb-3">
                        <a href="{{ route('products.create') }}" class="btn btn-success w-100">
                            <i class="ti ti-package me-2"></i>Crear Producto
                        </a>
                    </div>
                    <div class="col-md-4 mb-3">
                        <a href="{{ route('clients.create') }}" class="btn btn-warning w-100">
                            <i class="ti ti-building-store me-2"></i>Crear Cliente
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
