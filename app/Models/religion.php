<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class religion extends Model
{
     use HasTranslations , HasFactory;
    protected $table = 'religions';
    protected $fillable = ["name"];
    public $translatable = ['name'];
}
