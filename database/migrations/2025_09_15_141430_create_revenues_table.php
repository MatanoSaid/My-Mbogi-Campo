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
        Schema::create('revenues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->onDelete('cascade');
            $table->enum('source_type', ['ticket', 'sponsorship', 'merchandise', 'advertisement', 'other']);
            $table->decimal('amount', 10, 2);
            $table->date('revenue_date');
            $table->enum('payment_method', ['cash', 'card', 'mobile_money', 'bank_transfer', 'cheque']);
            $table->enum('status', ['pending', 'confirmed', 'failed', 'refunded'])->default('confirmed');
            $table->foreignId('member_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('attendee_id')->nullable()->constrained()->onDelete('set null');
            $table->string('reference_number')->nullable();
            $table->string('transaction_id')->nullable();
            $table->text('description')->nullable();
            $table->string('receipt')->nullable();
            $table->boolean('is_recurring')->default(false);
            $table->boolean('is_taxable')->default(true);
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index('event_id');
            $table->index('member_id');
            $table->index('attendee_id');
            $table->index('revenue_date');
            $table->index('source_type');
            $table->index('payment_method');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('revenues');
    }
};
