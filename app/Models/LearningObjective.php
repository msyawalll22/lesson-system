<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LearningObjective extends Model
{
    protected $fillable = ['lesson_plan_id', 'objective_text', 'bloom_level'];

    public function lessonPlan() {
        return $this->belongsTo(LessonPlan::class, 'lesson_plan_id', 'plan_id');
    }
}