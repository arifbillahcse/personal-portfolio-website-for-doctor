<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointment_requests', function (Blueprint $table) {
            $table->timestamp('reminder_sms_sent_at')->nullable()->after('confirmation_sms_sent_at');
            // Short random code for the "can't come? cancel" link in the reminder SMS.
            $table->string('manage_token', 16)->nullable()->unique()->after('reminder_sms_sent_at');
            $table->timestamp('cancelled_by_patient_at')->nullable()->after('manage_token');
        });
    }

    public function down(): void
    {
        Schema::table('appointment_requests', function (Blueprint $table) {
            $table->dropUnique(['manage_token']);
            $table->dropColumn(['reminder_sms_sent_at', 'manage_token', 'cancelled_by_patient_at']);
        });
    }
};
