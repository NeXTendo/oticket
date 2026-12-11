<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('organizers', function (Blueprint $table): void {
            $table->decimal('commission_rate', 5, 2)->nullable()->default(null)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::table('organizers')->whereNull('commission_rate')->exists()) {
            throw new RuntimeException('Cannot require a commission rate while organizers have no configured rate.');
        }

        Schema::table('organizers', function (Blueprint $table): void {
            $table->decimal('commission_rate', 5, 2)->default(5.00)->nullable(false)->change();
        });
    }
};
