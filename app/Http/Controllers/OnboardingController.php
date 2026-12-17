<?php

namespace App\Http\Controllers;

use App\Models\UserInterest;
use App\Services\Discovery\AutomatedContentDiscovery;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

/**
 * Role-agnostic "what do you want to learn?" interest picker.
 *
 * Any authenticated user without UserInterest rows is redirected here from
 * UniversalLearningController::index(), regardless of role, so this must not
 * be restricted to children — unlike the step-by-step child onboarding
 * wizard in App\Http\Controllers\Child\OnboardingController, which stays
 * role:child-only.
 */
class OnboardingController extends Controller
{
    protected $discoveryService;

    public function __construct(AutomatedContentDiscovery $discoveryService)
    {
        $this->discoveryService = $discoveryService;
    }

    /**
     * Show interest selection page.
     */
    public function showInterests()
    {
        $interestCategories = [
            'programming' => [
                'name' => 'Programming',
                'icon' => '💻',
                'subcategories' => ['Python', 'JavaScript', 'HTML/CSS', 'Scratch', 'Robotics'],
            ],
            'mathematics' => [
                'name' => 'Mathematics',
                'icon' => '🔢',
                'subcategories' => ['Arithmetic', 'Algebra', 'Geometry', 'Calculus', 'Statistics'],
            ],
            'science' => [
                'name' => 'Science',
                'icon' => '🔬',
                'subcategories' => ['Biology', 'Chemistry', 'Physics', 'Astronomy', 'Earth Science'],
            ],
            'robotics' => [
                'name' => 'Robotics',
                'icon' => '🤖',
                'subcategories' => ['LEGO Robotics', 'Arduino', 'Coding', 'Engineering'],
            ],
            'language_arts' => [
                'name' => 'Language Arts',
                'icon' => '📝',
                'subcategories' => ['Reading', 'Writing', 'Grammar', 'Vocabulary'],
            ],
            'social_studies' => [
                'name' => 'Social Studies',
                'icon' => '🌍',
                'subcategories' => ['History', 'Geography', 'Civics', 'Economics'],
            ],
            'art' => [
                'name' => 'Art & Music',
                'icon' => '🎨',
                'subcategories' => ['Drawing', 'Painting', 'Music Theory', 'Instruments'],
            ],
        ];

        return view('onboarding.interests', compact('interestCategories'));
    }

    /**
     * Save interests and kick off content discovery for the user.
     */
    public function saveInterests(Request $request)
    {
        $request->validate([
            'interests' => 'required|array|min:3',
            'interests.*' => 'string',
        ]);

        $user = Auth::user();

        // Clear existing interests
        UserInterest::where('user_id', $user->id)->delete();

        // Save new interests – only fill columns that exist in the table
        $savedInterests = [];
        foreach ($request->interests as $interest) {
            [$category, $subcategory] = explode(':', $interest) + [null, null];

            $savedInterests[] = UserInterest::create([
                'user_id' => $user->id,
                'category' => $category,
                'subcategory' => $subcategory,
            ]);
        }

        // Convert to Collection before passing to discovery service
        $interestsCollection = collect($savedInterests);
        $this->discoveryService->discoverForUser($user, $interestsCollection, 50);

        return redirect()->route('dashboard')->with('success', 'Thanks! We\'re finding the best content for you.');
    }
}
