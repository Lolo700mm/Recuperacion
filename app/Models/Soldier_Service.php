<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Soldier_Service extends Model
{
    use HasFactory;

    
     public function soldier(){
        return $this->belongsToMany(Soldier::class);
    }

}
