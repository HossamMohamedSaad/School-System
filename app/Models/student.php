<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;
use App\Models\Gender;
use App\Models\Classroom;
use App\Models\Grade;
use App\Models\my_parent;
use App\Models\nationality;
use App\Models\religion;
use App\Models\section;
use App\Models\image;
use App\Models\StudentAccount;
use App\Models\Attendance;
use Illuminate\Foundation\Auth\User as Authenticatable;





class student extends Authenticatable
{
    use HasTranslations , HasFactory,SoftDeletes;
    
    protected $table = 'students';
    protected $guarded = [];
    public $timestamps = true;
    public $translatable = ['name'];


    public function classroom()
    {
        return $this->belongsTo(Classroom::class , 'Classroom_id', 'id');
    }
    public function nationality()
    {
        return $this->belongsTo(nationality::class , 'nationalitie_id', 'id');
    }


    public function gender()
    {
        return $this->belongsTo(Gender::class , 'gender_id', 'id');
    }
    public function myparent()
    {
        return $this->belongsTo(my_parent::class , 'parent_id', 'id');
    }


    public function grade()
    {
        return $this->belongsTo(Grade::class , 'Grade_id', 'id');
    }
    public function section()
    {
        return $this->belongsTo(section::class , 'section_id', 'id');
    }

    public function images()
    {
        return $this->morphMany(image::class , "imagable");
    }

    public function student_account()
    {
        return $this->hasMany(StudentAccount::class, 'student_id');
    }
    public function attendance()
    {
        return $this->hasMany(Attendance::class, 'student_id');
    }

    

}
