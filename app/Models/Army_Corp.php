<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Army_Corp extends Model
{
    use HasFactory;

     public function soldier(){
        return $this->belongsToMany(Soldier::class);
    }
}
