<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LessonPlan;
use App\Models\LessonActivity;
use App\Models\LearningObjective;
use App\Models\ChecklistSelection;

class LessonPlanController extends Controller
{
    // 1. Show the form to the teacher
    public function create()
    {
        return view('teacher.teacher_form');
    }

    // 2. Save the submitted form
    public function store(Request $request)
    {
        // Start a Database Transaction to ensure all parts save or none save
        \DB::transaction(function () use ($request) {
            
            // Save Section 1, 2, 8, 9 (Main Record)
            $plan = LessonPlan::create([
                'teacher_name_text'   => $request->teacher_name,
                'lesson_date'         => $request->lesson_date,
                'duration'            => $request->duration,
                'subject'             => $request->subject,
                'year_grade'          => $request->year_grade,
                'class_group'         => $request->class_group,
                'student_count'       => $request->student_count,
                'unit_topic'          => $request->unit_topic,
                'lesson_title'        => $request->lesson_title,
                'curriculum_ref'      => $request->curriculum_ref,
                'strand_domain'       => $request->strand_domain,
                'additional_materials'=> $request->additional_materials,
                'diff_notes'          => $request->diff_notes,
                'homework_task'       => $request->homework_task,
                'next_lesson_link'    => $request->next_lesson_link,
                'objectives_status'   => $request->objectives_met,
                'reflect_well'        => $request->reflect_well,
                'reflect_improve'     => $request->reflect_improve,
                'reflect_followup'    => $request->reflect_followup,
                'plan_status'         => 'submitted',
            ]);

            // Save Section 3: Learning Objectives
            if ($request->has('objectives')) {
                foreach ($request->objectives as $obj) {
                    if (!empty($obj['text'])) {
                        $plan->objectives()->create([
                            'objective_text' => $obj['text'],
                            'bloom_level'    => $obj['level'],
                        ]);
                    }
                }
            }

            // Save Section 6: Lesson Activities
            if ($request->has('activities')) {
                foreach ($request->activities as $act) {
                    if (!empty($act['description'])) {
                        $plan->activities()->create([
                            'time_slot'   => $act['time'],
                            'phase'       => $act['phase'],
                            'description' => $act['description'],
                            'resource'    => $act['resource'],
                            'is_assessed' => isset($act['assessed']) ? 1 : 0,
                        ]);
                    }
                }
            }

            // Save Section 4, 5, 7: Checklists (Materials, Strategies, Assessment)
            $categories = [
                'materials' => 'Resource', 
                'strategies' => 'Strategy', 
                'assessments' => 'Assessment', 
                'differentiation' => 'Differentiation'
            ];

            foreach ($categories as $inputName => $categoryLabel) {
                if ($request->has($inputName)) {
                    foreach ($request->input($inputName) as $itemName) {
                        $plan->selections()->create([
                            'category'  => $categoryLabel,
                            'item_name' => $itemName,
                        ]);
                    }
                }
            }
        });

      return redirect()->route('plan.create')->with('success', 'Lesson plan submitted successfully!');
    }
}