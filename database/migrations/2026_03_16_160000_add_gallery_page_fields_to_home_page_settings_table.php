<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('home_page_settings', function (Blueprint $table) {
            $table->string('gallery_page_eyebrow')->nullable()->after('artists_page_spotlight_artist_id');
            $table->string('gallery_page_title')->nullable()->after('gallery_page_eyebrow');
            $table->text('gallery_page_description')->nullable()->after('gallery_page_title');
            $table->foreignId('gallery_page_spotlight_artwork_id')->nullable()->after('gallery_page_description')->constrained('artworks')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('home_page_settings', function (Blueprint $table) {
            $table->dropConstrainedForeignId('gallery_page_spotlight_artwork_id');
            $table->dropColumn([
                'gallery_page_eyebrow',
                'gallery_page_title',
                'gallery_page_description',
            ]);
        });
    }
};
