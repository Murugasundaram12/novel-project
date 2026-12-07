@php
    $hasChildren = isset($item->children) && $item->children->isNotEmpty();
    $itemPath = ltrim((string) (parse_url($item->item_url, PHP_URL_PATH) ?? ''), '/');
    $isActive = request()->fullUrlIs($item->item_url) || ($itemPath !== '' && request()->is($itemPath));

    if (!$isActive && $item->item_type === 'category' && !empty($item->item_slug)) {
        $slug = $item->item_slug;
        $isActive = request()->is($slug)
            || request()->is($slug . '/*')
            || request()->is('category/' . $slug)
            || request()->is('category/' . $slug . '/*');
    }

    if (!$isActive && $hasChildren) {
        foreach ($item->children as $child) {
            $childPath = ltrim((string) (parse_url($child->item_url, PHP_URL_PATH) ?? ''), '/');
            if (request()->fullUrlIs($child->item_url) || ($childPath !== '' && request()->is($childPath))) {
                $isActive = true;
                break;
            }
        }
    }
@endphp

@if ($item->item_type === 'category')
    @include('components.navigation.mega-menu', ['item' => $item, 'isActive' => $isActive])
@elseif ($hasChildren)
    @include('components.navigation.dropdown-item', ['item' => $item, 'isActive' => $isActive])
@else
    <li class="nav-item {{ $isActive ? 'active' : '' }}">
        <a href="{{ $item->item_url }}" class="nav-link">
            <span>{{ $item->item_name }}</span>
        </a>
    </li>
@endif
