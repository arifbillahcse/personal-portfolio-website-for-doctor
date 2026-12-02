<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Single-row table: the doctor this site is about.
        Schema::create('doctor_profiles', function (Blueprint $table) {
            $table->id();
            $table->json('title_prefix');            // "Prof. Dr." / "অধ্যাপক ডাঃ"
            $table->json('name');
            $table->json('specialty');
            $table->json('short_bio')->nullable();   // hero / meta description length
            $table->json('bio')->nullable();         // About page, rich text
            $table->string('registration_number', 50)->nullable(); // BMDC reg. no.
            $table->unsignedSmallInteger('practice_since_year')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctor_profiles');
    }
};
