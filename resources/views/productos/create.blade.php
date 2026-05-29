@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1>Nuevo Producto</h1>
@stop

@section('content')
<form action="{{ route('productos.guardar') }}" method="POST">
    @csrf

    <input 
        type="hidden" 
        name="id" 
        value="{{ $producto->id ?? 0 }}">

    <div class="form-group mb-3">
        <label for="codigo">Código</label>
        <input 
            value="{{ $producto->codigo ?? '' }}" 
            name="codigo" 
            type="text" 
            class="form-control" 
            id="codigo"
            placeholder="Ingrese el código">
    </div>

    <div class="form-group mb-3">
        <label for="nombre">Nombre</label>
        <input 
            value="{{ $producto->nombre ?? '' }}" 
            name="nombre" 
            type="text" 
            class="form-control" 
            id="nombre"
            placeholder="Ingrese el nombre">
    </div>

    <div class="form-group mb-3">
        <label for="precio">Precio</label>
        <input 
            value="{{ $producto->precio ?? '' }}" 
            name="precio" 
            type="number" 
            step="0.01"
            class="form-control" 
            id="precio"
            placeholder="Ingrese el precio">
    </div>

    <div class="form-group mb-3">
        <label for="existencia">Existencia</label>
        <input 
            value="{{ $producto->existencia ?? '' }}" 
            name="existencia" 
            type="number" 
            class="form-control" 
            id="existencia"
            placeholder="Ingrese la existencia">
    </div>

    <button type="submit" class="btn btn-primary">
        Guardar
    </button>

</form>
@stop

@section('css')
    {{-- Add here extra stylesheets --}}
    {{-- <link rel="stylesheet" href="/css/admin_custom.css"> --}}
@stop

@section('js')
    <script> console.log("Hi, I'm using the Laravel-AdminLTE package!"); </script>
@stop