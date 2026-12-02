<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('qualifications', function (Blueprint $table) {
            $table->id();
            $table->string('type', 20)->default('degree'); // degree | fellowship | membership | award
            $table->json('abbreviation');           // "FRCP (Edin)"
            $table->json('title');                  // "Fellow of the Royal College of Physicians of Edinburgh"
            $table->json('awarding_body')->nullable();
            $table->json('location')->nullable();   // "Edinburgh, UK"
            $table->unsignedSmallInteger('year')->nullable();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->boolean('is_published')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('qualifications');
    }
};
