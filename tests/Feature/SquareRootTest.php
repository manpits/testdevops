<?php

namespace Tests\Feature;

use Tests\TestCase;

class SquareRootTest extends TestCase
{
    public function test_square_root_page_loads_successfully(): void
    {
        $response = $this->get('/square-root');

        $response->assertStatus(200);
        $response->assertSee('Kalkulator Akar Kuadrat');
    }

    public function test_calculates_square_root_for_valid_number(): void
    {
        $response = $this->post('/square-root', [
            'number' => '16',
        ]);

        $response->assertStatus(200);
        $response->assertSee('Akar kuadrat dari');
        $response->assertSee('4');
    }

    public function test_rejects_negative_number(): void
    {
        $response = $this->post('/square-root', [
            'number' => '-9',
        ]);

        $response->assertSessionHasErrors('number');
    }

    public function test_rejects_non_numeric_input(): void
    {
        $response = $this->post('/square-root', [
            'number' => 'abc',
        ]);

        $response->assertSessionHasErrors('number');
    }
}
