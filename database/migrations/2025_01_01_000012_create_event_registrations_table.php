<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->string('full_name');
            $table->string('fathers_name');
            $table->string('mothers_name');
            $table->enum('marital_status', ['single', 'married'])->default('single');
            $table->string('spouse_name')->default('');
            $table->enum('gender', ['male', 'female', 'other']);
            $table->string('psc_batch');
            $table->string('whatsapp_number');
            $table->string('contact_number');
            $table->string('email');
            $table->text('full_address');
            $table->string('user_image')->default('');
            $table->enum('payment_type', ['cash', 'digital'])->default('cash');
            $table->string('payment_number')->default('');
            $table->string('payment_provider')->default('');
            $table->string('transaction_id')->default('');
            $table->enum('payment_status', ['pending', 'completed', 'failed'])->default('pending');
            $table->boolean('checked_in')->default(false);
            $table->timestamp('checked_in_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_registrations');
    }
};
