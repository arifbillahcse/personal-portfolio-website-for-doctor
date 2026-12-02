<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chambers', function (Blueprint $table) {
            $table->id();
            $table->json('name');                    // "Medinova Medical Services Ltd. — Malibagh Branch"
            $table->json('room')->nullable();        // "Room 610 (Lift 5)"
            $table->json('address');
            $table->json('notes')->nullable();       // "Friday closed", directions
            $table->json('phones');                  // ["+8801790118855", ...]
            $table->json('schedule');                // [{"day":6,"opens":"16:00","closes":"21:00"}, ...]
            $table->string('map_url', 500)->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->boolean('is_published')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chambers');
    }
};
