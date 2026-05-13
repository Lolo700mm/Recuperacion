<?php

namespace App\Http\Controllers;

use App\Models\Service;

class ConsultasController extends Controller
{
    public function consultas(){
        $service = Service::find(1);
        return $service->soldier;
    }



}