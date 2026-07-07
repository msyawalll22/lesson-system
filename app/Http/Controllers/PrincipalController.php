<?php

namespace App\Http\Controllers;

use App\Models\LessonPlan;
use Illuminate\Http\Request;

class PrincipalController extends Controller
{
    /**
     * List all plans for the principal with adjusted filtering
     */
    public function index(Request $request)
    {
        $query = LessonPlan::query();

        // Check if the user is filtering by status
        if ($request->filled('status')) {
            if ($request->status === 'pending') {
                /** 
                 * FIX: When the principal clicks 'Pending', 
                 * we look for records that are either 'pending' or 'submitted'.
                 */
                $query->whereIn('plan_status', ['pending', 'submitted']);
            } else {
                $query->where('plan_status', $request->status);
            }
        }

        // Order by latest and paginate
        $plans = $query->orderBy('created_at', 'desc')
                       ->paginate(10)
                       ->appends($request->query());

        // Ensure this view path matches your actual file (e.g., principal.index or principal.dashboard)
        return view('principal.index', compact('plans'));
    }

    /**
     * Review a specific plan
     */
    public function review($id)
    {
        $plan = LessonPlan::with(['objectives', 'activities'])->findOrFail($id);
        return view('principal.review', compact('plan'));
    }

    /**
     * Handle Approval or Feedback
     */
    public function updateStatus(Request $request, $id)
    {
        $plan = LessonPlan::findOrFail($id);
        
        $plan->update([
            'plan_status' => $request->status, // 'approved' or 'needs_revision'
            'verifier_feedback' => $request->feedback,
            'verifier_name' => auth()->user()->name ?? 'Principal', 
            'date_verified' => now(),
        ]);

        /**
         * FIX: Redirect to 'principal.dashboard' as defined in your routes/web.php
         */
        return redirect()->route('principal.dashboard')->with('success', 'Review submitted successfully!');
    }
}