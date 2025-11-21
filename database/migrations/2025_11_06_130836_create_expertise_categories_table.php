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
        // Schema::create('expertise_categories', function (Blueprint $table) {
        //     $table->id();
        //     $table->timestamps();
        // });

        // Expertise Categories (multiple per section)
        Schema::create('expertise_categories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('expertise_section_id')->index();
            $table->string('category_name');
            $table->text('category_description')->nullable();
            $table->string('category_logo')->nullable(); // file path or URL
            $table->timestamps();

            // Foreign key linking to section
            $table->foreign('expertise_section_id')
                  ->references('id')
                  ->on('expertise_sections')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expertise_categories');
    }
};
