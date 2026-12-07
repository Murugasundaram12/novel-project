@php
    $hasChildren = isset($item->children) && $item->children->isNotEmpty();
    $isActive = request()->fullUrlIs($item->item_url) || request()->is(ltrim(parse_url($item->item_url, PHP_URL_PATH) ?? '', '/'));
@endphp

@if ($hasChildren)
    @if ($item->item_type === 'category' && $item->children->count() > 6)
        @include('components.navigation.mega-menu', ['item' => $item, 'isActive' => $isActive])
    @else
        @include('components.navigation.dropdown-item', ['item' => $item, 'isActive' => $isActive])
    @endif
@else
    <li class="nav-item {{ $isActive ? 'active' : '' }}">
        <a href="{{ $item->item_url }}" class="nav-link">
            <span>{{ $item->item_name }}</span>
        </a>
    </li>
@endif

