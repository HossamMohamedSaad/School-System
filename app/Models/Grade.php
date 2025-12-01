<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Classroom; 


class Grade extends Model 
{
    use HasTranslations , HasFactory;
    // السطر اللي هيتم عليه عملية الترجمة
    public $translatable = ['Name'];
    protected $table = 'grades';
    public $timestamps = true;
    protected $fillable = [
        'Name',
        'Notes',
    ];
    public function classroom()
    {
        return $this->hasMany(classroom::class);
    }
    public function sections()
    {
        return $this->hasMany('App\Models\Section');
    }
}