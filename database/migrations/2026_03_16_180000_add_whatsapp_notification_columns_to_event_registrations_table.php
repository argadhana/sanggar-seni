<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('event_registrations', function (Blueprint $table) {
            $table->timestamp('payment_uploaded_admin_notified_at')->nullable()->after('payment_status');
            $table->timestamp('payment_verified_user_notified_at')->nullable()->after('payment_uploaded_admin_notified_at');
            $table->timestamp('attendance_confirmed_user_notified_at')->nullable()->after('payment_verified_user_notified_at');
        });
    }

    public function down(): void
    {
        Schema::table('event_registrations', function (Blueprint $table) {
            $table->dropColumn([
                'payment_uploaded_admin_notified_at',
                'payment_verified_user_notified_at',
                'attendance_confirmed_user_notified_at',
            ]);
        });
    }
};
