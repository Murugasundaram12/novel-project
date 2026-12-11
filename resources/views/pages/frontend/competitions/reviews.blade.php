<!DOCTYPE html>
<html lang="ta">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title ?? 'Competition Reviews' }}</title>
  <base href="{{ asset('/') }}">
  <link rel="stylesheet" href="{{ asset('styles.css') }}">
  <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
  <div class="app-container" style="min-height: 100vh; display: flex; flex-direction: column;">
    @include('components.frontend-header')

    <main class="main-wrapper" style="padding-top: 2rem; padding-bottom: 4rem; flex: 1;">
      <section style="background: linear-gradient(135deg, rgba(30,27,75,0.75), rgba(15,23,42,0.88)); border: 1px solid var(--border-glass); border-radius: 20px; padding: 2rem; margin-bottom: 1.75rem;">
        <h1 style="font-size: 2rem; font-weight: 800; color: #fff; margin: 0 0 0.4rem;">Competition Reviews</h1>
        <p style="font-size: 0.95rem; color: var(--text-muted); margin: 0;">Where feedback matters! Read and share reviews on competitions.</p>
      </section>

      @if (session('success'))
        <div style="margin-bottom: 1rem; padding: 0.85rem 1rem; border-radius: 10px; background: rgba(16,185,129,0.16); border: 1px solid rgba(16,185,129,0.4); color: #6ee7b7;">{{ session('success') }}</div>
      @endif

      @if (session('error'))
        <div style="margin-bottom: 1rem; padding: 0.85rem 1rem; border-radius: 10px; background: rgba(239,68,68,0.16); border: 1px solid rgba(239,68,68,0.4); color: #fca5a5;">{{ session('error') }}</div>
      @endif

      @if ($errors->any())
        <div style="margin-bottom: 1rem; padding: 0.85rem 1rem; border-radius: 10px; background: rgba(239,68,68,0.16); border: 1px solid rgba(239,68,68,0.4); color: #fca5a5;">
          <ul style="margin: 0; padding-left: 1.25rem;">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      @auth
        <section style="background: var(--bg-card); border: 1px solid var(--border-glass); border-radius: 16px; padding: 1.5rem; margin-bottom: 1.75rem;">
          <h2 style="font-size: 1.15rem; font-weight: 700; color: #fff; margin: 0 0 1rem;">Write a Competition Review</h2>
          <form action="{{ route('competitions.reviews.store') }}" method="POST" style="display: grid; gap: 0.9rem;">
            @csrf
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 0.9rem;">
              <div>
                <x-field-error field="competition_id" />
                <select name="competition_id" required class="nav-search-field" style="width: 100%;">
                  <option value="">-- Select Competition --</option>
                  @foreach ($competitions as $comp)
                    <option value="{{ $comp->id }}" {{ (string) old('competition_id') === (string) $comp->id ? 'selected' : '' }}>{{ $comp->title }}</option>
                  @endforeach
                </select>
              </div>
              <div>
                <x-field-error field="rating" />
                <select name="rating" required class="nav-search-field" style="width: 100%;">
                  @for ($r = 5; $r >= 1; $r--)
                    <option value="{{ $r }}" {{ (string) old('rating', 5) === (string) $r ? 'selected' : '' }}>{{ $r }} ★</option>
                  @endfor
                </select>
              </div>
            </div>
            <div>
              <x-field-error field="review_text" />
              <textarea name="review_text" rows="3" required minlength="5" maxlength="2000" placeholder="Share your feedback..." class="nav-search-field" style="width: 100%;">{{ old('review_text') }}</textarea>
            </div>
            <div>
              <button type="submit" class="action-btn btn-primary">Post Review</button>
            </div>
          </form>
        </section>
      @endauth

      <div style="display: grid; gap: 1rem;">
        @forelse ($reviews as $review)
          <article style="background: var(--bg-card); border: 1px solid var(--border-glass); border-radius: 16px; padding: 1.25rem;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
              <span style="font-weight: 700; color: #fff;">{{ $review->user?->name ?: $review->user?->username }}</span>
              <span style="color: #fbbf24; font-weight: 700;">★ {{ $review->rating }}/5</span>
            </div>
            <div style="font-size: 0.8rem; color: var(--primary-light); margin-bottom: 0.5rem;">{{ $review->competition?->title }}</div>
            <p style="color: var(--text-muted); margin: 0; line-height: 1.6;">{{ $review->review_text }}</p>
          </article>
        @empty
          <div style="background: var(--bg-card); border: 1px solid var(--border-glass); border-radius: 16px; padding: 2rem; text-align: center; color: var(--text-muted);">
            No competition reviews yet.
          </div>
        @endforelse
      </div>
      <div style="margin-top: 1.5rem;">{{ $reviews->links() }}</div>
    </main>
  </div>

  <script src="{{ asset('app.js') }}"></script>
  <script>if (typeof lucide !== 'undefined') lucide.createIcons();</script>
</body>
</html>
