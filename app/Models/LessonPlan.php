<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LessonPlan extends Model
{
    protected $primaryKey = 'plan_id';

    protected $fillable = [
        'teacher_name_text', 'lesson_date', 'duration', 'subject', 'year_grade', 
        'class_group', 'student_count', 'unit_topic', 'lesson_title', 
        'curriculum_ref', 'strand_domain', 'additional_materials', 'diff_notes', 
        'homework_task', 'next_lesson_link', 'objectives_status', 'reflect_well', 
        'reflect_improve', 'reflect_followup', 'plan_status', 'verifier_name', 
        'date_verified', 'verifier_feedback'
    ];

    /**
     * The accessors to append to the model's array form.
     */
    protected $appends = ['display_status', 'materials', 'strategies', 'assessments', 'differentiation'];

    /**
     * Accessor: Display Status
     * Maps 'submitted' to 'pending' for the Principal's UI.
     */
    public function getDisplayStatusAttribute()
    {
        // If the status is 'submitted', return 'pending', otherwise return the original status
        return $this->plan_status === 'submitted' ? 'pending' : $this->plan_status;
    }

    /**
     * Relationships
     */
    public function objectives() {
        return $this->hasMany(LearningObjective::class, 'plan_id', 'plan_id');
    }

    public function activities() {
        return $this->hasMany(LessonActivity::class, 'plan_id', 'plan_id');
    }

    public function selections()
    {
        return $this->hasMany(ChecklistSelection::class, 'plan_id', 'plan_id');
    }

    /**
     * Accessors for Selections
     */
    public function getMaterialsAttribute() {
        return $this->selections()->where('category', 'Resource')->pluck('item_name');
    }

    public function getStrategiesAttribute() {
        return $this->selections()->where('category', 'Strategy')->pluck('item_name');
    }

    public function getAssessmentsAttribute() {
        return $this->selections()->where('category', 'Assessment')->pluck('item_name');
    }

    public function getDifferentiationAttribute() {
        return $this->selections()->where('category', 'Differentiation')->pluck('item_name');
    }
}