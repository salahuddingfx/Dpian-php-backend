<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notices', function (Blueprint $table) {
            $table->id();
            $table->json('title');
            $table->json('content');
            $table->string('file_url')->default('');
            $table->enum('priority', ['high', 'medium', 'low'])->default('medium');
            $table->boolean('is_sticky')->default(false);
            $table->boolean('is_published')->default(true);
            $table->timestamp('publish_date')->nullable();
            $table->string('target_batch')->default('');
            $table->string('target_chapter')->default('');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notices');
    }
};
