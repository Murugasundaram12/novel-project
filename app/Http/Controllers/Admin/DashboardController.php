<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\GeneralSetting;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the CMS Admin Dashboard with role-scoped counters and widgets.
     */
    public function index(): View
    {
        $canManageAllPosts = checkUserPermission('manage_all_posts');
        $canManageComments = checkUserPermission('manage_comments');
        $canManageUsers = checkUserPermission('manage_users');

        $postQuery = Post::query();
        if (!$canManageAllPosts) {
            $postQuery->where('user_id', Auth::id());
        }

        $publishedPostsCount = (clone $postQuery)
            ->where('status', 1)
            ->where('visibility', 1)
            ->where('is_scheduled', 0)
            ->count();

        $pendingPostsCount = (clone $postQuery)
            ->where('status', 1)
            ->where('visibility', 0)
            ->where('is_scheduled', 0)
            ->count();

        $draftPostsCount = (clone $postQuery)
            ->drafts()
            ->count();

        $scheduledPostsCount = (clone $postQuery)
            ->where('status', 1)
            ->where('is_scheduled', 1)
            ->count();

        $settings = GeneralSetting::getSettings();
        $commentApprovalEnabled = (bool) ($settings->comment_approval_system ?? 1);

        $latestComments = collect();
        if ($canManageComments) {
            $commentQuery = $commentApprovalEnabled
                ? Comment::pending()
                : Comment::approved();

            $latestComments = $commentQuery
                ->with(['post:id,title,title_slug', 'user:id,name,username'])
                ->orderByDesc('id')
                ->take(5)
                ->get();
        }

        $latestUsers = collect();
        if ($canManageUsers) {
            $latestUsers = User::query()
                ->select(['id', 'name', 'username', 'role', 'status', 'avatar', 'slug', 'created_at'])
                ->orderByDesc('id')
                ->take(5)
                ->get();
        }

        return view('pages.dashboard.ecommerce', [
            'title' => 'Admin Dashboard',
            'publishedPostsCount' => $publishedPostsCount,
            'pendingPostsCount' => $pendingPostsCount,
            'draftPostsCount' => $draftPostsCount,
            'scheduledPostsCount' => $scheduledPostsCount,
            'canManageComments' => $canManageComments,
            'canManageUsers' => $canManageUsers,
            'commentApprovalEnabled' => $commentApprovalEnabled,
            'latestComments' => $latestComments,
            'latestUsers' => $latestUsers,
        ]);
    }
}
