<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeedbackController extends Controller
{
    /**
     * Display a listing of the feedback.
     */
    public function index()
    {
        $feedbacks = Feedback::with('user')
            ->latest()
            ->paginate(10);
            
        return view('feedbacks.index', compact('feedbacks')); // Changed to 'feedbacks.index'
    }

    /**
     * Display the specified feedback.
     */
    public function show(Feedback $feedback)
    {
        return view('feedbacks.show', compact('feedback')); // Changed to 'feedbacks.show'
    }

    /**
     * Update the status of the feedback.
     */
    public function updateStatus(Request $request, Feedback $feedback)
    {
        $request->validate([
            'status' => 'required|in:active,inactive'
        ]);

        $feedback->update([
            'status' => $request->status
        ]);

        return redirect()->back()->with('success', 'Feedback status updated successfully.');
    }

    /**
     * Remove the specified feedback.
     */
    public function destroy(Feedback $feedback)
    {
        $feedback->delete();

        return redirect()->route('feedbacks.index')->with('success', 'Feedback deleted successfully.'); // Changed to 'feedbacks.index'
    }

    /**
     * Show feedback analytics and reports
     */
    public function analytics()
    {
        $totalFeedbacks = Feedback::count();
        $activeFeedbacks = Feedback::active()->count();
        $averageRating = Feedback::avg('rating');
        
        $ratingDistribution = Feedback::selectRaw('rating, COUNT(*) as count')
            ->groupBy('rating')
            ->orderBy('rating', 'desc')
            ->get();

        $recentFeedbacks = Feedback::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('feedbacks.analytics', compact( // Changed to 'feedbacks.analytics'
            'totalFeedbacks',
            'activeFeedbacks',
            'averageRating',
            'ratingDistribution',
            'recentFeedbacks'
        ));
    }
}