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
        Schema::table('trusteds', function (Blueprint $table) {
            if (Schema::hasColumn('trusteds', 'banner_image')) {
                $table->dropColumn('banner_image');
            }
            if (!Schema::hasColumn('trusteds', 'description')) {
                $table->text('description')->nullable();
            }
            if (!Schema::hasColumn('trusteds', 'logos')) {
                $table->json('logos')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trusteds', function (Blueprint $table) {
            $table->dropColumn('description');
            $table->string('banner_image')->nullable();
        });
    }
};
