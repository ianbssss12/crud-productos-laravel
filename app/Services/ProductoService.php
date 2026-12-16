<?php

namespace App\Services;

use App\Models\Categoria;
use App\Models\Producto;
use DomainException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ProductoService
{
    public function paginar(?string $buscar = null, int $porPagina = 10): LengthAwarePaginator
    {
        return Producto::with('categoria')
            ->when($buscar, fn ($q) => $q->where('nombre', 'like', "%{$buscar}%"))
            ->orderByDesc('id')
            ->paginate($porPagina)
            ->withQueryString();
    }

    public function categorias(): Collection
    {
        return Categoria::orderBy('nombre')->get();
    }

    public function crear(array $datos): Producto
    {
        return Producto::create($datos);
    }

    public function actualizar(Producto $producto, array $datos): Producto
    {
        $producto->update($datos);

        return $producto;
    }

    public function eliminar(Producto $producto): void
    {
        // Regla de negocio
        if ($producto->stock > 0) {
            throw new DomainException('No se puede eliminar un producto con stock disponible.');
        }

        $producto->delete();
    }
}
