<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmpStudy extends Model
{
    use HasFactory;

    public function emp(){
        return  $this->belongsTo(Employee::class);
    }
}
