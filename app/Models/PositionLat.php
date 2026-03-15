<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PositionLat extends Model
{
    use HasFactory;

    public function emps(){
        return $this->belongsToMany(Employee::class);
    }
}
