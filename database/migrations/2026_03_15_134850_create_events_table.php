<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('featured_image_path')->nullable();
            $table->enum('event_type', ['Pameran Tunggal', 'Pameran Bersama', 'Workshop', 'Diskusi']);
            $table->enum('location_type', ['Fisik', 'Virtual']);
            $table->date('start_date');
            $table->date('end_date');
            $table->string('venue');
            $table->text('address')->nullable();
            $table->string('map_url')->nullable();
            $table->text('description');
            $table->enum('status', ['draft', 'published'])->default('draft');
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
