<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->json('name');
            $table->string('batch');
            $table->string('psc_batch')->default('');
            $table->string('hsc_batch')->default('');
            $table->string('higher_education')->default('');
            $table->string('blood_group')->default('');
            $table->string('profession')->default('');
            $table->string('current_organization')->default('');
            $table->string('phone')->default('');
            $table->string('email');
            $table->enum('gender', ['Male', 'Female', 'Other'])->default('Male');
            $table->string('totp_secret')->default('');
            $table->json('bio')->nullable();
            $table->string('profile_photo')->default('');
            $table->string('banner_photo')->default('');
            $table->json('social_links')->nullable();
            $table->boolean('is_public')->default(true);
            $table->boolean('is_approved')->default(false);
            $table->string('slug')->unique()->nullable();
            $table->timestamps();

            $table->index('batch');
            $table->index('psc_batch');
            $table->index('slug');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
