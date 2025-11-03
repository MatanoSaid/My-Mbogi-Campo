<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        // Remove the existing foreign key constraint
        Schema::table('attendees', function (Blueprint $table) {
            $table->dropForeign(['event_id']);
        });
    
        // Make the column nullable
        Schema::table('attendees', function (Blueprint $table) {
            $table->foreignId('event_id')->nullable()->change();
        });
    
        // Add the foreign key constraint back
        Schema::table('attendees', function (Blueprint $table) {
            $table->foreign('event_id')->references('id')->on('events')->onDelete('cascade');
        });
    }
    
    public function down()
    {
        Schema::table('attendees', function (Blueprint $table) {
            $table->dropForeign(['event_id']);
        });
    
        Schema::table('attendees', function (Blueprint $table) {
            $table->foreignId('event_id')->change();
        });
    
        Schema::table('attendees', function (Blueprint $table) {
            $table->foreign('event_id')->references('id')->on('events')->onDelete('cascade');
        });
    }
};
