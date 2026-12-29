<?php

use App\Http\Controllers\Api\WebService\WebserviceController;
use App\Http\Controllers\Auth\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;



Route::post('/webservice', [WebserviceController::class, 'send']);
