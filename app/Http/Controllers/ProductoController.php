<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductoRequest;
use App\Models\Producto;
use App\Services\ProductoService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductoController extends Controller
{
    // Laravel inyecta el servicio automáticamente (inversión de dependencias)
    public function __construct(private ProductoService $servicio) {}

    public function index(Request $request): View
    {
        $buscar = $request->string('q')->trim()->toString();

        return view('productos.index', [
            'productos' => $this->servicio->paginar($buscar),
        ]);
    }

    public function create(): View
    {
        return view('productos.create', [
            'categorias' => $this->servicio->categorias(),
        ]);
    }

    public function store(ProductoRequest $request): RedirectResponse
    {
        $this->servicio->crear($request->validated());

        return redirect()->route('productos.index')
            ->with('exito', 'Producto creado correctamente.');
    }

    public function edit(Producto $producto): View
    {
        return view('productos.edit', [
            'producto'   => $producto,
            'categorias' => $this->servicio->categorias(),
        ]);
    }

    public function update(ProductoRequest $request, Producto $producto): RedirectResponse
    {
        $this->servicio->actualizar($producto, $request->validated());

        return redirect()->route('productos.index')
            ->with('exito', 'Producto actualizado correctamente.');
    }

    public function destroy(Producto $producto): RedirectResponse
    {
        try {
            $this->servicio->eliminar($producto);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('productos.index')
            ->with('exito', 'Producto eliminado.');
    }
}
