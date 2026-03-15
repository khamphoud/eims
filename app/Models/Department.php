<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected  $fillable = [
        'id',
        'dep_name',
        'tel_dep'
    ];

    public function employees()
    {
        return $this->hasMany(Employee::class,'dep_id','id');
    }

    // public function emps(){
    //     return  $this->belongsTo(Employee::class,'id','dep_id');
    // }
    public function rank(){
        return  $this->belongsTo(Rank::class);
    }
    public function unit(){
        return  $this->belongsTo(Unit::class);
    }
}
