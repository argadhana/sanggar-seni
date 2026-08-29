<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->boolean('is_paid')->default(false)->after('description');
            $table->decimal('price', 12, 2)->nullable()->after('is_paid');
            $table->string('currency', 10)->default('IDR')->after('price');
            $table->text('payment_instructions')->nullable()->after('currency');
            $table->string('payment_destination')->nullable()->after('payment_instructions');
            $table->timestamp('registration_deadline')->nullable()->after('payment_destination');
        });

        Schema::table('event_registrations', function (Blueprint $table) {
            $table->enum('payment_status', ['not_required', 'awaiting_payment', 'pending_review', 'verified', 'rejected'])
                ->default('not_required')
                ->after('status');
        });

        Schema::table('artworks', function (Blueprint $table) {
            $table->string('medium', 120)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('artworks', function (Blueprint $table) {
            $table->enum('medium', ['Painting', 'Sculpture', 'Video Art', 'Photography', 'Installation', 'Other'])
                ->nullable(false)
                ->change();
        });

        Schema::table('event_registrations', function (Blueprint $table) {
            $table->dropColumn('payment_status');
        });

        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn([
                'is_paid',
                'price',
                'currency',
                'payment_instructions',
                'payment_destination',
                'registration_deadline',
            ]);
        });
    }
};
