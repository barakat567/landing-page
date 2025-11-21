<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('media', function (Blueprint $table) {
            if (!Schema::hasColumn('media', 'size')) {
                $table->unsignedBigInteger('size')->nullable();
            }
            if (!Schema::hasColumn('media', 'manipulations')) {
                $table->json('manipulations')->nullable();
            }
            if (!Schema::hasColumn('media', 'custom_properties')) {
                $table->json('custom_properties')->nullable();
            }
            if (!Schema::hasColumn('media', 'generated_conversions')) {
                $table->json('generated_conversions')->nullable();
            }
            if (!Schema::hasColumn('media', 'responsive_images')) {
                $table->json('responsive_images')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('media', function (Blueprint $table) {
            $table->dropColumn(['size','manipulations','custom_properties','generated_conversions','responsive_images']);
        });
    }
};
