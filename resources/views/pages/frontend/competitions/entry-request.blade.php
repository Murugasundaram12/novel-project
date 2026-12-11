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
        @if ($errors->any())
          <div style="margin-bottom: 1rem; padding: 0.85rem 1rem; border-radius: 10px; background: rgba(239,68,68,0.16); border: 1px solid rgba(239,68,68,0.4); color: #fca5a5;">
            <ul style="margin: 0; padding-left: 1.25rem;">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form action="{{ route('competitions.entry_request.store') }}" method="POST" style="display: grid; gap: 1rem;">
          @csrf
          <div>
            <label style="display: block; font-size: 0.85rem; color: var(--text-main); margin-bottom: 0.35rem;">Select Competition *</label>
            <x-field-error field="competition_id" />
            <select name="competition_id" id="entry-competition-select" required class="nav-search-field" style="width: 100%;">
              <option value="" data-category-id="" data-category-name="">-- Choose Competition --</option>
              @foreach ($competitions as $comp)
                <option value="{{ $comp->id }}"
                        data-category-id="{{ $comp->category_id ?? '' }}"
                        data-category-name="{{ $comp->category?->name ?? '' }}"
                        @selected(old('competition_id') == $comp->id)>
                  {{ $comp->title }} ({{ ucfirst($comp->status) }}{{ $comp->category ? ' • ' . $comp->category->name : '' }})
                </option>
              @endforeach
            </select>
            <div id="competition-category-hint" style="display: none; margin-top: 0.45rem; font-size: 0.8rem; color: var(--primary-light);"></div>
          </div>

          <div>
            <label style="display: block; font-size: 0.85rem; color: var(--text-main); margin-bottom: 0.35rem;">Select Your Story *</label>
            <x-field-error field="post_id" />
            <select name="post_id" id="entry-post-select" required class="nav-search-field" style="width: 100%;">
              <option value="" data-category-id="">-- Choose Your Published Story --</option>
              @foreach ($myPosts as $post)
                <option value="{{ $post->id }}"
                        data-category-id="{{ $post->category_id ?? '' }}"
                        @selected(old('post_id') == $post->id)>
                  {{ $post->title }}{{ $post->category ? ' (' . $post->category->name . ')' : '' }}
                </option>
              @endforeach
            </select>
            <div id="entry-story-empty-hint" style="display: none; margin-top: 0.45rem; font-size: 0.8rem; color: #fca5a5;"></div>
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
  <script>
    if (typeof lucide !== 'undefined') lucide.createIcons();

    (function () {
      const compSelect = document.getElementById('entry-competition-select');
      const postSelect = document.getElementById('entry-post-select');
      const catHint = document.getElementById('competition-category-hint');
      const emptyHint = document.getElementById('entry-story-empty-hint');
      if (!compSelect || !postSelect) return;

      function filterStoriesByCompetitionCategory() {
        const selectedComp = compSelect.options[compSelect.selectedIndex];
        const reqCatId = selectedComp ? (selectedComp.getAttribute('data-category-id') || '') : '';
        const reqCatName = selectedComp ? (selectedComp.getAttribute('data-category-name') || '') : '';

        if (catHint) {
          if (reqCatId && reqCatName) {
            catHint.textContent = 'Required Story Category: ' + reqCatName;
            catHint.style.display = 'block';
          } else {
            catHint.textContent = '';
            catHint.style.display = 'none';
          }
        }

        let matchCount = 0;
        Array.from(postSelect.options).forEach((opt, idx) => {
          if (idx === 0) return;
          const postCatId = opt.getAttribute('data-category-id') || '';
          const matches = !reqCatId || postCatId === reqCatId;
          opt.hidden = !matches;
          opt.disabled = !matches;
          if (matches) matchCount++;
          if (!matches && opt.selected) {
            postSelect.value = '';
          }
        });

        if (emptyHint) {
          if (reqCatId && matchCount === 0) {
            emptyHint.textContent = 'No published stories found in the required category (' + (reqCatName || 'selected category') + ').';
            emptyHint.style.display = 'block';
          } else {
            emptyHint.textContent = '';
            emptyHint.style.display = 'none';
          }
        }
      }

      compSelect.addEventListener('change', filterStoriesByCompetitionCategory);
      filterStoriesByCompetitionCategory();
    })();
  </script>
</body>
</html>
