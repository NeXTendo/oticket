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
        // 1. Add scanner_limit to events
        Schema::table('events', function (Blueprint $table) {
            $table->unsignedInteger('scanner_limit')->default(8)->after('status');
        });

        // 2. Add checked_in_at & checked_in_by to tickets
        Schema::table('tickets', function (Blueprint $table) {
            $table->dateTime('checked_in_at')->nullable()->after('status');
            $table->string('checked_in_by')->nullable()->after('checked_in_at');
        });

        // 3. Create event_staff table
        Schema::create('event_staff', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->foreignId('organizer_id')->constrained()->cascadeOnDelete();
            $table->string('staff_code', 32)->unique();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('access_pin');
            $table->string('role', 30)->default('scanner'); // scanner, supervisor, event_manager
            $table->string('zone', 50)->default('All');
            $table->string('status', 20)->default('active'); // active, revoked
            $table->unsignedSmallInteger('max_active_devices')->default(1);
            $table->dateTime('valid_from');
            $table->dateTime('valid_until');
            $table->unsignedInteger('scans_count')->default(0);
            $table->dateTime('last_active_at')->nullable();
            $table->timestamps();

            $table->index(['event_id', 'status']);
        });

        // 4. Create staff_devices table
        Schema::create('staff_devices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_staff_id')->constrained('event_staff')->cascadeOnDelete();
            $table->string('device_uuid', 64)->index();
            $table->string('device_name', 100);
            $table->string('ip_address', 45)->nullable();
            $table->string('status', 20)->default('active'); // active, revoked
            $table->dateTime('last_active_at');
            $table->timestamps();

            $table->index(['event_staff_id', 'status']);
        });

        // 5. Enhance check_ins table for complete audit ledger
        Schema::table('check_ins', function (Blueprint $table) {
            $table->foreignId('event_id')->nullable()->constrained()->cascadeOnDelete()->after('ticket_id');
            $table->foreignId('organizer_id')->nullable()->constrained()->cascadeOnDelete()->after('event_id');
            $table->foreignId('event_staff_id')->nullable()->constrained('event_staff')->nullOnDelete()->after('scanned_by');
            $table->foreignId('staff_device_id')->nullable()->constrained('staff_devices')->nullOnDelete()->after('event_staff_id');
            $table->string('ticket_code_scanned', 64)->nullable()->after('staff_device_id');
            $table->string('result', 20)->default('success')->after('ticket_code_scanned'); // success, rejected, reversed
            $table->string('result_reason')->nullable()->after('result');
            $table->string('scanned_by_name', 100)->nullable()->after('gate');
            $table->string('ip_address', 45)->nullable()->after('scanned_by_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('check_ins', function (Blueprint $table) {
            $table->dropForeign(['event_id']);
            $table->dropForeign(['organizer_id']);
            $table->dropForeign(['event_staff_id']);
            $table->dropForeign(['staff_device_id']);
            $table->dropColumn([
                'event_id',
                'organizer_id',
                'event_staff_id',
                'staff_device_id',
                'ticket_code_scanned',
                'result',
                'result_reason',
                'scanned_by_name',
                'ip_address',
            ]);
        });

        Schema::dropIfExists('staff_devices');
        Schema::dropIfExists('event_staff');

        Schema::table('tickets', function (Blueprint $table) {
            $table->dropColumn(['checked_in_at', 'checked_in_by']);
        });

        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn('scanner_limit');
        });
    }
};
