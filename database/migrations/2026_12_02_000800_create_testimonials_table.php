<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Patient reviews. A review can only be published once consent is recorded.
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('display_name', 100);     // as the patient agreed to be named, e.g. "Rahim U."
            $table->text('body');                    // in the patient's own words, one language
            $table->string('locale', 5)->default('bn');
            $table->unsignedTinyInteger('rating')->nullable();
            $table->string('source', 20)->default('in_person'); // google | facebook | in_person | other
            $table->string('source_url', 500)->nullable();
            $table->date('received_at')->nullable();
            $table->boolean('consent_given')->default(false);
            $table->text('consent_note')->nullable(); // how/when consent was obtained
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->boolean('is_published')->default(false)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('testimonials');
    }
};
