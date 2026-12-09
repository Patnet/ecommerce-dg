<?php

use App\Core\Request;
use App\Core\Response;
use App\Core\Router;
use Tests\TestCase;

class RouterTest extends TestCase
{
    public function test_dispatch_matches_pattern_with_param(): void
    {
        $router = new Router();
        $router->get('/produit/{slug}', fn ($req, $params) => Response::html($params['slug']));
        $response = $router->dispatch(Request::fromArray('GET', '/produit/traditional-tray'));
        $this->assertSame('traditional-tray', $response->body());
    }

    public function test_dispatch_returns_404_for_unknown_path(): void
    {
        $router = new Router();
        $response = $router->dispatch(Request::fromArray('GET', '/nope'));
        $this->assertSame(404, $response->status());
    }
}
