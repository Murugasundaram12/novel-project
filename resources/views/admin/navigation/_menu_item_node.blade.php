@php
    $hasChildren = isset($item->children) && $item->children->count() > 0;
    $type = $item->item_type ?? 'link';
    $isSub = ($level ?? 0) > 0;

    // Badges config
    $badgeStyles = [
        'category' => 'bg-blue-50 text-blue-700 border-blue-200 dark:bg-blue-950/40 dark:text-blue-300 dark:border-blue-800',
        'subcategory' => 'bg-indigo-50 text-indigo-700 border-indigo-200 dark:bg-indigo-950/40 dark:text-indigo-300 dark:border-indigo-800',
        'page' => 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/40 dark:text-emerald-300 dark:border-emerald-800',
        'link' => 'bg-purple-50 text-purple-700 border-purple-200 dark:bg-purple-950/40 dark:text-purple-300 dark:border-purple-800',
    ];
    $badgeClass = $badgeStyles[$type] ?? 'bg-gray-100 text-gray-700 border-gray-200';
@endphp

<div class="menu-node-item rounded-lg border border-gray-200 dark:border-gray-700/80 bg-white dark:bg-gray-800/90 shadow-2xs transition-all {{ $item->item_visibility ? '' : 'opacity-60' }}"
    data-id="{{ $item->item_id }}"
    data-type="{{ $type }}"
    data-order="{{ $item->item_order }}"
    style="{{ $isSub ? 'margin-left: 1.5rem;' : '' }}">

    <!-- Item Header / Row -->
    <div class="p-3 flex items-center justify-between gap-3">
        <div class="flex items-center gap-3 min-w-0">
            <!-- Drag Handle -->
            <button type="button" class="drag-handle cursor-grab active:cursor-grabbing text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 p-1 rounded hover:bg-gray-100 dark:hover:bg-gray-700" title="Drag to reorder">
                <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <circle cx="9" cy="5" r="1.2" fill="currentColor"></circle>
                    <circle cx="9" cy="12" r="1.2" fill="currentColor"></circle>
                    <circle cx="9" cy="19" r="1.2" fill="currentColor"></circle>
                    <circle cx="15" cy="5" r="1.2" fill="currentColor"></circle>
                    <circle cx="15" cy="12" r="1.2" fill="currentColor"></circle>
                    <circle cx="15" cy="19" r="1.2" fill="currentColor"></circle>
                </svg>
            </button>

            <!-- Type Badge -->
            <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold border uppercase tracking-wide shrink-0 {{ $badgeClass }}">
                {{ $type }}
            </span>

            <!-- Title & URL -->
            <div class="truncate">
                <span class="font-semibold text-gray-900 dark:text-white text-xs sm:text-sm block truncate">
                    {{ $item->item_name }}
                </span>
                <span class="text-[11px] text-gray-400 block truncate">
                    {{ $item->item_url }}
                </span>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center gap-1.5 shrink-0">
            <!-- Visibility Toggle -->
            <button type="button"
                onclick="toggleItemVisibility('{{ $type }}', {{ $item->item_id }})"
                class="btn-toggle-vis p-1.5 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition {{ $item->item_visibility ? 'text-emerald-500' : 'text-gray-400' }}"
                title="{{ $item->item_visibility ? 'Visible on menu (Click to hide)' : 'Hidden (Click to show)' }}">
                @if ($item->item_visibility)
                    <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                @else
                    <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"></path></svg>
                @endif
            </button>

            <!-- Edit Button -->
            <button type="button"
                onclick="openEditModal('{{ $type }}', {{ $item->item_id }})"
                class="p-1.5 rounded-lg text-brand-500 hover:bg-brand-50 dark:hover:bg-brand-950/40 transition"
                title="Edit item">
                <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
            </button>

            <!-- Delete Button -->
            <button type="button"
                onclick="deleteNavigationItem('{{ $type }}', {{ $item->item_id }}, '{{ addslashes($item->item_name) }}')"
                class="p-1.5 rounded-lg text-red-500 hover:bg-red-50 dark:hover:bg-red-950/40 transition cursor-pointer"
                title="Delete from menu">
                <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
            </button>
        </div>
    </div>

    <!-- Sub-items Nested Container -->
    <div class="sub-nodes-wrap pl-3 pr-2 pb-2">
        <div class="sortable-sub-list flex flex-col gap-2 min-h-[4px]">
            @if ($hasChildren)
                @foreach ($item->children as $child)
                    @include('admin.navigation._menu_item_node', ['item' => $child, 'level' => ($level ?? 0) + 1])
                @endforeach
            @endif
        </div>
    </div>
</div>

