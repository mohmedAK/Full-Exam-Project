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
        Schema::create('exam_template_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_template_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->enum('question_type', ['mcq', 'true_false', 'essay', 'fill_blank']);
            $table->integer('question_count');
            $table->decimal('marks_per_question', 8, 2)->default(1);
            $table->json('difficulty_distribution')->nullable();
            $table->json('chapter_ids')->nullable();
            $table->integer('order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exam_template_sections');
    }
};
