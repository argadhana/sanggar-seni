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
        Schema::table('artworks', function (Blueprint $table) {
            $table->string('art_form', 50)->default('visual')->after('slug');
            $table->string('excerpt', 255)->nullable()->after('description');
            $table->longText('text_content')->nullable()->after('excerpt');
            $table->string('audio_url')->nullable()->after('video_url');
            $table->string('external_embed_url')->nullable()->after('audio_url');
            $table->string('performance_duration', 60)->nullable()->after('dimensions');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('artworks', function (Blueprint $table) {
            $table->dropColumn([
                'art_form',
                'excerpt',
                'text_content',
                'audio_url',
                'external_embed_url',
                'performance_duration',
            ]);
        });
    }
};
