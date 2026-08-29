<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('artwork_artist', function (Blueprint $table) {
            $table->foreignId('artwork_id')->constrained('artworks')->cascadeOnDelete();
            $table->foreignId('artist_id')->constrained('artists')->cascadeOnDelete();
            $table->timestamps();

            $table->primary(['artwork_id', 'artist_id']);
        });

        DB::table('artworks')
            ->whereNotNull('artist_id')
            ->orderBy('id')
            ->select(['id', 'artist_id'])
            ->chunkById(100, function ($artworks) {
                $now = now();

                $rows = $artworks
                    ->map(fn ($artwork) => [
                        'artwork_id' => $artwork->id,
                        'artist_id' => $artwork->artist_id,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ])
                    ->all();

                DB::table('artwork_artist')->upsert(
                    $rows,
                    ['artwork_id', 'artist_id'],
                    ['updated_at']
                );
            });
    }

    public function down(): void
    {
        Schema::dropIfExists('artwork_artist');
    }
};
