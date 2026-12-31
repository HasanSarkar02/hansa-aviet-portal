<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_loads(): void
    {
        $this->get('/')->assertOk()->assertSee('Please fill in your credentials to login');
    }

    public function test_demo_login_and_activity_list(): void
    {
        $this->seed();
        $this->post('/login', ['email' => 'demo@hansa.aero', 'password' => 'demo1234'])
            ->assertRedirect('/dashboard');
        $this->get('/dashboard')->assertOk()->assertSee('Welcome to HANSA Aircraft Services');
        $this->get('/stations/DAC/activity')
            ->assertOk()
            ->assertSee('Showing 1 to 10 of 217 entries')
            ->assertSee('H9679');
        $this->get('/stations')->assertOk()->assertSee('Dhaka');
        $this->get('/stations/DAC/tools')->assertOk()->assertSee('AH-001');
        $this->get('/stations/DAC/chemicals')->assertOk()->assertSee('AEROSHELL FLUID 41');
        $this->get('/stations/DAC/parts')->assertOk()->assertSee('Showing 1 to 10 of 208 entries');
        $this->get('/stations/DAC/parts?q=3041-10528AC')->assertOk()->assertSee('3041-10528AC');
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/stations')->assertRedirect('/');
    }
}
