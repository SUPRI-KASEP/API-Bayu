<?php

use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

route::apiResource('users', UserController::class);
