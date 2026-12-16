@extends('layouts.app')

@section('titulo', 'Nuevo producto')

@section('contenido')
    <h1 class="h3 mb-3">Nuevo producto</h1>

    <form action="{{ route('productos.store') }}" method="POST" novalidate>
        @csrf
        @include('productos._form')

        <button class="btn btn-primary">Guardar</button>
        <a href="{{ route('productos.index') }}" class="btn btn-link">Cancelar</a>
    </form>
@endsection
