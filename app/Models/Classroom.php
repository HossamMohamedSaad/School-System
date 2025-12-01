<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Grade;

class Classroom extends Model
{
    use HasTranslations, HasFactory;
    // السطر اللي هيتم عليه عملية الترجمة
    public $translatable = ['Name_Class'];

    protected $table = 'classrooms';
    protected $fillable = [
        'Name_Class',
        'Grade_id',
    ];
    public $timestamps = true;

    public function Grades()
    {
        return $this->belongsTo('App\Models\Grade');
    }
    public function grade()
    {
        return $this->belongsTo(Grade::class, 'grade_id', 'id');
    }

}