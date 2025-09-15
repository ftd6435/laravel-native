<?php

use App\Controllers\AuthController;
use App\Controllers\CategoryController;
use App\Controllers\PostController;
use App\Core\AuthMiddleware;

return function ($router) {
    // Auth routes (public)
    $router->post('/signup', [AuthController::class, 'signup']);
    $router->post('/login', [AuthController::class, 'login']);

    // Protected auth routes
    $router->post('/logout', [AuthController::class, 'logout'], [AuthMiddleware::protect()]);

    // Category routes
    $router->get('/categories', [CategoryController::class, 'index']);
    $router->get('/categories/{id}', [CategoryController::class, 'show']);
    $router->post('/categories', [CategoryController::class, 'store'], [AuthMiddleware::protect()]);
    $router->put('/categories/{id}', [CategoryController::class, 'update'], [AuthMiddleware::protect()]);
    $router->delete('/categories/{id}', [CategoryController::class, 'destroy'], [AuthMiddleware::protect()]);

    /*
     * Posts routes
     */
    $router->get('/posts', [PostController::class, 'index']);
    $router->get('/posts/{id}', [PostController::class, 'show']);
    $router->post('/posts', [PostController::class, 'store'], [AuthMiddleware::protect()]);
    $router->put('/posts/{id}', [PostController::class, 'update'], [AuthMiddleware::protect()]);
    $router->delete('/posts/{id}', [PostController::class, 'destroy'], [AuthMiddleware::protect()]);
};
