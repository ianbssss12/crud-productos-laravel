<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * La raíz redirige al listado de productos (paso 11).
     */
    public function test_la_raiz_redirige_al_listado(): void
    {
        $this->get('/')->assertRedirect('/productos');
    }

    public function test_el_listado_responde_correctamente(): void
    {
        $this->get('/productos')->assertOk();
    }
}
