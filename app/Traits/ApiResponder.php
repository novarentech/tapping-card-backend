<?php

namespace App\Traits;

trait ApiResponder
{
    protected function success($data, $message = 'Success', $status = 200)
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $status);
    }

    protected function deleted($data = null, $message = 'Deleted', $status = 200)
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $status);
    }

    protected function created($data, $message = 'Success')
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], 201);
    }

    protected function error($errors = [], $message, $status = 400)
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'data' => $errors,
        ], $status);
    }
}
