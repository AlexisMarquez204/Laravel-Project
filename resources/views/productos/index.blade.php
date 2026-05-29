@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1>Lista de productos</h1>
@stop

@section('content')
    <p>Welcome to this beautiful admin panel.</p>

<table class="table">
    <thead>
        <tr>
            <th scope="col">ID</th>
            <th scope="col">Código</th>
            <th scope="col">Descripción</th>
            <th scope="col">Precio</th>
            <th scope="col">Existencias</th>
            <th scope="col">Acciones</th>
        </tr>
    </thead>

    <tbody>
    @foreach ($productos as $item)
        <tr>
            <td>{{ $item->id }}</td>
            <td>{{ $item->codigo }}</td>
            <td>{{ $item->nombre }}</td>
            <td>{{ $item->precio }}</td>
            <td>{{ $item->existencia }}</td>
            <td>
                <a class="btn btn-primary"
                   href="{{ route('productos.edit', $item->id) }}">
                    Editar
                </a>

                <a class="btn btn-danger"
                   href="{{ route('productos.eliminar', $item->id) }}">
                    Eliminar
                </a>
            </td>
        </tr>
    @endforeach
</tbody>
</table>
@stop

@section('css')
    {{-- Add here extra stylesheets --}}
    {{-- <link rel="stylesheet" href="/css/admin_custom.css"> --}}
@stop

@section('js')
    <script> console.log("Hi, I'm using the Laravel-AdminLTE package!"); </script>
@stop
