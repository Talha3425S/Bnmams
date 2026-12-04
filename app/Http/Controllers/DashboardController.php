<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $role = UserRole::tryFrom((string) $request->user()->getRoleNames()->first());

        abort_if($role === null, 403, 'No role is assigned to this account. Contact an administrator.');

        return view('dashboards.role', [
            'role' => $role,
            'sections' => $this->sectionsFor($role),
        ]);
    }

    /**
     * Quick-action cards per role. `route` is null until that feature exists.
     *
     * @return list<array{title: string, text: string, route: ?string, phase: string}>
     */
    private function sectionsFor(UserRole $role): array
    {
        return match ($role) {
            UserRole::Admin => [
                ['title' => 'User management', 'text' => 'Create accounts, assign roles, deactivate users.', 'route' => 'admin.users.index', 'phase' => ''],
                ['title' => 'Audit log', 'text' => 'See who changed what, and when.', 'route' => null, 'phase' => 'Phase 3'],
                ['title' => 'Media archive', 'text' => 'Browse and manage all assets.', 'route' => null, 'phase' => 'Phase 4'],
            ],
            UserRole::Editor => [
                ['title' => 'Review queue', 'text' => 'Stories waiting for your decision.', 'route' => null, 'phase' => 'Phase 2'],
                ['title' => 'Breaking news', 'text' => 'Fast-track urgent stories.', 'route' => null, 'phase' => 'Phase 2'],
                ['title' => 'Audit log', 'text' => 'Trace every edit and decision.', 'route' => null, 'phase' => 'Phase 3'],
            ],
            UserRole::Reporter => [
                ['title' => 'My stories', 'text' => 'Drafts, submitted stories and feedback.', 'route' => null, 'phase' => 'Phase 2'],
                ['title' => 'New story', 'text' => 'Start writing a new story.', 'route' => null, 'phase' => 'Phase 2'],
                ['title' => 'Upload media', 'text' => 'Add footage, audio and images.', 'route' => null, 'phase' => 'Phase 4'],
            ],
            UserRole::SubEditor => [
                ['title' => 'Submitted stories', 'text' => 'Stories ready for first review.', 'route' => null, 'phase' => 'Phase 2'],
                ['title' => 'Media archive', 'text' => 'Find supporting footage.', 'route' => null, 'phase' => 'Phase 4'],
            ],
            UserRole::Producer => [
                ['title' => 'Approved stories', 'text' => 'Stories ready to schedule or publish.', 'route' => null, 'phase' => 'Phase 2'],
                ['title' => 'Media archive', 'text' => 'Browse and download assets.', 'route' => null, 'phase' => 'Phase 4'],
            ],
        };
    }
}
