<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendees', function (Blueprint $table) {
            $table->id();

            // Relations
            $table->foreignId('event_id')->constrained()->onDelete('cascade');
            $table->foreignId('member_id')->nullable()->constrained()->onDelete('set null');

            // Basic info
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('avatar')->nullable();
            $table->string('organization')->nullable();
            $table->string('job_title')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->integer('age')->nullable();

            // Ticket info
            $table->string('ticket_type')->nullable();
            $table->decimal('ticket_price', 10, 2)->nullable();
            $table->date('registration_date')->nullable();
            $table->string('status')->nullable();

            // Additional details
            $table->text('notes')->nullable();
            $table->json('interests')->nullable();
            $table->string('dietary_restrictions')->nullable();
            $table->boolean('requires_accommodation')->default(false);
            $table->boolean('newsletter_subscription')->default(false);
            $table->boolean('is_active')->default(true);

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendees');
    }
};
