<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Grade;
use App\Models\Classroom;
use App\Models\teacher;


class section extends Model
{
    use HasTranslations, HasFactory;
    // السطر اللي هيتم عليه عملية الترجمة
    public $translatable = ['name_section'];

    protected $table = 'sections';
    protected $fillable = [
        'name_section',
        'status',
        'grade_id',
        'class_id',
    ];
    public $timestamps = true;

    public function classroom()
    {
        return $this->belongsTo(Classroom::class , 'class_id', 'id');
    }


    public function teachers()
    {
        return $this->belongsToMany(teacher::class ,"section_teacher");
    }

}
