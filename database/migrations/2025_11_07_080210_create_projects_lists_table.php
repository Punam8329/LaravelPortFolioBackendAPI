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
        Schema::create('projects_lists', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('projects_section_id')->index();
            $table->string('project_name');
            $table->string('project_image')->nullable(); // file path or URL
            $table->string('project_url')->nullable();
            $table->string('project_country')->nullable();
            $table->text('project_description')->nullable();
            $table->timestamps();

            $table->foreign('projects_section_id')
                  ->references('id')
                  ->on('projects_sections')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects_lists');
    }
};
