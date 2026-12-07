<li class="nav-item has-mega-menu {{ ($isActive ?? false) ? 'active' : '' }}">
    <a href="{{ $item->item_url }}" class="nav-link">
        <span>{{ $item->item_name }}</span>
        <i data-lucide="chevron-down" style="width: 14px; height: 14px; opacity: 0.7; margin-left: 4px;"></i>
    </a>

    <div class="nav-dropdown nav-mega-menu" style="min-width: 480px; padding: 1.25rem;">
        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 0.75rem;">
            @foreach ($item->children as $child)
                <a href="{{ $child->item_url }}" class="dropdown-link" style="border-radius: 6px; padding: 0.5rem 0.75rem;">
                    <span style="font-weight: 600;">{{ $child->item_name }}</span>
                </a>
            @endforeach
        </div>
    </div>
</li>

