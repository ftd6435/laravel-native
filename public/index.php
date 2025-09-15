<?php

header('Content-Type: application/json');
// CORS (adjust origin in production)
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// Composer autoloader
require __DIR__.'/../vendor/autoload.php';

require_once __DIR__.'/../app/Core/Config.php';
require_once __DIR__.'/../app/Core/Database.php';
require_once __DIR__.'/../app/Core/Request.php';
require_once __DIR__.'/../app/Core/Response.php';
require_once __DIR__.'/../app/Core/Router.php';
require_once __DIR__.'/../app/Core/Auth.php';
require_once __DIR__.'/../app/Core/AuthMiddleware.php';
require_once __DIR__.'/../app/Core/BaseModel.php';

// Models
require_once __DIR__.'/../app/Models/User.php';
require_once __DIR__.'/../app/Models/Category.php';
require_once __DIR__.'/../app/Models/Post.php';

// Controllers
require_once __DIR__.'/../app/Controllers/AuthController.php';
require_once __DIR__.'/../app/Controllers/CategoryController.php';
require_once __DIR__.'/../app/Controllers/PostController.php';

use App\Core\Request;
use App\Core\Response;
use App\Core\Router;

$router = new Router();

// Routes
$routes = require_once __DIR__.'/../routes/api.php';
$routes($router); // defined in routes/api.php

$request = Request::capture();
$response = new Response();

try {
    $router->dispatch($request, $response);
} catch (Throwable $e) {
    if (App\Core\Config::app('debug')) {
        $response->json(['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()], 500);
    } else {
        $response->json(['error' => 'Server error'], 500);
    }
}
