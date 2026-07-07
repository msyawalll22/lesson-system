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
    Schema::create('learning_objectives', function (Blueprint $table) {
        $table->id('objective_id');
        $table->foreignId('plan_id')->constrained('lesson_plans', 'plan_id')->onDelete('cascade');
        $table->text('objective_text');
        $table->string('bloom_level');
        $table->timestamps(); // <-- Add this line!
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('learning_objectives');
    }
};
