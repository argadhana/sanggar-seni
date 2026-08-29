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
        DB::table('event_registrations')
            ->where('payment_status', 'not_required')
            ->update(['payment_status' => 'verified']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('event_registrations')
            ->where('payment_status', 'verified')
            ->update(['payment_status' => 'not_required']);
    }
};
