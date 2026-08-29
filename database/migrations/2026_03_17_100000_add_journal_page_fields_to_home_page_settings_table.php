<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('home_page_settings', function (Blueprint $table) {
            $table->string('journal_page_eyebrow')->nullable()->after('events_page_description');
            $table->string('journal_page_title')->nullable()->after('journal_page_eyebrow');
            $table->text('journal_page_description')->nullable()->after('journal_page_title');
        });
    }

    public function down(): void
    {
        Schema::table('home_page_settings', function (Blueprint $table) {
            $table->dropColumn([
                'journal_page_eyebrow',
                'journal_page_title',
                'journal_page_description',
            ]);
        });
    }
};
