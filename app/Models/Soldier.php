<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Soldier extends Model
{
    use HasFactory;
    public function quarter(){
        return $this->belongsToMany(Soldier::class);
    }

    public function companies(){
        return $this->blongsToMany(Companie::class);
    }

    public function army_corps(){
        return $this->blongsToMany(Army_Corp::class);
    }
}
