<?php

namespace App\Http\Controllers;

use App\Models\Assessment;
use Illuminate\View\View;

class TeamResultsController extends Controller
{
    public function index(): View
    {
        $teamIds = auth()->user()->teamMemberships()->pluck('team_id');
        $assessments = Assessment::query()
            ->where('status', 'published')
            ->whereIn('team_id', $teamIds)
            ->with(['project', 'team', 'scores.criterion'])
            ->latest('published_at')
            ->get();

        return view('results.index', compact('assessments'));
    }
}
