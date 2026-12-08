<!DOCTYPE html>
<html lang="ta">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title ?? 'Competition Entry Request' }}</title>
  <base href="{{ asset('/') }}">
  <link rel="stylesheet" href="{{ asset('styles.css') }}">
  <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
  <div class="app-container" style="min-height: 100vh; display: flex; flex-direction: column;">
    @include('components.frontend-header')

    <main class="main-wrapper" style="padding-top: 2rem; padding-bottom: 4rem; flex: 1; max-width: 900px; margin: 0 auto; width: 100%;">
      <section style="background: var(--bg-card); border: 1px solid var(--border-glass); border-radius: 18px; padding: 2rem; margin-bottom: 1.75rem;">
        <h1 style="font-size: 1.75rem; font-weight: 800; color: #fff; margin: 0 0 0.4rem;">Competition Entry Request</h1>
        <p style="font-size: 0.9rem; color: var(--text-muted); margin-bottom: 1.25rem;">
          Submit one of your published stories to an active competition for admin review.
        </p>

        @if (session('success'))
          <div style="margin-bottom: 1rem; padding: 0.85rem 1rem; border-radius: 10px; background: rgba(16,185,129,0.16); border: 1px solid rgba(16,185,129,0.4); color: #6ee7b7;">{{ session('success') }}</div>
        @endif
        @if (session('error'))
          <div style="margin-bottom: 1rem; padding: 0.85rem 1rem; border-radius: 10px; background: rgba(239,68,68,0.16); border: 1px solid rgba(239,68,68,0.4); color: #fca5a5;">{{ session('error') }}</div>
        @endif

        <form action="{{ route('competitions.entry_request.store') }}" method="POST" style="display: grid; gap: 1rem;">
          @csrf
          <div>
            <label style="display: block; font-size: 0.85rem; color: var(--text-main); margin-bottom: 0.35rem;">Select Competition *</label>
            <select name="competition_id" required class="nav-search-field" style="width: 100%;">
              <option value="">-- Choose Competition --</option>
              @foreach ($competitions as $comp)
                <option value="{{ $comp->id }}">{{ $comp->title }} ({{ ucfirst($comp->status) }})</option>
              @endforeach
            </select>
          </div>

          <div>
            <label style="display: block; font-size: 0.85rem; color: var(--text-main); margin-bottom: 0.35rem;">Select Your Story *</label>
            <select name="post_id" required class="nav-search-field" style="width: 100%;">
              <option value="">-- Choose Your Published Story --</option>
              @foreach ($myPosts as $post)
                <option value="{{ $post->id }}">{{ $post->title }}</option>
              @endforeach
            </select>
          </div>

          <div>
            <button type="submit" class="action-btn btn-primary" style="padding: 0.7rem 1.4rem;">Submit Entry Request</button>
          </div>
        </form>
      </section>

      <section style="background: var(--bg-card); border: 1px solid var(--border-glass); border-radius: 18px; padding: 1.5rem;">
        <h2 style="font-size: 1.2rem; font-weight: 700; color: #fff; margin: 0 0 1rem;">My Submissions</h2>
        @forelse ($myEntries as $entry)
          <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 0; border-bottom: 1px solid var(--border-glass); gap: 1rem;">
            <div>
              <div style="font-weight: 600; color: #fff;">{{ $entry->post?->title ?? 'Deleted Story' }}</div>
              <div style="font-size: 0.8rem; color: var(--text-muted);">{{ $entry->competition?->title }}</div>
            </div>
            <span style="font-size: 0.78rem; font-weight: 700; text-transform: capitalize; color: {{ $entry->status === 'approved' ? '#34d399' : ($entry->status === 'rejected' ? '#f87171' : '#fbbf24') }};">
              {{ $entry->status }}
            </span>
          </div>
        @empty
          <p style="color: var(--text-muted); margin: 0;">You have not submitted any competition entries yet.</p>
        @endforelse
      </section>
    </main>
  </div>

  <script src="{{ asset('app.js') }}"></script>
  <script>if (typeof lucide !== 'undefined') lucide.createIcons();</script>
</body>
</html>
