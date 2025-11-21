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
        // Schema::create('expertise_sections', function (Blueprint $table) {
        //     $table->id();
        //     $table->timestamps();
        // });

        // Main Expertise Section
        Schema::create('expertise_sections', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('heading');
            $table->text('description')->nullable();
            $table->timestamps();

            // Optional: Add foreign key if users table exists
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expertise_sections');
    }
};
