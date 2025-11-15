<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTrustedsTable extends Migration
{
    public function up()
    {
        Schema::create('trusteds', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();       // العنوان الرئيسي فوق الصورة
            $table->string('banner_image')->nullable(); // صورة الخلفية الكبيرة
            $table->timestamps();
        });

        Schema::create('trusted_logos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trusted_id')->constrained('trusteds')->cascadeOnDelete();
            $table->string('logo')->nullable(); // شعار الشركة
            $table->string('name')->nullable(); // اسم الشركة
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('trusted_logos');
        Schema::dropIfExists('trusteds');
    }
}
