<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class my_parent extends Model
{
    use HasTranslations , HasFactory;
    protected $table = 'my_parents';
    protected $guarded = [];
    public $translatable = ['name'];
}
