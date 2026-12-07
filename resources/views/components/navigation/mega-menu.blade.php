@php
    $hasSubcategories = isset($item->children) && $item->children->isNotEmpty();
    $allPosts = $item->megamenu_all_posts ?? collect();
    $subPostsMap = $item->megamenu_sub_posts ?? [];
@endphp

<li class="nav-item has-mega-menu {{ ($isActive ?? false) ? 'active' : '' }}">
    <a href="{{ $item->item_url }}" class="nav-link">
        <span>{{ $item->item_name }}</span>
        <i data-lucide="chevron-down" style="width: 14px; height: 14px; opacity: 0.7; margin-left: 2px;"></i>
    </a>

    <div class="nav-dropdown nav-mega-menu {{ $hasSubcategories ? 'nav-mega-menu--multi' : 'nav-mega-menu--single' }}">
        @if ($hasSubcategories)
            <div class="mega-menu-layout">
                <!-- Left Sidebar: All + Subcategories -->
                <div class="mega-menu-sidebar" role="tablist" aria-label="{{ $item->item_name }} subcategories">
                    <a href="{{ $item->item_url }}"
                       class="mega-sidebar-link active"
                       data-mega-target="all">
                        <span>All</span>
                        <i data-lucide="chevron-right" style="width: 13px; height: 13px;"></i>
                    </a>
                    @foreach ($item->children as $child)
                        <a href="{{ $child->item_url }}"
                           class="mega-sidebar-link"
                           data-mega-target="sub-{{ $child->item_id }}">
                            <span>{{ $child->item_name }}</span>
                            <i data-lucide="chevron-right" style="width: 13px; height: 13px;"></i>
                        </a>
                    @endforeach
                </div>

                <!-- Right Panel: Latest Post Cards filtered on hover -->
                <div class="mega-menu-content">
                    <div class="mega-posts-panel active" data-mega-panel="all">
                        @if ($allPosts->isNotEmpty())
                            <div class="mega-posts-grid">
                                @foreach ($allPosts as $mPost)
                                    <a href="{{ route('frontend.post.show', $mPost->title_slug) }}" class="mega-post-card">
                                        <div class="mega-post-thumb">
                                            <img src="{{ $mPost->image_url }}" alt="{{ $mPost->title }}" loading="lazy">
                                        </div>
                                        <div class="mega-post-body">
                                            <div class="mega-post-title">{{ \Illuminate\Support\Str::limit($mPost->title, 52) }}</div>
                                            <div class="mega-post-meta">
                                                <span>{{ $mPost->user?->author_name ?? 'Admin' }}</span>
                                                <span>•</span>
                                                <span>★ {{ $mPost->ratings_count > 0 ? number_format((float) $mPost->ratings_avg_rating, 1) : '0.0' }}</span>
                                            </div>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        @else
                            <div class="mega-posts-empty">No published posts in {{ $item->item_name }} yet.</div>
                        @endif
                    </div>

                    @foreach ($item->children as $child)
                        @php $subPosts = $subPostsMap[$child->item_id] ?? collect(); @endphp
                        <div class="mega-posts-panel" data-mega-panel="sub-{{ $child->item_id }}">
                            @if ($subPosts->isNotEmpty())
                                <div class="mega-posts-grid">
                                    @foreach ($subPosts as $mPost)
                                        <a href="{{ route('frontend.post.show', $mPost->title_slug) }}" class="mega-post-card">
                                            <div class="mega-post-thumb">
                                                <img src="{{ $mPost->image_url }}" alt="{{ $mPost->title }}" loading="lazy">
                                            </div>
                                            <div class="mega-post-body">
                                                <div class="mega-post-title">{{ \Illuminate\Support\Str::limit($mPost->title, 52) }}</div>
                                                <div class="mega-post-meta">
                                                    <span>{{ $mPost->user?->author_name ?? 'Admin' }}</span>
                                                    <span>•</span>
                                                    <span>★ {{ $mPost->ratings_count > 0 ? number_format((float) $mPost->ratings_avg_rating, 1) : '0.0' }}</span>
                                                </div>
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            @else
                                <div class="mega-posts-empty">No published posts in {{ $child->item_name }} yet.</div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <!-- Single-Category Megamenu (No Subcategories) -->
            <div class="mega-menu-single-wrap">
                <div class="mega-menu-single-header">
                    <span>Latest in {{ $item->item_name }}</span>
                    <a href="{{ $item->item_url }}" class="mega-view-all">View All →</a>
                </div>
                @if ($allPosts->isNotEmpty())
                    <div class="mega-posts-grid">
                        @foreach ($allPosts as $mPost)
                            <a href="{{ route('frontend.post.show', $mPost->title_slug) }}" class="mega-post-card">
                                <div class="mega-post-thumb">
                                    <img src="{{ $mPost->image_url }}" alt="{{ $mPost->title }}" loading="lazy">
                                </div>
                                <div class="mega-post-body">
                                    <div class="mega-post-title">{{ \Illuminate\Support\Str::limit($mPost->title, 52) }}</div>
                                    <div class="mega-post-meta">
                                        <span>{{ $mPost->user?->author_name ?? 'Admin' }}</span>
                                        <span>•</span>
                                        <span>★ {{ $mPost->ratings_count > 0 ? number_format((float) $mPost->ratings_avg_rating, 1) : '0.0' }}</span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="mega-posts-empty">No published posts in {{ $item->item_name }} yet.</div>
                @endif
            </div>
        @endif
    </div>
</li>
