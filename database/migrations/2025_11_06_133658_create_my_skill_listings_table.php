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
        Schema::create('my_skill_listings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('my_skill_section_id')->index();
            $table->string('skill_name'); // e.g. "React", "Laravel", "MySQL"
            $table->timestamps();

            $table->foreign('my_skill_section_id')
                  ->references('id')
                  ->on('my_skill_sections')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('my_skill_listings');
    }
};
