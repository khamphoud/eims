<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [ 
        'id',
        'flname',
        'rank_id',
        'ethnicity',
        'date_B',
        'date_R',
        'date_P',
        'date_S',
        'date_up_rank',
        'num_up_rank',
        'dep_id',
        'unit_id',
        'pop_id',
        'foreign_language',
        'rank_theory',
        'rank_culture',
        'subject_name',
        'edu_rank',
        'school_name',
        'date_backup',
        'date_perfect',
        'date_Y',
        'date_W',
        'status',
        'B_village',
        'B_district',
        'B_province',
        'C_village',
        'C_district',
        'C_province',
        'image',
        'CV',
        'emp_status',
        'gender'
    ];
    public function dep(){
        return  $this->belongsTo(Department::class);
    }

    public function unit(){
        return $this->belongsTo(Unit::class);
    }
    public function pop(){
        return $this->belongsTo(PositionPhuk::class);
    }
    public function rank(){
        return $this->belongsTo(Rank::class);
    }

    public function pols(){
        return $this->belongsToMany(PositionLat::class);
    }

    
}
