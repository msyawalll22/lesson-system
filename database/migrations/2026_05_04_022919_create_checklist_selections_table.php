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
        Schema::create('checklist_selections', function (Blueprint $table) {
            $table->id('selection_id');
$table->foreignId('plan_id')->constrained('lesson_plans', 'plan_id')->onDelete('cascade');
$table->string('category'); // e.g., "Strategy"
$table->string('item_name'); // e.g., "Gamification"
$table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('checklist_selections');
    }
};
