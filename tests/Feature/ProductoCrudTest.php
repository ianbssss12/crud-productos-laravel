<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductoCrudTest extends TestCase
{
    use RefreshDatabase; // reinicia la base de pruebas en cada test

    public function test_crea_un_producto_valido(): void
    {
        $categoria = Categoria::factory()->create();

        $this->post(route('productos.store'), [
            'categoria_id' => $categoria->id,
            'nombre'       => 'Teclado',
            'precio'       => 25.50,
            'stock'        => 10,
        ])->assertRedirect(route('productos.index'));

        $this->assertDatabaseHas('productos', ['nombre' => 'Teclado']);
    }

    public function test_rechaza_un_nombre_vacio(): void
    {
        $categoria = Categoria::factory()->create();

        $this->post(route('productos.store'), [
            'categoria_id' => $categoria->id,
            'nombre'       => '',
            'precio'       => 1,
            'stock'        => 1,
        ])->assertSessionHasErrors('nombre');
    }

    public function test_no_elimina_un_producto_con_stock(): void
    {
        $producto = Producto::factory()->create(['stock' => 5]);

        $this->delete(route('productos.destroy', $producto))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('productos', ['id' => $producto->id]);
    }

    public function test_elimina_un_producto_sin_stock(): void
    {
        $producto = Producto::factory()->create(['stock' => 0]);

        $this->delete(route('productos.destroy', $producto))
            ->assertRedirect(route('productos.index'));

        $this->assertDatabaseMissing('productos', ['id' => $producto->id]);
    }
}
