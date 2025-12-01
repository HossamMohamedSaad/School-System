<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Gender extends Model
{
     use HasTranslations , HasFactory;
    // السطر اللي هيتم عليه عملية الترجمة
    public $translatable = ['Name'];
    protected $table = 'genders';
    public $timestamps = true;
    protected $fillable = ['Name',];
    
}
