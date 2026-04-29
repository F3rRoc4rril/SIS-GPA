@extends('adminlte::page')

@section('title', 'Apoderados')

@section('content_header')
    <h1>Gestión de Apoderados</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <a href="{{ route('admin.academic.parents.create') }}" class="btn btn-primary">Nuevo Apoderado</a>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Teléfono</th>
                        <th>Relación</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($parents as $parent)
                        <tr>
                            <td>{{ $parent->id }}</td>
                            <td>{{ $parent->user->name }}</td>
                            <td>{{ $parent->user->email }}</td>
                            <td>{{ $parent->phone }}</td>
                            <td>{{ $parent->relationship }}</td>
                            <td>
                                <a href="{{ route('admin.academic.parents.edit', $parent) }}" class="btn btn-warning btn-sm">Editar</a>
                                <form action="{{ route('admin.academic.parents.destroy', $parent) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este apoderado y su usuario?')">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-3">
                {{ $parents->links() }}
            </div>
        </div>
    </div>
@stop