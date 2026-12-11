<!DOCTYPE html>
<html lang="ta">
@php
  $supportedBlockTypes = ['block-1', 'block-2', 'block-3', 'block-4', 'block-5'];
  $blockType = in_array($category->block_type, $supportedBlockTypes, true)
      ? $category->block_type
      : 'block-2';
@endphp
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title }}</title>
  <meta name="description" content="{{ $category->description ?? 'Read Tamil novels online in this category.' }}">
  @php
    $seoCategoryUrl = isset($parentCategory) && $parentCategory
        ? route('frontend.subcategory', [$parentCategory->name_slug, $category->name_slug])
        : route('frontend.category', $category->name_slug);
  @endphp
  <x-frontend.seo-meta
    :title="$title"
    :description="$category->description ?? 'Read Tamil novels online in this category.'"
    :canonical="$seoCategoryUrl"
    type="website" />

  <base href="{{ asset('/') }}">
  <link rel="stylesheet" href="{{ asset('styles.css') }}">
  <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>

  <!-- Application Layout Wrapper -->
  <div class="app-container" style="min-height: 100vh; display: flex; flex-direction: column;">

    @include('components.frontend-header')

    <!-- Main Content -->
    <main class="main-wrapper" style="padding-top: 2rem; padding-bottom: 4rem; flex: 1;">

      <!-- Category Banner Card -->
      <section style="background: linear-gradient(135deg, rgba(30,27,75,0.7), rgba(15,23,42,0.85)); border: 1px solid var(--border-glass); border-radius: 20px; padding: 2rem; margin-bottom: 2.5rem; backdrop-filter: blur(16px); position: relative; overflow: hidden;">
        <div style="position: absolute; top: -50px; right: -50px; width: 220px; height: 220px; background: {{ $category->color ?? '#8b5cf6' }}25; filter: blur(60px); border-radius: 50%;"></div>

        <div style="position: relative; z-index: 2;">
          <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.75rem;">
            <span style="display: inline-block; width: 12px; height: 12px; border-radius: 50%; background: {{ $category->color ?? '#8b5cf6' }}; box-shadow: 0 0 10px {{ $category->color ?? '#8b5cf6' }};"></span>
            <span style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.1em; color: {{ $category->color ?? '#8b5cf6' }}; font-weight: 700;">
              Parent Category • {{ strtoupper($category->block_type ?? 'Standard') }}
            </span>
          </div>

          <h1 style="font-size: 2.2rem; font-weight: 800; color: #fff; margin-bottom: 0.5rem;">
            {{ $category->name }}
          </h1>

          @if ($category->description)
            <p style="font-size: 1rem; color: #94a3b8; max-width: 750px; line-height: 1.6;">
              {{ $category->description }}
            </p>
          @endif

          <!-- Subcategories Filter Tabs -->
          @if ($subcategories && $subcategories->count() > 0)
            <div style="display: flex; flex-wrap: wrap; gap: 0.6rem; margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid rgba(255,255,255,0.1);">
              <a href="{{ url('/' . $category->name_slug) }}"
                 class="filter-pill {{ is_null($activeSubcategory) ? 'active' : '' }}"
                 style="text-decoration: none; padding: 0.45rem 1rem; border-radius: 50px; font-size: 0.85rem; font-weight: 600; {{ is_null($activeSubcategory) ? 'background: ' . ($category->color ?? '#8b5cf6') . '; color: #fff;' : 'background: rgba(255,255,255,0.06); color: #cbd5e1; border: 1px solid rgba(255,255,255,0.1);' }}">
                 (All)
              </a>

              @foreach ($subcategories as $sub)
                @php $isActive = $activeSubcategory && $activeSubcategory->id === $sub->id; @endphp
                <a href="{{ url('/' . $category->name_slug . '/' . $sub->name_slug) }}"
                   class="filter-pill {{ $isActive ? 'active' : '' }}"
                   style="text-decoration: none; padding: 0.45rem 1rem; border-radius: 50px; font-size: 0.85rem; font-weight: 600; {{ $isActive ? 'background: ' . ($sub->color ?? '#8b5cf6') . '; color: #fff;' : 'background: rgba(255,255,255,0.06); color: #cbd5e1; border: 1px solid rgba(255,255,255,0.1);' }}">
                  {{ $sub->name }}
                </a>
              @endforeach
            </div>
          @endif
        </div>
      </section>

      <!-- Novels Grid -->
      <section>
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem;">
          <h2 style="font-size: 1.4rem; font-weight: 700; color: #f8fafc;">
            @if ($activeSubcategory)
              {{ $activeSubcategory->name }}
            @else
              {{ $category->name }} 
            @endif
          </h2>
          <a href="{{ url('/') }}" style="color: var(--primary-light); font-size: 0.85rem; text-decoration: none; display: flex; items-center: center; gap: 4px;">
            ←  
          </a>
        </div>

        <div class="novels-grid category-novels-layout category-novels-layout--{{ $blockType }}"
             id="category-novels-container"
             data-block-type="{{ $blockType }}">
          @forelse ($posts as $post)
            <article class="novel-3d-card category-novel-card {{ $loop->first && in_array($blockType, ['block-1', 'block-4', 'block-5'], true) ? 'category-novel-card--featured' : '' }}">
              <a class="category-novel-link card-inner" href="{{ route('frontend.post.show', $post->title_slug) }}">
              <div class="category-novel-cover">
                <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="book-cover-img" />
                @if ($post->is_featured)
                  <span class="category-novel-badge" style="background: {{ $category->color ?? '#8b5cf6' }};">
                    Featured
                  </span>
                @endif
              </div>
              <div class="category-novel-info">
                @if ($loop->first && in_array($blockType, ['block-1', 'block-4', 'block-5'], true))
                  <span class="category-novel-kicker">
                    {{ $blockType === 'block-1' ? 'Featured Story' : ($blockType === 'block-4' ? 'Editor’s Pick' : 'Featured Collection') }}
                  </span>
                @endif
                <h3 class="category-novel-title">{{ $post->title }}</h3>
                <p class="category-novel-author">{{ $post->user->name ?? 'Admin' }}</p>
                <div class="category-novel-meta">
                  <span>{{ strtoupper(str_replace('_', ' ', $post->post_type)) }}</span>
                  <span style="color: #f59e0b; font-weight: 700;">★ {{ $post->ratings_count > 0 ? number_format((float) $post->ratings_avg_rating, 1) : '0.0' }} ({{ (int) ($post->ratings_count ?? 0) }})</span>
                  <span>{{ number_format($post->pageviews) }} views</span>
                </div>
              </div>
              </a>
            </article>
          @empty
            <p class="category-novels-empty">No published posts in this category yet.</p>
          @endforelse
        </div>
      </section>

    </main>

    <!-- Footer -->
    <footer style="border-top: 1px solid var(--border-glass); padding: 2rem 0; text-align: center; color: #64748b; font-size: 0.85rem;">
      <p>© {{ date('Y') }} Tamil Novels Hub 3D. All rights reserved.</p>
    </footer>

  </div>

  <script>
    if (window.lucide) {
      window.lucide.createIcons();
    }
  </script>
  <script src="{{ asset('app.js') }}"></script>
</body>
</html>
