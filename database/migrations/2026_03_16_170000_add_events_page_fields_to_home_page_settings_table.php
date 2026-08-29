<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('home_page_settings', function (Blueprint $table) {
            $table->string('events_page_eyebrow')->nullable()->after('gallery_page_spotlight_artwork_id');
            $table->string('events_page_title')->nullable()->after('events_page_eyebrow');
            $table->text('events_page_description')->nullable()->after('events_page_title');
            $table->foreignId('events_page_highlight_event_id')->nullable()->after('events_page_description')->constrained('events')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('home_page_settings', function (Blueprint $table) {
            $table->dropConstrainedForeignId('events_page_highlight_event_id');
            $table->dropColumn([
                'events_page_eyebrow',
                'events_page_title',
                'events_page_description',
            ]);
        });
    }
};
