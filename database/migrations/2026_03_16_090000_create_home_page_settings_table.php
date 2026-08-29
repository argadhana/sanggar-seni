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
        Schema::create('home_page_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->string('hero_eyebrow', 80)->nullable();
            $table->string('hero_title');
            $table->text('hero_description')->nullable();
            $table->string('hero_primary_cta_label', 40)->nullable();
            $table->string('hero_primary_cta_url')->nullable();
            $table->string('hero_secondary_cta_label', 40)->nullable();
            $table->string('hero_secondary_cta_url')->nullable();
            $table->foreignId('spotlight_artwork_id')->nullable()->constrained('artworks')->nullOnDelete();
            $table->foreignId('motion_artwork_id')->nullable()->constrained('artworks')->nullOnDelete();
            $table->foreignId('highlight_artist_id')->nullable()->constrained('artists')->nullOnDelete();
            $table->foreignId('highlight_event_id')->nullable()->constrained('events')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('home_page_settings');
    }
};
