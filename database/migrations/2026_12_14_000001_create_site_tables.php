<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cars', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->string('category', 20)->index();
            $t->string('tagline')->nullable();
            $t->text('description')->nullable();
            $t->text('specs')->nullable(); // satu baris per "Label: Nilai"
            $t->boolean('is_featured')->default(false);
            $t->boolean('is_active')->default(true);
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
        });
        Schema::create('car_variants', function (Blueprint $t) {
            $t->id();
            $t->foreignId('car_id')->constrained()->cascadeOnDelete();
            $t->string('name');
            $t->unsignedBigInteger('price');
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
        });
        Schema::create('car_images', function (Blueprint $t) {
            $t->id();
            $t->foreignId('car_id')->constrained()->cascadeOnDelete();
            $t->string('path');
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
        });
        Schema::create('promos', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('slug')->unique();
            $t->string('summary', 300);
            $t->text('body')->nullable();
            $t->string('banner')->nullable();
            $t->date('starts_at')->nullable();
            $t->date('ends_at')->nullable();
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
        Schema::create('deliveries', function (Blueprint $t) {
            $t->id();
            $t->string('photo');
            $t->string('caption');
            $t->date('delivered_at')->nullable();
            $t->timestamps();
        });
        Schema::create('leads', function (Blueprint $t) {
            $t->id();
            $t->string('name', 100);
            $t->string('phone', 20);
            $t->string('car_name')->nullable();
            $t->string('down_payment', 50)->nullable();
            $t->unsignedTinyInteger('tenor')->nullable();
            $t->date('test_drive_date')->nullable();
            $t->string('test_drive_time', 5)->nullable();
            $t->string('note', 500)->nullable();
            $t->string('status', 20)->default('baru');
            $t->timestamps();
        });
        Schema::create('settings', function (Blueprint $t) {
            $t->string('key')->primary();
            $t->text('value')->nullable();
        });
    }

    public function down(): void
    {
        foreach (['settings', 'leads', 'deliveries', 'promos', 'car_images', 'car_variants', 'cars'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
