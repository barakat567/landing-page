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
        Schema::table('studios', function (Blueprint $table) {
            if (Schema::hasColumn('studios', 'description')) {
                $table->dropColumn('description');
            }
            if (Schema::hasColumn('studios', 'image')) {
                $table->dropColumn('image');
            }
            if (!Schema::hasColumn('studios', 'body')) {
                $table->text('body')->nullable();
            }
            if (!Schema::hasColumn('studios', 'imageWide')) {
                $table->string('imageWide')->nullable();
            }
            if (!Schema::hasColumn('studios', 'imageTall')) {
                $table->string('imageTall')->nullable();
            }
            if (!Schema::hasColumn('studios', 'cta_link')) {
                $table->string('cta_link')->nullable();
            }
            if (!Schema::hasColumn('studios', 'cta_text')) {
                $table->string('cta_text')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('studios', function (Blueprint $table) {
            $table->dropColumn(['body', 'imageWide', 'imageTall', 'cta_link', 'cta_text']);
            $table->text('description')->nullable();
            $table->string('image')->nullable();
        });
    }
};
