<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attribute extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $with = ['attribute_translations'];

    public function attribute_translations()
    {
        return $this->hasMany(AttributeTranslation::class);
    }

    public function attribute_values()
    {
        return $this->hasMany(AttributeValue::class);
    }

    public function getTranslation($lang = 'en')
    {
        return $this->attribute_translations->firstWhere('lang', $lang);
    }
}
