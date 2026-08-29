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
        Schema::table('home_page_settings', function (Blueprint $table) {
            $table->string('artists_page_eyebrow', 80)->nullable()->after('contact_primary_cta_url');
            $table->string('artists_page_title')->nullable()->after('artists_page_eyebrow');
            $table->text('artists_page_description')->nullable()->after('artists_page_title');
            $table->foreignId('artists_page_spotlight_artist_id')->nullable()->constrained('artists')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('home_page_settings', function (Blueprint $table) {
            $table->dropConstrainedForeignId('artists_page_spotlight_artist_id');
            $table->dropColumn([
                'artists_page_eyebrow',
                'artists_page_title',
                'artists_page_description',
            ]);
        });
    }
};
