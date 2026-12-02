<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointment_requests', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 20)->unique();      // shown to the patient, e.g. SR-261202-7K3Q
            $table->foreignId('chamber_id')->nullable()->constrained()->nullOnDelete();
            $table->string('patient_name', 120);
            $table->string('phone', 20)->index();           // normalised 01XXXXXXXXX
            $table->unsignedTinyInteger('age')->nullable();
            $table->string('gender', 10)->nullable();       // male | female | other
            $table->date('preferred_date')->index();
            $table->string('visit_type', 20)->default('new'); // new | follow_up
            $table->text('problem')->nullable();
            $table->string('locale', 5)->default('en');
            $table->string('status', 20)->default('pending')->index(); // pending | confirmed | completed | cancelled | no_show
            $table->unsignedSmallInteger('serial_number')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('staff_notes')->nullable();
            $table->string('ip_address', 45)->nullable();   // abuse prevention only
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointment_requests');
    }
};
