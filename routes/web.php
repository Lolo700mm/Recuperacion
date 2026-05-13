<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\SoldiersController;
use App\Http\Controllers\ServicesController;
use App\Http\Controllers\CompaniesController;
use App\Http\Controllers\QuartersController;
use App\Http\Controllers\Army_CorpsController;


use App\Http\Controllers\ConsultasController;

Route::get('/teacher/pruebas', [SoldiersController::class, 'soldier']);
Route::get('/course/pruebas', [ServicesController::class, 'service']);
