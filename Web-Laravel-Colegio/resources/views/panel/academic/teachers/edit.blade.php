@extends('adminlte::page')

@section('title', 'Editar Docente')

@section('content_header')
    <h1>Editar Docente</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.academic.teachers.update', $teacher) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6 form-group">
                        <label>Nombre Completo</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $teacher->user->name) }}" required>
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $teacher->user->email) }}" required>
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Contraseña (dejar en blanco para mantener actual)</label>
                        <input type="password" name="password" class="form-control">
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Especialidad</label>
                        <input type="text" name="specialty" class="form-control" value="{{ old('specialty', $teacher->specialty) }}">
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Fecha de Contratación</label>
                        <input type="date" name="hire_date" class="form-control" value="{{ old('hire_date', $teacher->hire_date?->format('Y-m-d')) }}">
                    </div>
                    <div class="col-md-6 form-group mt-4">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" {{ old('is_active', $teacher->is_active) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="is_active">Activo</label>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary mt-3">Actualizar</button>
                <a href="{{ route('admin.academic.teachers.index') }}" class="btn btn-secondary mt-3">Cancelar</a>
            </form>
        </div>
    </div>
@stop