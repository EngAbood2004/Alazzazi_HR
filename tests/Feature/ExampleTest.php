<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login_and_can_open_first_run_setup(): void
    {
        $this->get('/')->assertRedirect(route('login'));
        $this->get('/setup')->assertOk()->assertSee('إنشاء مدير النظام');
    }
}
