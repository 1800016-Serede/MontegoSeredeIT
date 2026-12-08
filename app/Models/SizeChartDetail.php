<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SizeChartDetail extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function sizeChart()
    {
        return $this->belongsTo(SizeChart::class);
    }
}
