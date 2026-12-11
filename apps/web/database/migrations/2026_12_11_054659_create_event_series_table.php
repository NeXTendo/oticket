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
        Schema::create('event_series', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('organizer_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('subtitle')->nullable();
            $table->text('description')->nullable();
            $table->string('category')->default('music');
            $table->string('cover_image_path')->nullable();
            $table->string('status')->default('published');
            $table->timestamps();
        });

        Schema::table('events', function (Blueprint $table): void {
            $table->foreignId('series_id')
                ->nullable()
                ->after('organizer_id')
                ->constrained('event_series')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('events', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('series_id');
        });

        Schema::dropIfExists('event_series');
    }
};
