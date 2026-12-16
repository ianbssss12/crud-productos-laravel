@extends('layouts.app')

@section('titulo', 'Listado de productos')

@section('contenido')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Productos</h1>
        <a href="{{ route('productos.create') }}" class="btn btn-primary">Nuevo producto</a>
    </div>

    <form method="GET" action="{{ route('productos.index') }}" class="row g-2 mb-3">
        <div class="col-sm-9">
            <input type="search" name="q" value="{{ request('q') }}"
                   class="form-control" placeholder="Buscar por nombre…">
        </div>
        <div class="col-sm-3 d-grid">
            <button class="btn btn-outline-secondary">Buscar</button>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>#</th><th>Nombre</th><th>Categoría</th>
                    <th class="text-end">Precio</th><th class="text-end">Stock</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($productos as $producto)
                    <tr>
                        <td>{{ $producto->id }}</td>
                        <td>{{ $producto->nombre }}</td>
                        <td>{{ $producto->categoria->nombre }}</td>
                        <td class="text-end">$ {{ number_format($producto->precio, 2) }}</td>
                        <td class="text-end">{{ $producto->stock }}</td>
                        <td class="text-end">
                            <a href="{{ route('productos.edit', $producto) }}"
                               class="btn btn-sm btn-outline-primary">Editar</a>
                            <form action="{{ route('productos.destroy', $producto) }}" method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('¿Eliminar este producto?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">No hay productos registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $productos->links() }}
@endsection
