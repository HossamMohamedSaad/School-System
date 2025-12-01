<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class specialization extends Model
{
     use HasTranslations , HasFactory;
    // السطر اللي هيتم عليه عملية الترجمة
    public $translatable = ['Name'];
    protected $table = 'specializations';
    public $timestamps = true;
    protected $fillable = ['Name',];
}
