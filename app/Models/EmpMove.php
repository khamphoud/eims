<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmpMove extends Model
{
    use HasFactory;


    protected $fillable = [
        'emp_id',
        'from_dep',
        'to_dep',
        'rank_id',
        'doc_move',
    ];
    public function emp(){
        return  $this->belongsTo(Employee::class);
    }

    public function rank(){
        return  $this->belongsTo(Rank::class);
    }
    public function olddep(){
        return  $this->belongsTo(Department::class,'from_dep','id');
    }
    public function newdep(){
        return  $this->belongsTo(Department::class,'to_dep','id');
    }
}
