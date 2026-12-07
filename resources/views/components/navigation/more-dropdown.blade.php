<li class="nav-item has-dropdown more-nav-item">
    <a href="#" onclick="event.preventDefault();" class="nav-link" title="More Navigation Links">
        <span>{{ ($currentLang ?? 1) == 2 ? 'More' : 'மேலும்' }}</span>
        <i data-lucide="more-horizontal" style="width: 15px; height: 15px; margin-left: 4px;"></i>
    </a>

    <div class="nav-dropdown more-dropdown-panel" style="min-width: 220px;">
        <div class="nav-dropdown-scroll">
            @foreach ($items as $overflowItem)
                @if (isset($overflowItem->children) && $overflowItem->children->isNotEmpty())
                    <!-- Parent with sub-items -->
                    <div class="more-subgroup" style="padding: 0.5rem 0; border-bottom: 1px solid rgba(255,255,255,0.07);">
                        <a href="{{ $overflowItem->item_url }}" class="dropdown-link" style="font-weight: 700; color: #a78bfa;">
                            <span>{{ $overflowItem->item_name }}</span>
                        </a>
                        <div style="padding-left: 0.85rem;">
                            @foreach ($overflowItem->children as $sub)
                                <a href="{{ $sub->item_url }}" class="dropdown-link" style="font-size: 0.82rem; opacity: 0.85;">
                                    <span>• {{ $sub->item_name }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @else
                    <a href="{{ $overflowItem->item_url }}" class="dropdown-link">
                        <span>{{ $overflowItem->item_name }}</span>
                    </a>
                @endif
            @endforeach
        </div>
    </div>
</li>

