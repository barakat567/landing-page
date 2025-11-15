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
        Schema::table('heroes', function (Blueprint $table) {
            if (Schema::hasColumn('heroes', 'subtitle')) {
                $table->dropColumn('subtitle');
            }
            if (Schema::hasColumn('heroes', 'button_text')) {
                $table->dropColumn('button_text');
            }
            if (!Schema::hasColumn('heroes', 'titleHtml')) {
                $table->string('titleHtml')->nullable();
            }
            if (!Schema::hasColumn('heroes', 'description')) {
                $table->text('description')->nullable();
            }
            if (!Schema::hasColumn('heroes', 'badge')) {
                $table->string('badge')->nullable();
            }
            if (!Schema::hasColumn('heroes', 'metrics')) {
                $table->json('metrics')->nullable();
            }
            if (!Schema::hasColumn('heroes', 'scrollLabel')) {
                $table->string('scrollLabel')->nullable();
            }
            if (!Schema::hasColumn('heroes', 'background_image')) {
                $table->string('background_image')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('heroes', function (Blueprint $table) {
            $table->dropColumn(['titleHtml', 'description', 'badge', 'metrics', 'scrollLabel', 'background_image']);
            $table->string('subtitle')->nullable();
            $table->string('button_text')->nullable();
        });
    }
};
