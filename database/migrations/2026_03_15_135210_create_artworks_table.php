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
        Schema::create('artworks', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();

            $table->string('video_url')->nullable();
            $table->string('thumbnail_path')->nullable();

            $table->enum('medium', ['Painting', 'Sculpture', 'Video Art', 'Photography', 'Installation', 'Other']);
            $table->text('description')->nullable();
            $table->integer('year_created')->nullable();
            $table->string('dimensions')->nullable();

            $table->string('alt_text')->nullable();

            $table->enum('status', ['draft', 'published'])->default('draft');

            $table->foreignId('artist_id')->nullable()->constrained('artists')->nullOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('media_categories')->nullOnDelete();
            $table->foreignId('event_id')->nullable()->constrained('events')->nullOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('artworks');
    }
};
