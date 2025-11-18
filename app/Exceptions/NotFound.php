<?php

namespace App\Exceptions;

use App\Traits\ApiResponder;
use Exception;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class NotFound extends Exception
{
    use ApiResponder;

    public function __invoke(NotFoundHttpException $e, Request $request)
    {
        return $this->error(null, 'Item not found', 404);
    }
}
