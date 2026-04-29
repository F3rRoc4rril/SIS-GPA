@extends('adminlte::page')

@section('title', 'Panel Administrativo')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="m-0">
            <i class="fas fa-tachometer-alt mr-2 text-primary"></i>
            Panel Administrativo
        </h1>
        <small class="text-muted">{{ now()->format('d/m/Y H:i') }}</small>
    </div>
@stop

@section('content')
<div class="container-fluid">

    {{-- Bienvenida --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card card-primary card-outline">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="mr-3">
                            <i class="fas fa-user-shield fa-3x text-primary"></i>
                        </div>
                        <div>
                            <h4 class="mb-1">Bienvenido, {{ Auth::user()->name }} 👋</h4>
                            <p class="mb-0 text-muted">
                                Rol: <span class="badge badge-primary">{{ Auth::user()->getRoleNames()->first() }}</span>
                                &nbsp;·&nbsp; {{ now()->format('l, d \d\e F \d\e Y') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tarjetas de resumen --}}
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>0</h3>
                    <p>Usuarios</p>
                </div>
                <div class="icon">
                    <i class="fas fa-users"></i>
                </div>
                <a href="#" class="small-box-footer">
                    Ver más <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>0</h3>
                    <p>Alumnos</p>
                </div>
                <div class="icon">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <a href="#" class="small-box-footer">
                    Ver más <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>0</h3>
                    <p>Docentes</p>
                </div>
                <div class="icon">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
                <a href="#" class="small-box-footer">
                    Ver más <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>0</h3>
                    <p>Cursos</p>
                </div>
                <div class="icon">
                    <i class="fas fa-book"></i>
                </div>
                <a href="#" class="small-box-footer">
                    Ver más <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
    </div>

    {{-- Actividad reciente --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-history mr-1"></i>
                        Actividad Reciente
                    </h3>
                </div>
                <div class="card-body">
                    <p class="text-muted text-center py-4">
                        <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                        No hay actividad reciente registrada.
                    </p>
                </div>
            </div>
        </div>
    </div>

</div>
@stop

@section('css')
    <style>
        .small-box .icon { font-size: 70px; }
    </style>
@stop

@section('js')
    <script>
        console.log('Panel Admin cargado correctamente.');
    </script>
@stop
