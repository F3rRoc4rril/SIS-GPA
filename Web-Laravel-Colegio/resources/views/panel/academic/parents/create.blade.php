@extends('adminlte::page')

@section('title', 'Nuevo Apoderado')

@section('content_header')
    <h1>Crear Apoderado</h1>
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

            <form action="{{ route('admin.academic.parents.store') }}" method="POST">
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
                        <label>Teléfono</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Dirección</label>
                        <input type="text" name="address" class="form-control" value="{{ old('address') }}">
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Relación con el alumno</label>
                        <select name="relationship" class="form-control">
                            <option value="">Seleccione...</option>
                            <option value="Padre" {{ old('relationship') == 'Padre' ? 'selected' : '' }}>Padre</option>
                            <option value="Madre" {{ old('relationship') == 'Madre' ? 'selected' : '' }}>Madre</option>
                            <option value="Tutor" {{ old('relationship') == 'Tutor' ? 'selected' : '' }}>Tutor</option>
                            <option value="Otro" {{ old('relationship') == 'Otro' ? 'selected' : '' }}>Otro</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary mt-3">Guardar</button>
                <a href="{{ route('admin.academic.parents.index') }}" class="btn btn-secondary mt-3">Cancelar</a>
            </form>
        </div>
    </div>
@stop