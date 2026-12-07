@php
    $hasServerOverflow = $hasServerOverflow ?? ($items->isNotEmpty());
@endphp
<li class="nav-item has-dropdown more-nav-item"
    id="nav-more-item"
    data-has-server-overflow="{{ $hasServerOverflow ? '1' : '0' }}"
    @if (!$hasServerOverflow) style="display: none;" @endif>
    <a href="#" onclick="event.preventDefault();" class="nav-link" title="More Navigation Links" aria-label="More menu items">
        <i data-lucide="more-horizontal" style="width: 17px; height: 17px;"></i>
    </a>

    <div class="nav-dropdown more-dropdown-panel">
        <div class="nav-dropdown-scroll" id="nav-more-scroll">
            @foreach ($items as $overflowItem)
                @php $hasChildren = isset($overflowItem->children) && $overflowItem->children->isNotEmpty(); @endphp
                @if ($hasChildren)
                    <div class="more-has-submenu" data-server-overflow="1">
                        <a href="{{ $overflowItem->item_url }}" class="dropdown-link more-parent-link">
                            <span>{{ $overflowItem->item_name }}</span>
                            <i data-lucide="chevron-right" style="width: 13px; height: 13px; opacity: 0.7;"></i>
                        </a>
                        <div class="more-submenu">
                            @foreach ($overflowItem->children as $sub)
                                <a href="{{ $sub->item_url }}" class="dropdown-link">
                                    <span>{{ $sub->item_name }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @else
                    <a href="{{ $overflowItem->item_url }}" class="dropdown-link" data-server-overflow="1">
                        <span>{{ $overflowItem->item_name }}</span>
                    </a>
                @endif
            @endforeach
        </div>
    </div>
</li>
