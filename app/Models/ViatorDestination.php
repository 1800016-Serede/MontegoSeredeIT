<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class ViatorDestination extends Model
{
    protected $table = 'viator_destinations';
    protected $primaryKey = 'destinationId';
    public $incrementing = false;

    protected $fillable = [
        'destinationId',
        'name',
        'type',
        'parentDestinationId',
        'timeZone',
        'currencyCode',
        'latitude',
        'longitude',
    ];

    /**
     * Get popular destinations (cities only, random selection)
     * 
     * @param int $limit Number of destinations to return
     * @return \Illuminate\Support\Collection
     */
    public static function getRandomPopular($limit = 4)
    {
        // Cache for 5 minutes to avoid hitting DB on every request
        // Using a short cache so it feels "random" on refresh
        $cacheKey = 'menu_random_destinations_' . time() % 300; // Changes every 5 minutes
        
        return Cache::remember($cacheKey, 60, function () use ($limit) {
            return self::where('type', 'CITY')
                ->whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->inRandomOrder()
                ->limit($limit)
                ->get();
        });
    }

    /**
     * Get truly random destinations (no cache, different every page load)
     * 
     * @param int $limit Number of destinations to return
     * @return \Illuminate\Support\Collection
     */
    public static function getTrulyRandom($limit = 4)
    {
        return self::where('type', 'CITY')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->inRandomOrder()
            ->limit($limit)
            ->get();
    }

    /**
     * Get Unsplash image URL for this destination
     * Uses the destination name to fetch a relevant travel image
     * 
     * @param int $width
     * @param int $height
     * @return string
     */
    public function getImageUrl($width = 200, $height = 100)
    {
        // Encode destination name for URL
        $query = urlencode($this->name . ' city landmark');
        return "https://source.unsplash.com/{$width}x{$height}/?{$query}";
    }

    /**
     * Alternative: Get a static Unsplash image (more reliable, cached by Unsplash)
     * 
     * @param int $width
     * @param int $height
     * @return string
     */
    public function getStaticImageUrl($width = 200, $height = 100)
    {
        // Use destination coordinates as a seed for consistent images
        $seed = abs(crc32($this->name));
        return "https://picsum.photos/seed/{$seed}/{$width}/{$height}";
    }

    /**
     * Get the parent destination
     */
    public function parent()
    {
        return $this->belongsTo(self::class, 'parentDestinationId', 'destinationId');
    }

    /**
     * Get child destinations
     */
    public function children()
    {
        return $this->hasMany(self::class, 'parentDestinationId', 'destinationId');
    }
}
