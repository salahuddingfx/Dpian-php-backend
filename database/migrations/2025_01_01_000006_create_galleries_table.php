<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('galleries', function (Blueprint $table) {
            $table->id();
            $table->json('title');
            $table->string('url');
            $table->enum('category', ['reunion', 'sports', 'campus', 'seminar', 'other'])->default('other');
            $table->enum('type', ['image', 'video'])->default('image');
            $table->json('album')->nullable();
            $table->timestamp('upload_date')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('galleries');
    }
};
