<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmpOfferuprank extends Model
{
    use HasFactory;

    public function emp(){
        return  $this->belongsTo(Employee::class);
    }

    public function rank(){
        return  $this->belongsTo(Rank::class);
    }
}
