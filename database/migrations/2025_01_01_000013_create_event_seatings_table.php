<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_seatings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->integer('table_number');
            $table->integer('seat_number');
            $table->foreignId('occupied_by')->nullable()->constrained('members')->nullOnDelete();
            $table->string('occupied_by_name')->default('');
            $table->string('batch')->default('');
            $table->timestamps();

            $table->unique(['event_id', 'table_number', 'seat_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_seatings');
    }
};
