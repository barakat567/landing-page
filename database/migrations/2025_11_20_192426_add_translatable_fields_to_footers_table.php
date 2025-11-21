<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Convert existing text to json for translatable fields
        DB::statement("UPDATE footers SET description = JSON_OBJECT('en', description) WHERE description IS NOT NULL AND description != ''");
        DB::statement("UPDATE footers SET copyright = JSON_OBJECT('en', copyright) WHERE copyright IS NOT NULL AND copyright != ''");

        Schema::table('footers', function (Blueprint $table) {
            $table->json('description')->nullable()->change();
            $table->json('copyright')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('footers', function (Blueprint $table) {
            $table->text('description')->nullable()->change();
            $table->text('copyright')->nullable()->change();
        });
    }
};
