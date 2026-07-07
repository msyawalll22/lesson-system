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
        Schema::create('lesson_activities', function (Blueprint $table) {
            $table->id('activity_id');
$table->foreignId('plan_id')->constrained('lesson_plans', 'plan_id')->onDelete('cascade');
$table->string('time_slot');
$table->string('phase');
$table->text('description');
$table->string('resource')->nullable();
$table->boolean('is_assessed')->default(false);
$table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lesson_activities');
    }
};
