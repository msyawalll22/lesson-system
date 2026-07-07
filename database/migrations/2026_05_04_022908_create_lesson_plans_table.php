<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void {
    Schema::create('lesson_plans', function (Blueprint $table) {
        $table->id('plan_id');
        $table->string('teacher_name_text');
        $table->date('lesson_date');
        $table->string('duration');
        $table->string('subject');
        $table->string('year_grade');
        $table->string('class_group');
        $table->integer('student_count');
        $table->string('unit_topic');
        $table->string('lesson_title');
        $table->string('curriculum_ref')->nullable();
        $table->string('strand_domain')->nullable();
        $table->text('additional_materials')->nullable();
        $table->text('diff_notes')->nullable();
        $table->text('homework_task')->nullable();
        $table->text('next_lesson_link')->nullable();
        $table->string('objectives_status')->nullable();
        $table->text('reflect_well')->nullable();
        $table->text('reflect_improve')->nullable();
        $table->text('reflect_followup')->nullable();
        $table->string('plan_status')->default('pending'); // Principle uses this
        $table->string('verifier_name')->nullable();
        $table->date('date_verified')->nullable();
        $table->text('verifier_feedback')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lesson_plans');
    }
};
