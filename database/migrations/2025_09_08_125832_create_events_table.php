<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->longText('description')->nullable(); // Changed to longText for RichEditor
            $table->dateTime('start_date'); // Changed from start_time
            $table->dateTime('end_date')->nullable(); // Changed from end_time, made nullable
            $table->string('location')->nullable();

            // Foreign key to members table for organizer
            $table->foreignId('organizer_id')->constrained('members')->cascadeOnDelete();
            
            $table->string('status')->default('draft'); // New status field

            // Removed 'event_type' and 'is_public' if you no longer need them as per your new resource code
            // If you still need them, add them back here.

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};