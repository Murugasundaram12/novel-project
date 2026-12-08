@extends('layouts.app')

@section('content')
<div class="space-y-6">
  <!-- Dashboard Header -->
  <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
    <div>
      <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Admin Dashboard</h1>
      <p class="text-sm text-gray-500 dark:text-gray-400">
        Overview of your stories, drafts, scheduled posts, and recent activity.
      </p>
    </div>
    @if (checkUserPermission('add_post'))
      <a href="{{ route('admin.posts.format') }}"
         class="inline-flex items-center gap-2 rounded-lg bg-brand-500 px-4 py-2 text-sm font-semibold text-white shadow-theme-xs hover:bg-brand-600">
        <span>+ Add New Post</span>
      </a>
    @endif
  </div>

  <!-- 4 Post Statistic Cards -->
  <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 md:gap-6">
    <!-- Published Posts -->
    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
      <div class="flex items-center justify-between">
        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-950/50 dark:text-emerald-400">
          <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        @if (checkUserPermission('add_post') || checkUserPermission('manage_all_posts'))
          <a href="{{ route('admin.posts.index', ['status' => 1]) }}" class="text-xs font-semibold text-brand-600 hover:underline dark:text-brand-400">View Posts →</a>
        @endif
      </div>
      <div class="mt-5">
        <span class="text-sm text-gray-500 dark:text-gray-400">Published Posts</span>
        <h4 class="mt-1 text-2xl font-bold text-gray-800 dark:text-white/90" data-stat="published-posts">
          {{ number_format((int) ($publishedPostsCount ?? 0)) }}
        </h4>
      </div>
    </div>

    <!-- Pending Posts -->
    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
      <div class="flex items-center justify-between">
        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-rose-50 text-rose-600 dark:bg-rose-950/50 dark:text-rose-400">
          <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        @if (checkUserPermission('add_post') || checkUserPermission('manage_all_posts'))
          <a href="{{ route('admin.posts.index') }}" class="text-xs font-semibold text-brand-600 hover:underline dark:text-brand-400">Review Queue →</a>
        @endif
      </div>
      <div class="mt-5">
        <span class="text-sm text-gray-500 dark:text-gray-400">Pending Posts</span>
        <h4 class="mt-1 text-2xl font-bold text-gray-800 dark:text-white/90" data-stat="pending-posts">
          {{ number_format((int) ($pendingPostsCount ?? 0)) }}
        </h4>
      </div>
    </div>

    <!-- Drafts -->
    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
      <div class="flex items-center justify-between">
        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-purple-50 text-purple-600 dark:bg-purple-950/50 dark:text-purple-400">
          <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
        </div>
        @if (checkUserPermission('add_post') || checkUserPermission('manage_all_posts'))
          <a href="{{ route('admin.posts.index', ['status' => 0]) }}" class="text-xs font-semibold text-brand-600 hover:underline dark:text-brand-400">View Drafts →</a>
        @endif
      </div>
      <div class="mt-5">
        <span class="text-sm text-gray-500 dark:text-gray-400">Drafts</span>
        <h4 class="mt-1 text-2xl font-bold text-gray-800 dark:text-white/90" data-stat="draft-posts">
          {{ number_format((int) ($draftPostsCount ?? 0)) }}
        </h4>
      </div>
    </div>

    <!-- Scheduled Posts -->
    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
      <div class="flex items-center justify-between">
        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 text-amber-600 dark:bg-amber-950/50 dark:text-amber-400">
          <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        </div>
        @if (checkUserPermission('add_post') || checkUserPermission('manage_all_posts'))
          <a href="{{ route('admin.posts.index') }}" class="text-xs font-semibold text-brand-600 hover:underline dark:text-brand-400">View Schedule →</a>
        @endif
      </div>
      <div class="mt-5">
        <span class="text-sm text-gray-500 dark:text-gray-400">Scheduled Posts</span>
        <h4 class="mt-1 text-2xl font-bold text-gray-800 dark:text-white/90" data-stat="scheduled-posts">
          {{ number_format((int) ($scheduledPostsCount ?? 0)) }}
        </h4>
      </div>
    </div>
  </div>

  <!-- Preview Widgets Row -->
  @if ($canManageComments || $canManageUsers)
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
      @if ($canManageComments)
        <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]" data-widget="comments-preview">
          <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4 dark:border-gray-800">
            <div>
              <h3 class="text-base font-semibold text-gray-800 dark:text-white/90">
                {{ $commentApprovalEnabled ? 'Pending Comments' : 'Approved Comments' }}
              </h3>
              <p class="text-xs text-gray-500 dark:text-gray-400">
                {{ $commentApprovalEnabled ? 'Recently added comments awaiting approval' : 'Recently approved reader comments' }}
              </p>
            </div>
            <a href="{{ $commentApprovalEnabled ? route('admin.comments.pending') : route('admin.comments.index') }}"
               class="text-xs font-semibold text-brand-600 hover:underline dark:text-brand-400">
              View All →
            </a>
          </div>

          <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800 text-sm">
              <thead class="bg-gray-50 dark:bg-gray-800/50 text-left text-xs font-semibold uppercase text-gray-500 dark:text-gray-400">
                <tr>
                  <th class="px-6 py-3">Author</th>
                  <th class="px-6 py-3">Comment</th>
                  <th class="px-6 py-3">Story</th>
                  <th class="px-6 py-3">Date</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                @forelse ($latestComments as $comment)
                  <tr>
                    <td class="px-6 py-3 font-medium text-gray-800 dark:text-white/90 whitespace-nowrap">
                      {{ $comment->user?->name ?? $comment->user?->username ?? $comment->name ?? 'Guest' }}
                    </td>
                    <td class="px-6 py-3 text-gray-600 dark:text-gray-300 max-w-xs truncate">
                      {{ \Illuminate\Support\Str::limit($comment->comment, 60) }}
                    </td>
                    <td class="px-6 py-3 text-gray-600 dark:text-gray-300 max-w-[160px] truncate">
                      @if ($comment->post && $comment->post->title_slug)
                        <a href="{{ route('frontend.post.show', $comment->post->title_slug) }}" target="_blank" class="text-brand-600 hover:underline dark:text-brand-400">
                          {{ $comment->post->title }}
                        </a>
                      @else
                        <span class="text-gray-400">Unavailable Post</span>
                      @endif
                    </td>
                    <td class="px-6 py-3 text-xs text-gray-500 dark:text-gray-400 whitespace-nowrap">
                      {{ $comment->created_at ? $comment->created_at->format('M d, Y') : '—' }}
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="4" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">
                      {{ $commentApprovalEnabled ? 'No pending comments.' : 'No approved comments yet.' }}
                    </td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      @endif

      @if ($canManageUsers)
        <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]" data-widget="latest-users">
          <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4 dark:border-gray-800">
            <div>
              <h3 class="text-base font-semibold text-gray-800 dark:text-white/90">Latest Registered Users</h3>
              <p class="text-xs text-gray-500 dark:text-gray-400">Recently joined readers and authors</p>
            </div>
            <a href="{{ route('admin.users.index') }}"
               class="text-xs font-semibold text-brand-600 hover:underline dark:text-brand-400">
              View All →
            </a>
          </div>

          <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800 text-sm">
              <thead class="bg-gray-50 dark:bg-gray-800/50 text-left text-xs font-semibold uppercase text-gray-500 dark:text-gray-400">
                <tr>
                  <th class="px-6 py-3">User</th>
                  <th class="px-6 py-3">Role</th>
                  <th class="px-6 py-3">Status</th>
                  <th class="px-6 py-3">Joined</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                @forelse ($latestUsers as $recentUser)
                  <tr>
                    <td class="px-6 py-3 font-medium text-gray-800 dark:text-white/90 whitespace-nowrap">
                      {{ $recentUser->name ?: $recentUser->username }}
                    </td>
                    <td class="px-6 py-3 capitalize text-gray-600 dark:text-gray-300">
                      {{ $recentUser->role }}
                    </td>
                    <td class="px-6 py-3">
                      <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ (int) $recentUser->status === 1 ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-300' : 'bg-red-50 text-red-700 dark:bg-red-950/50 dark:text-red-300' }}">
                        {{ (int) $recentUser->status === 1 ? 'Active' : 'Banned' }}
                      </span>
                    </td>
                    <td class="px-6 py-3 text-xs text-gray-500 dark:text-gray-400 whitespace-nowrap">
                      {{ $recentUser->created_at ? $recentUser->created_at->format('M d, Y') : '—' }}
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="4" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">
                      No registered users found.
                    </td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      @endif
    </div>
  @endif
</div>
@endsection
