<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class ProdukControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_product_index_renders_the_empty_state(): void
    {
        $response = $this->get(route('produk.index'));

        $response
            ->assertOk()
            ->assertSee('Bubble Chart Produk')
            ->assertSee('Belum ada data produk.');
    }

    public function test_production_product_routes_require_site_credentials(): void
    {
        $this->app->detectEnvironment(fn (): string => 'production');
        Config::set('site.access.username', 'site-admin');
        Config::set('site.access.password', 'a-long-password');

        $this->get(route('produk.index'))
            ->assertUnauthorized()
            ->assertHeader('WWW-Authenticate', 'Basic realm="Bubble Chart"');
    }

    public function test_production_product_routes_fail_closed_without_credentials(): void
    {
        $this->app->detectEnvironment(fn (): string => 'production');

        $this->get(route('produk.index'))->assertServiceUnavailable();
    }

    public function test_valid_site_credentials_can_open_the_product_list(): void
    {
        $this->app->detectEnvironment(fn (): string => 'production');
        Config::set('site.access.username', 'site-admin');
        Config::set('site.access.password', 'a-long-password');

        $this->withBasicAuth('site-admin', 'a-long-password')
            ->get(route('produk.index'))
            ->assertOk()
            ->assertSee('Bubble Chart Produk');
    }
}
