<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Upload extends Model
{
    protected $guarded = [];

    public function getFileUrlAttribute()
    {
        return asset('storage/' . $this->file_name);
    }
}
