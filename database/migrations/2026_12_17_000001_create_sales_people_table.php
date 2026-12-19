<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales_people', function (Blueprint $t) {
            $t->id();
            $t->string('name', 100);
            $t->string('title', 100)->nullable();
            $t->text('bio')->nullable();
            $t->string('phone', 25);
            $t->string('instagram', 60)->nullable();
            $t->string('tiktok', 60)->nullable();
            $t->string('photo')->nullable();
            $t->unsignedInteger('sort')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales_people');
    }
};
