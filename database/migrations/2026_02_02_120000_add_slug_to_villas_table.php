<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('villas', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('name');
        });

        // Generate slugs for existing records
        $villas = \DB::table('villas')->get();
        foreach ($villas as $villa) {
            $baseSlug = Str::slug($villa->name);
            $slug = $baseSlug;
            $counter = 1;
            
            // Ensure unique slug
            while (\DB::table('villas')->where('slug', $slug)->where('id', '!=', $villa->id)->exists()) {
                $slug = $baseSlug . '-' . $counter;
                $counter++;
            }
            
            \DB::table('villas')->where('id', $villa->id)->update(['slug' => $slug]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('villas', function (Blueprint $table) {
            $table->dropColumn('slug');
        });
    }
};
