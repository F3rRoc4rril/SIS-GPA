@extends('adminlte::page')

@section('title', 'Nuevo Alumno')

@section('content_header')
    <h1>Crear Alumno</h1>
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

            <form action="{{ route('admin.academic.students.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6 form-group">
                        <label>Nombre Completo</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Contraseña</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Confirmar Contraseña</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Código de Matrícula / DNI</label>
                        <input type="text" name="enrollment_code" class="form-control" value="{{ old('enrollment_code') }}" required>
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Fecha de Nacimiento</label>
                        <input type="date" name="birth_date" class="form-control" value="{{ old('birth_date') }}">
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Apoderado</label>
                        <select name="parent_profile_id" class="form-control">
                            <option value="">Ninguno</option>
                            @foreach($parents as $parent)
                                <option value="{{ $parent->id }}" {{ old('parent_profile_id') == $parent->id ? 'selected' : '' }}>
                                    {{ $parent->user->name }} - {{ $parent->relationship }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Estado</label>
                        <select name="status" class="form-control" required>
                            <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Activo</option>
                            <option value="transferred" {{ old('status') == 'transferred' ? 'selected' : '' }}>Trasladado</option>
                            <option value="graduated" {{ old('status') == 'graduated' ? 'selected' : '' }}>Graduado</option>
                            <option value="suspended" {{ old('status') == 'suspended' ? 'selected' : '' }}>Suspendido</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary mt-3">Guardar</button>
                <a href="{{ route('admin.academic.students.index') }}" class="btn btn-secondary mt-3">Cancelar</a>
            </form>
        </div>
    </div>
@stop