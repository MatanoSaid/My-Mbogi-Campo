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
            $table->string('avatar')->nullable();
            $table->text('bio')->nullable();
            $table->string('names');  // Critical for organizer relationship
            $table->string('id_number')->nullable();
            $table->enum('gender', ['male', 'female', 'other', 'prefer_not_to_say']); // Added more inclusive option
            $table->integer('age')->nullable(); // Made nullable as age changes over time
            $table->string('email')->unique();
            $table->string('phone')->nullable(); // Made nullable with proper formatting
            $table->string('location')->nullable(); // Made nullable
            $table->string('emergency_contact')->nullable();
            $table->date('joined_date')->useCurrent(); // Default to current date
            $table->enum('membership_type', ['regular', 'premium', 'vip'])->default('regular');
            $table->string('membership_id')->unique();
            $table->boolean('is_active')->default(true);
            $table->json('skills')->nullable();
            $table->string('preferred_language')->default('en'); // Added default
            $table->string('occupation')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Indexes for better performance
            $table->index('names'); // Important for organizer search
            $table->index('is_active');
            $table->index('membership_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};