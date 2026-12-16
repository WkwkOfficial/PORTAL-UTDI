<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_application_root_redirects_to_frontend(): void
    {
        $this->get('/')->assertRedirect(config('app.frontend_url'));
    }

    public function test_admin_paths_redirect_to_frontend(): void
    {
        $this->get('/admin/services')->assertRedirect(config('app.frontend_url').'/admin/services');
        $this->get('/login')->assertRedirect(config('app.frontend_url').'/login');
    }
}
