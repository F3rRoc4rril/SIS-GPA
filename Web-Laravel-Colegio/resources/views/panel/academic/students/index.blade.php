@extends('adminlte::page')

@section('title', 'Alumnos')

@section('content_header')
    <h1>Gestión de Alumnos</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <a href="{{ route('admin.academic.students.create') }}" class="btn btn-primary">Nuevo Alumno</a>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>DNI / Código</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Apoderado</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $student)
                        <tr>
                            <td>{{ $student->enrollment_code }}</td>
                            <td>{{ $student->user->name }}</td>
                            <td>{{ $student->user->email }}</td>
                            <td>{{ $student->parentProfile ? $student->parentProfile->user->name : 'Sin asignar' }}</td>
                            <td>
                                @if($student->status == 'active')
                                    <span class="badge badge-success">Activo</span>
                                @elseif($student->status == 'transferred')
                                    <span class="badge badge-warning">Trasladado</span>
                                @elseif($student->status == 'graduated')
                                    <span class="badge badge-info">Graduado</span>
                                @elseif($student->status == 'suspended')
                                    <span class="badge badge-danger">Suspendido</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.academic.students.edit', $student) }}" class="btn btn-warning btn-sm">Editar</a>
                                <form action="{{ route('admin.academic.students.destroy', $student) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este alumno y su usuario?')">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-3">
                {{ $students->links() }}
            </div>
        </div>
    </div>
@stop