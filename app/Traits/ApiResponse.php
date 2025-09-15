<?php

namespace App\Traits;

use App\Core\Response;

trait ApiResponse
{
    public function successResponse($data = [], $message = null, $code = 200)
    {
        return Response::json([
            'status' => 1,
            'data' => $data,
            'message' => $message,
        ], $code);
    }

    public function successResponseWithToken($data = [], $token = null, $message = null, $code = 200)
    {
        return Response::json([
            'status' => 1,
            'data' => $data,
            'token' => $token,
            'message' => $message,
        ], $code);
    }

    public function errorResponse($message = null, $errors = [], $code = 404)
    {
        return Response::json([
            'status' => 0,
            'errors' => $errors,
            'message' => $message,
        ], $code);
    }
}
