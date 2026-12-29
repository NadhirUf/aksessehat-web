<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('visits', function (Blueprint $table) {
            $table->string('booking_code', 12)->nullable()->unique()->after('status');
            $table->string('qr_token', 64)->nullable()->unique()->after('booking_code');
            $table->unsignedInteger('queue_number')->nullable()->after('qr_token');
            $table->string('queue_status', 32)->default('menunggu_checkin')->after('queue_number');
            $table->string('doctor_name')->nullable()->after('department');
            $table->string('room_name')->nullable()->after('doctor_name');
            $table->string('guarantor', 100)->nullable()->after('room_name');
            $table->string('companion_staff_name')->nullable()->after('guarantor');
            $table->timestamp('checked_in_at')->nullable()->after('companion_staff_name');
            $table->timestamp('called_at')->nullable()->after('checked_in_at');
        });
    }

    public function down(): void
    {
        Schema::table('visits', function (Blueprint $table) {
            $table->dropUnique(['booking_code']);
            $table->dropUnique(['qr_token']);
            $table->dropColumn([
                'booking_code',
                'qr_token',
                'queue_number',
                'queue_status',
                'doctor_name',
                'room_name',
                'guarantor',
                'companion_staff_name',
                'checked_in_at',
                'called_at',
            ]);
        });
    }
};
