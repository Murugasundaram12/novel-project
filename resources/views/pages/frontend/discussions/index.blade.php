<!DOCTYPE html>
<html lang="ta">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title ?? 'Discussions' }}</title>
  <base href="{{ asset('/') }}">
  <link rel="stylesheet" href="{{ asset('styles.css') }}">
  <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
  <div class="app-container" style="min-height: 100vh; display: flex; flex-direction: column;">
    @include('components.frontend-header')

    <main class="main-wrapper" style="padding-top: 2rem; padding-bottom: 4rem; flex: 1;">
      <section style="background: linear-gradient(135deg, rgba(30,27,75,0.75), rgba(15,23,42,0.88)); border: 1px solid var(--border-glass); border-radius: 20px; padding: 2rem; margin-bottom: 1.75rem;">
        <h1 style="font-size: 2rem; font-weight: 800; color: #fff; margin: 0 0 0.4rem;">Community Discussions</h1>
        <p style="font-size: 0.95rem; color: var(--text-muted); margin: 0;">Ask questions about competitions, stories, and writing.</p>
      </section>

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

      @auth
        <section style="background: var(--bg-card); border: 1px solid var(--border-glass); border-radius: 16px; padding: 1.5rem; margin-bottom: 1.75rem;">
          <h2 style="font-size: 1.15rem; font-weight: 700; color: #fff; margin: 0 0 1rem;">Start a Discussion</h2>
          <form action="{{ route('discussions.store') }}" method="POST" style="display: grid; gap: 0.9rem;">
            @csrf
            <div>
              <x-field-error field="title" />
              <input type="text" name="title" value="{{ old('title') }}" required placeholder="Discussion title..." class="nav-search-field" style="width: 100%;">
            </div>
            <div>
              <x-field-error field="competition_id" />
              <select name="competition_id" class="nav-search-field" style="width: 100%;">
                <option value="">General Discussion (Optional Competition)</option>
                @foreach ($competitions as $comp)
                  <option value="{{ $comp->id }}" @selected(old('competition_id') == $comp->id)>{{ $comp->title }}</option>
                @endforeach
              </select>
            </div>
            <div>
              <x-field-error field="body" />
              <textarea name="body" rows="3" required placeholder="Write your question or topic..." class="nav-search-field" style="width: 100%;">{{ old('body') }}</textarea>
            </div>
            <div>
              <button type="submit" class="action-btn btn-primary">Create Topic</button>
            </div>
          </form>
        </section>
      @endauth

      <div style="display: grid; gap: 0.95rem;">
        @forelse ($discussions as $topic)
          <a href="{{ route('discussions.show', $topic->slug) }}" style="background: var(--bg-card); border: 1px solid var(--border-glass); border-radius: 16px; padding: 1.25rem; text-decoration: none; color: inherit; display: flex; justify-content: space-between; align-items: center; gap: 1rem;">
            <div>
              <h2 style="font-size: 1.1rem; font-weight: 700; color: #fff; margin: 0 0 0.3rem;">{{ $topic->title }}</h2>
              <div style="font-size: 0.8rem; color: var(--text-muted);">
                By {{ $topic->user?->name ?: $topic->user?->username }}
                @if ($topic->competition) • {{ $topic->competition->title }} @endif
              </div>
            </div>
            <div style="text-align: right; font-size: 0.82rem; color: var(--primary-light); flex-shrink: 0;">
              <div><strong>{{ $topic->replies_count }}</strong> Replies</div>
              <div style="color: var(--text-dim); font-size: 0.75rem;">{{ $topic->views_count }} Views</div>
            </div>
          </a>
        @empty
          <div style="background: var(--bg-card); border: 1px solid var(--border-glass); border-radius: 16px; padding: 2rem; text-align: center; color: var(--text-muted);">
            No discussions started yet.
          </div>
        @endforelse
      </div>
      <div style="margin-top: 1.5rem;">{{ $discussions->links() }}</div>
    </main>
  </div>

  <script src="{{ asset('app.js') }}"></script>
  <script>if (typeof lucide !== 'undefined') lucide.createIcons();</script>
</body>
</html>
