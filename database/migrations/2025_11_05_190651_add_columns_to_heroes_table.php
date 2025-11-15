<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('heroes', function (Blueprint $table) {
            if (!Schema::hasColumn('heroes', 'badge')) {
                $table->string('badge')->nullable();
            }
            if (!Schema::hasColumn('heroes', 'cta_text')) {
                $table->string('cta_text')->nullable();
            }
            if (!Schema::hasColumn('heroes', 'cta_link')) {
                $table->string('cta_link')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('heroes', function (Blueprint $table) {
            $table->dropColumn(['badge', 'cta_text', 'cta_link']);
        });
    }
};
