@php
    $hasChildren = isset($item->children) && $item->children->isNotEmpty();
@endphp

<li class="nav-item has-dropdown {{ ($isActive ?? false) ? 'active' : '' }}">
    <a href="{{ $item->item_url }}" class="nav-link">
        <span>{{ $item->item_name }}</span>
        <i data-lucide="chevron-down" style="width: 14px; height: 14px; opacity: 0.7; margin-left: 4px;"></i>
    </a>

    @if ($hasChildren)
        <div class="nav-dropdown">
            <div class="nav-dropdown-scroll">
                @foreach ($item->children as $child)
                    <a href="{{ $child->item_url }}" class="dropdown-link {{ request()->fullUrlIs($child->item_url) ? 'active' : '' }}">
                        <span>{{ $child->item_name }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</li>

