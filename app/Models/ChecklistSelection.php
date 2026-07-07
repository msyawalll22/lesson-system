<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChecklistSelection extends Model
{
    protected $fillable = ['lesson_plan_id', 'category', 'item_name'];

    public function lessonPlan() {
        return $this->belongsTo(LessonPlan::class, 'lesson_plan_id', 'plan_id');
    }
}