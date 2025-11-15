<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            if (!Schema::hasColumn('contacts', 'email')) {
                $table->string('email')->nullable();
            }
            if (!Schema::hasColumn('contacts', 'phone')) {
                $table->string('phone')->nullable();
            }
            if (!Schema::hasColumn('contacts', 'address')) {
                $table->string('address')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            $table->dropColumn(['email', 'phone', 'address']);
        });
    }
};
