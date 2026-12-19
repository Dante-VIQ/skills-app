<?php

namespace App\Http\Controllers;

use App\Models\ImpactContribution;
use App\Models\SocialImpactProject;

class ImpactController extends Controller
{
    public function show()
    {
        $totalImpact = SocialImpactProject::sum('amount_raised');
        $completedProjects = SocialImpactProject::whereNotNull('completion_date')->count();
        $activeProjects = SocialImpactProject::where('is_active', true)
            ->orderByDesc('amount_raised')
            ->take(3)
            ->get();

        return view('impact.portal', compact('totalImpact', 'completedProjects', 'activeProjects'));
    }

    public function projects()
    {
        $projects = SocialImpactProject::with('contributions')
            ->where('is_active', true)
            ->paginate(12);

        return view('impact.projects', compact('projects'));
    }

    public function projectUpdates(SocialImpactProject $project)
    {
        return view('impact.project-updates', compact('project'));
    }

    public function familyImpact()
    {
        $this->middleware(['auth', 'verified', 'role:parent']);

        $parent = auth()->user();

        // Get impact contributions from all children
        $familyContributions = ImpactContribution::whereIn('user_id', $parent->children->pluck('id'))
            ->with(['user', 'project'])
            ->latest()
            ->paginate(20);

        $totalFamilyImpact = $familyContributions->sum('contribution_value');   // ✅ change this

        return view('parent.impact.index', compact('familyContributions', 'totalFamilyImpact'));
    }
}
