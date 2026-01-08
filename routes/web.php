<?php

use Dedoc\Scramble\Scramble;
use Illuminate\Support\Facades\Route;
use Illuminate\Session\Middleware\StartSession;

Route::redirect('/', 'docs');
Scramble::registerUiRoute('docs');
Scramble::registerJsonSpecificationRoute('api/docs.json')
    ->withoutMiddleware([
        StartSession::class,
    ]);
