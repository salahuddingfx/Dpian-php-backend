<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->json('title');
            $table->json('description');
            $table->dateTime('date');
            $table->json('location');
            $table->string('banner')->default('');
            $table->enum('category', ['reunion', 'seminar', 'sports', 'cultural', 'social', 'other'])->default('reunion');
            $table->string('register_link')->default('');
            $table->integer('capacity')->default(0);
            $table->integer('rsvp_count')->default(0);
            $table->string('qr_code')->default('');
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
