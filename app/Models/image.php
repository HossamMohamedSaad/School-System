<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class image extends Model
{
    
    protected $table = 'images';
    protected $guarded = [];

    public function imagable()
    {
        return $this->morphTo();
    }
}
