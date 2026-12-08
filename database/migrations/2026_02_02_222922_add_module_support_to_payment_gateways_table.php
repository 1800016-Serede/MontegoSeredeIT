<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('payment_gateways', function (Blueprint $table) {
            // Add module support fields
            if (!Schema::hasColumn('payment_gateways', 'display_name')) {
                $table->string('display_name')->nullable()->after('name');
            }
            if (!Schema::hasColumn('payment_gateways', 'description')) {
                $table->text('description')->nullable()->after('display_name');
            }
            if (!Schema::hasColumn('payment_gateways', 'icon')) {
                $table->string('icon')->nullable()->after('description');
            }
            if (!Schema::hasColumn('payment_gateways', 'module_path')) {
                $table->string('module_path')->nullable()->after('icon');
            }
            if (!Schema::hasColumn('payment_gateways', 'module_class')) {
                $table->string('module_class')->nullable()->after('module_path');
            }
            if (!Schema::hasColumn('payment_gateways', 'is_module')) {
                $table->boolean('is_module')->default(false)->after('module_class');
            }
            if (!Schema::hasColumn('payment_gateways', 'supports_cards')) {
                $table->boolean('supports_cards')->default(false)->after('is_module');
            }
            if (!Schema::hasColumn('payment_gateways', 'supports_mobile')) {
                $table->boolean('supports_mobile')->default(false)->after('supports_cards');
            }
            if (!Schema::hasColumn('payment_gateways', 'supports_bank')) {
                $table->boolean('supports_bank')->default(false)->after('supports_mobile');
            }
            if (!Schema::hasColumn('payment_gateways', 'countries')) {
                $table->json('countries')->nullable()->after('supports_bank');
            }
            if (!Schema::hasColumn('payment_gateways', 'currencies')) {
                $table->json('currencies')->nullable()->after('countries');
            }
            if (!Schema::hasColumn('payment_gateways', 'sort_order')) {
                $table->integer('sort_order')->default(0)->after('currencies');
            }
            if (!Schema::hasColumn('payment_gateways', 'version')) {
                $table->string('version')->nullable()->after('sort_order');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payment_gateways', function (Blueprint $table) {
            $columns = ['display_name', 'description', 'icon', 'module_path', 'module_class', 
                       'is_module', 'supports_cards', 'supports_mobile', 'supports_bank', 
                       'countries', 'currencies', 'sort_order', 'version'];
            foreach ($columns as $col) {
                if (Schema::hasColumn('payment_gateways', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
