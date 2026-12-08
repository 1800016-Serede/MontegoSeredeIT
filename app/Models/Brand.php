<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    use HasFactory;

    protected $table = 'brands';
    protected $guarded = [];
    protected $with = ['brand_translations'];

    public function brand_translations()
    {
        return $this->hasMany(BrandTranslation::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'brand_id');
    }

    public function getTranslation($lang = 'en')
    {
        return $this->brand_translations->firstWhere('lang', $lang);
    }
}
