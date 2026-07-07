<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LessonActivity extends Model
{
    protected $fillable = ['lesson_plan_id', 'time_slot', 'phase', 'description', 'resource', 'is_assessed'];

    public function lessonPlan() {
        return $this->belongsTo(LessonPlan::class, 'lesson_plan_id', 'plan_id');
    }
}
