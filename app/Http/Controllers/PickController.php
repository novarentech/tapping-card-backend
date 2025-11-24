<?php

namespace App\Http\Controllers;

use App\Models\Pick;
use App\Http\Requests\StorePickRequest;
use App\Http\Requests\UpdatePickRequest;
use App\Models\Guardiant;
use App\Traits\ApiResponder;

class PickController extends Controller
{
    use ApiResponder;
    /**
     * Gate tap in
     */
    public function tapIn(StorePickRequest $request)
    {
        $code = $request->validated()['uuid'];
        Guardiant::whereCode($code)->first()->student->picks()->create();
        return $this->success(null);
    }
}
