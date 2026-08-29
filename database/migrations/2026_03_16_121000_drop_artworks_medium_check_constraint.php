<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement('ALTER TABLE artworks DROP CONSTRAINT IF EXISTS artworks_medium_check');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Constraint intentionally not recreated because medium is now free-form.
    }
};
