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
        Schema::create('my_skill_sections', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->string('heading');
            $table->text('description')->nullable();
            $table->string('experience_headline')->nullable(); // e.g. "5+ Years of Experience"
            $table->string('button_text')->nullable(); // e.g. "Download Resume"
            $table->string('upload_resume')->nullable(); // file path to resume
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('my_skill_sections');
    }
};
