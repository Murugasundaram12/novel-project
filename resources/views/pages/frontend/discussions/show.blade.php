<!DOCTYPE html>
<html lang="ta">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title ?? $discussion->title }}</title>
  <base href="{{ asset('/') }}">
  <link rel="stylesheet" href="{{ asset('styles.css') }}">
  <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
  <div class="app-container" style="min-height: 100vh; display: flex; flex-direction: column;">
    @include('components.frontend-header')

    <main class="main-wrapper" style="padding-top: 2rem; padding-bottom: 4rem; flex: 1; max-width: 900px; margin: 0 auto; width: 100%;">
      <div style="margin-bottom: 1rem;">
        <a href="{{ route('discussions.index') }}" style="color: var(--primary-light); text-decoration: none; font-size: 0.9rem;">← Back to Discussions</a>
      </div>

      <article style="background: var(--bg-card); border: 1px solid var(--border-glass); border-radius: 18px; padding: 1.75rem; margin-bottom: 1.5rem;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem; flex-wrap: wrap;">
          <h1 style="font-size: 1.65rem; font-weight: 800; color: #fff; margin: 0 0 0.5rem;">{{ $discussion->title }}</h1>
          @if ($discussion->status !== 'open')
            <span style="font-size: 0.75rem; font-weight: 700; padding: 0.2rem 0.65rem; border-radius: 999px; background: rgba(239,68,68,0.16); color: #fca5a5;">Closed</span>
          @endif
        </div>
        <div style="font-size: 0.82rem; color: var(--text-dim); margin-bottom: 1rem;">
          Started by {{ $discussion->user?->name ?: $discussion->user?->username }} • {{ $discussion->views_count }} Views
        </div>
        <p style="color: var(--text-main); line-height: 1.7; margin: 0; white-space: pre-line;">{{ $discussion->body }}</p>

        @if (auth()->check() && ((int) auth()->id() === (int) $discussion->user_id || checkUserPermission('manage_comments')))
          <div style="display: flex; gap: 0.75rem; margin-top: 1.15rem; padding-top: 0.85rem; border-top: 1px solid var(--border-glass); flex-wrap: wrap;">
            <button type="button" onclick="document.getElementById('edit-discussion-form').style.display = document.getElementById('edit-discussion-form').style.display === 'none' ? 'grid' : 'none';" class="pill-btn">Edit Discussion</button>
            <form action="{{ route('discussions.destroy', $discussion->slug) }}" method="POST" onsubmit="return confirm('Delete this discussion?');">
              @csrf
              @method('DELETE')
              <button type="submit" class="pill-btn" style="color: #fca5a5;">Delete Discussion</button>
            </form>
          </div>
          <form id="edit-discussion-form" action="{{ route('discussions.update', $discussion->slug) }}" method="POST" style="display: none; gap: 0.85rem; margin-top: 1rem;">
            @csrf
            @method('PUT')
            <div>
              <x-field-error field="title" />
              <input type="text" name="title" value="{{ old('title', $discussion->title) }}" required class="nav-search-field" style="width: 100%;">
            </div>
            <div>
              <x-field-error field="body" />
              <textarea name="body" rows="4" required class="nav-search-field" style="width: 100%;">{{ old('body', $discussion->body) }}</textarea>
            </div>
            <div>
              <button type="submit" class="action-btn btn-primary">Save Changes</button>
            </div>
          </form>
        @endif
      </article>

      @if (session('success'))
        <div style="margin-bottom: 1rem; padding: 0.85rem 1rem; border-radius: 10px; background: rgba(16,185,129,0.16); border: 1px solid rgba(16,185,129,0.4); color: #6ee7b7;">{{ session('success') }}</div>
      @endif

      @if (session('error'))
        <div style="margin-bottom: 1rem; padding: 0.85rem 1rem; border-radius: 10px; background: rgba(239,68,68,0.16); border: 1px solid rgba(239,68,68,0.4); color: #fca5a5;">{{ session('error') }}</div>
      @endif

      @if ($errors->any())
        <div style="margin-bottom: 1rem; padding: 0.85rem 1rem; border-radius: 10px; background: rgba(239,68,68,0.16); border: 1px solid rgba(239,68,68,0.4); color: #fca5a5;">
          <ul style="margin: 0; padding-left: 1.2rem;">
            @foreach ($errors->all() as $err)
              <li>{{ $err }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <section style="margin-bottom: 1.5rem;">
        <h2 style="font-size: 1.15rem; font-weight: 700; color: #fff; margin-bottom: 1rem;">Replies ({{ $discussion->replies->count() }})</h2>
        <div style="display: grid; gap: 0.85rem;">
          @forelse ($discussion->replies as $reply)
            <div style="background: var(--bg-card); border: 1px solid var(--border-glass); border-radius: 14px; padding: 1rem 1.25rem;">
              <div style="display: flex; justify-content: space-between; align-items: center; gap: 0.75rem; margin-bottom: 0.35rem;">
                <div style="font-size: 0.82rem; font-weight: 700; color: var(--primary-light);">
                  {{ $reply->user?->name ?: $reply->user?->username }}
                </div>
                @if (auth()->check() && ((int) auth()->id() === (int) $reply->user_id || checkUserPermission('manage_comments')))
                  <form action="{{ route('discussions.replies.destroy', [$discussion->slug, $reply->id]) }}" method="POST" onsubmit="return confirm('Delete this reply?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="background: none; border: none; color: #fca5a5; font-size: 0.78rem; cursor: pointer;">Delete</button>
                  </form>
                @endif
              </div>
              <p style="color: var(--text-muted); margin: 0; line-height: 1.6;">{{ $reply->body }}</p>
            </div>
          @empty
            <p style="color: var(--text-muted);">No replies yet.</p>
          @endforelse
        </div>
      </section>

      @auth
        @if ($discussion->status === 'open')
          <section style="background: var(--bg-card); border: 1px solid var(--border-glass); border-radius: 16px; padding: 1.5rem;">
            <h3 style="font-size: 1.05rem; font-weight: 700; color: #fff; margin: 0 0 0.75rem;">Post a Reply</h3>
            <form action="{{ route('discussions.reply', $discussion->slug) }}" method="POST" style="display: grid; gap: 0.85rem;">
              @csrf
              <div>
                <x-field-error field="body" />
                <textarea name="body" rows="3" required placeholder="Write your reply..." class="nav-search-field" style="width: 100%;">{{ old('body') }}</textarea>
              </div>
              <div>
                <button type="submit" class="action-btn btn-primary">Post Reply</button>
              </div>
            </form>
          </section>
        @else
          <div style="background: var(--bg-card); border: 1px solid var(--border-glass); border-radius: 16px; padding: 1.25rem; color: var(--text-muted);">
            This discussion is closed and no longer accepts new replies.
          </div>
        @endif
      @endauth
    </main>
  </div>

  <script src="{{ asset('app.js') }}"></script>
  <script>if (typeof lucide !== 'undefined') lucide.createIcons();</script>
</body>
</html>
