@extends('layouts.app')

@section('titulo', 'Editar producto')

@section('contenido')
    <h1 class="h3 mb-3">Editar producto</h1>

    <form action="{{ route('productos.update', $producto) }}" method="POST" novalidate>
        @csrf
        @method('PUT')
        @include('productos._form')

        <button class="btn btn-primary">Actualizar</button>
        <a href="{{ route('productos.index') }}" class="btn btn-link">Cancelar</a>
    </form>
@endsection
