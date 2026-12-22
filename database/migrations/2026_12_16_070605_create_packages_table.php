<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('packages', function (Blueprint $table) {$table->id();
            $table->string('title');$table->string('slug')->unique();
            $table->string('category')->default('Reguler');$table->date('departure_date');
            $table->integer('duration_days');$table->decimal('price', 15, 2);
            $table->integer('quota');$table->integer('available_quota');
            $table->string('hotel_makkah');$table->string('hotel_madinah');
            $table->string('airline');$table->text('description')->nullable();
            $table->boolean('is_active')->default(true);$table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};