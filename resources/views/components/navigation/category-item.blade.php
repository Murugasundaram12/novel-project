@php
    $hasSub = isset($item->children) && $item->children->isNotEmpty();
    $isActive = request()->fullUrlIs($item->item_url);
@endphp

<li class="nav-item category-nav-item {{ $isActive ? 'active' : '' }}">
    <a href="{{ $item->item_url }}" class="nav-link">
        <span>{{ $item->item_name }}</span>
        @if ($hasSub)
            <i data-lucide="chevron-down" style="width: 14px; height: 14px; opacity: 0.7; margin-left: 4px;"></i>
        @endif
    </a>

    @if ($hasSub)
        <div class="nav-dropdown">
            <div class="nav-dropdown-scroll">
                @foreach ($item->children as $sub)
                    <a href="{{ $sub->item_url }}" class="dropdown-link">
                        <span>{{ $sub->item_name }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</li>

