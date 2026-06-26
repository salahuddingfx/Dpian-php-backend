<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('committees', function (Blueprint $table) {
            $table->id();
            $table->json('name');
            $table->json('role');
            $table->integer('priority')->default(10);
            $table->enum('type', ['president', 'secretary', 'advisor', 'executive', 'former']);
            $table->string('image')->default('');
            $table->string('banner_photo')->default('');
            $table->json('social_links')->nullable();
            $table->boolean('is_active')->default(true);
            $table->string('slug')->unique()->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('committees');
    }
};
