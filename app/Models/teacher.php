<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\specialization;
use App\Models\Gender;
use App\Models\section;
use Illuminate\Foundation\Auth\User as Authenticatable;


class teacher extends Authenticatable
{
    use HasTranslations , HasFactory;
    
    protected $table = 'teachers';
    protected $guarded = [];
    public $timestamps = true;
    public $translatable = ['Name'];

    public function specializations()
    {
        return $this->belongsTo(specialization::class , 'Specialization_id', 'id');
    }
    public function genders()
    {
        return $this->belongsTo(Gender::class , 'Gender_id', 'id');
    }

    public function sections()
    {
        return $this->belongsToMany(section::class ,"section_teacher");
    }


}
