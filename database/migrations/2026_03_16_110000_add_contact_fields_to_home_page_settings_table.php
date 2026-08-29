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
            $table->string('contact_eyebrow', 80)->nullable()->after('site_tagline');
            $table->string('contact_title')->nullable()->after('contact_eyebrow');
            $table->text('contact_description')->nullable()->after('contact_title');
            $table->string('contact_email', 120)->nullable()->after('contact_description');
            $table->string('contact_phone', 60)->nullable()->after('contact_email');
            $table->string('contact_whatsapp', 60)->nullable()->after('contact_phone');
            $table->string('contact_address')->nullable()->after('contact_whatsapp');
            $table->string('contact_hours', 120)->nullable()->after('contact_address');
            $table->string('contact_map_url')->nullable()->after('contact_hours');
            $table->string('contact_primary_cta_label', 40)->nullable()->after('contact_map_url');
            $table->string('contact_primary_cta_url')->nullable()->after('contact_primary_cta_label');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('home_page_settings', function (Blueprint $table) {
            $table->dropColumn([
                'contact_eyebrow',
                'contact_title',
                'contact_description',
                'contact_email',
                'contact_phone',
                'contact_whatsapp',
                'contact_address',
                'contact_hours',
                'contact_map_url',
                'contact_primary_cta_label',
                'contact_primary_cta_url',
            ]);
        });
    }
};
