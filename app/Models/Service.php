<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use app\models\Soldier;

class Service extends Model
{
    use HasFactory;

    public function soldier(){
        return $this->belongsTomany(Soldier::class);

    }
}
