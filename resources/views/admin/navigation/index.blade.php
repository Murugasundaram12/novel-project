@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-7xl p-4 md:p-6 2xl:p-10">
    @if ($errors->any())
        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800 dark:border-red-800 dark:bg-red-950/40 dark:text-red-300">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <!-- Header -->
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center gap-2">
                <svg class="size-6 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <polygon points="3 11 22 2 13 21 11 13 3 11" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></polygon>
                </svg>
                Navigation Management
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Manage website header navigation menu items, hierarchical order, and dropdown settings dynamically.
            </p>
        </div>

        <!-- Top Right Controls: Language Selector & Home Menu Toggle -->
        <div class="flex flex-wrap items-center gap-4">
            <!-- Language Filter -->
            <div class="flex items-center gap-2">
                <label for="lang-select" class="text-xs font-semibold text-gray-700 dark:text-gray-300">Language:</label>
                <select id="lang-select" onchange="window.location.href='{{ route('admin.navigation') }}?lang=' + this.value"
                    class="h-9 rounded-lg border border-gray-300 bg-white px-3 text-xs font-medium text-gray-700 shadow-xs focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200">
                    @foreach ($languages as $id => $lang)
                        <option value="{{ $id }}" {{ $langId == $id ? 'selected' : '' }}>
                            {{ $lang['name'] }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Home Menu Quick Toggle -->
            <div class="flex items-center gap-3 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg px-3.5 py-1.5 shadow-xs">
                <span class="text-xs font-semibold text-gray-700 dark:text-gray-300 flex items-center gap-1.5">
                    <svg class="size-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    Home Link:
                </span>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" id="toggle-home-checkbox" class="sr-only peer"
                        {{ ($settings->show_home_link ?? 1) ? 'checked' : '' }}
                        onchange="toggleHomeMenu(this.checked)">
                    <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-brand-500"></div>
                </label>
            </div>
        </div>
    </div>

    <!-- Flash Alerts -->
    @if (session('success'))
        <div class="mb-6 rounded-xl bg-emerald-50 border border-emerald-200 p-4 text-sm text-emerald-800 dark:bg-emerald-950/40 dark:border-emerald-800 dark:text-emerald-300 flex items-center gap-3 shadow-xs">
            <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if (session('error'))
        <div class="mb-6 rounded-xl bg-red-50 border border-red-200 p-4 text-sm text-red-800 dark:bg-red-950/40 dark:border-red-800 dark:text-red-300 flex items-center gap-3 shadow-xs">
            <svg class="w-5 h-5 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Main Two-Column Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- LEFT COLUMN: Navigation Hierarchy Tree (8 Cols) -->
        <div class="lg:col-span-8 flex flex-col gap-4">
            <div class="rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-800 shadow-xs overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100 dark:border-gray-700/60 bg-gray-50/50 dark:bg-gray-750 flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-gray-900 dark:text-white text-base flex items-center gap-2">
                            <span>Navigation Tree</span>
                            <span class="text-xs font-normal text-gray-500 dark:text-gray-400">({{ $menuTree->count() }} top items)</span>
                        </h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                            Drag and drop items to reorder or nest them under another parent menu.
                        </p>
                    </div>

                    <button type="button" onclick="saveSortingOrder()" id="btn-save-order"
                        class="hidden inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-white bg-brand-500 hover:bg-brand-600 rounded-lg shadow-xs transition">
                        <svg class="size-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Save Order
                    </button>
                </div>

                <div class="p-5">
                    @if ($menuTree->isEmpty())
                        <div class="text-center py-12 text-gray-400">
                            <svg class="size-12 mx-auto mb-3 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path></svg>
                            <p class="font-medium text-sm">No navigation items found for this language.</p>
                            <p class="text-xs text-gray-400 mt-1">Use the "Add Link" form on the right or seed categories to populate menu.</p>
                        </div>
                    @else
                        <!-- Sortable Menu Tree Root -->
                        <div id="navigation-sortable-root" class="sortable-menu-list flex flex-col gap-2.5">
                            @foreach ($menuTree as $item)
                                @include('admin.navigation._menu_item_node', ['item' => $item, 'level' => 0])
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Footer Tip -->
                <div class="px-5 py-3 bg-gray-50 dark:bg-gray-750/50 border-t border-gray-100 dark:border-gray-700/60 text-xs text-gray-500 flex items-center justify-between">
                    <span>💡 <strong>Tip:</strong> Drag the grip icon to reorder. Nest up to 2 levels.</span>
                    <span id="sort-status-text" class="text-xs text-emerald-600 dark:text-emerald-400 font-medium"></span>
                </div>
            </div>
        </div>

        <!-- RIGHT COLUMN: Add Link & Settings Forms (4 Cols) -->
        <div class="lg:col-span-4 flex flex-col gap-6">

            <!-- Card 1: Add Menu Link Form -->
            <div class="rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-800 shadow-xs p-5">
                <div class="flex items-center gap-2 mb-4 pb-3 border-b border-gray-100 dark:border-gray-700/60">
                    <div class="size-8 rounded-lg bg-brand-50 dark:bg-brand-950/40 text-brand-600 dark:text-brand-400 flex items-center justify-center font-bold">
                        +
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900 dark:text-white text-sm">Add Menu Link</h4>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Add custom link or external URL</p>
                    </div>
                </div>

                <form id="add-link-form" onsubmit="submitAddLinkForm(event)" class="space-y-4">
                    @csrf
                    <input type="hidden" name="lang_id" value="{{ $langId }}">

                    <!-- Title -->
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">
                            Title <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="title" id="link_title" required maxlength="500"
                            placeholder="e.g. Writers Community"
                            class="w-full h-9 rounded-lg border border-gray-300 bg-white px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white shadow-2xs">
                    </div>

                    <!-- Link URL -->
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">
                            Link URL
                        </label>
                        <input type="text" name="link" id="link_url" maxlength="1000"
                            placeholder="e.g. /authors or https://..."
                            class="w-full h-9 rounded-lg border border-gray-300 bg-white px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white shadow-2xs">
                        <span class="text-[11px] text-gray-400 mt-0.5 block">Leave '#' or blank for dropdown header.</span>
                    </div>

                    <!-- Parent Menu -->
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">
                            Parent Menu
                        </label>
                        <select name="parent_id" id="link_parent_id"
                            class="w-full h-9 rounded-lg border border-gray-300 bg-white px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white shadow-2xs">
                            <option value="0">None (Top Level Menu)</option>
                            @foreach ($parentMenus as $pItem)
                                <option value="{{ $pItem->item_id }}">
                                    {{ $pItem->item_name }} ({{ ucfirst($pItem->item_type) }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Order & Visibility Grid -->
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">
                                Order
                            </label>
                            <input type="number" name="page_order" id="link_order" value="1" min="1"
                                class="w-full h-9 rounded-lg border border-gray-300 bg-white px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white shadow-2xs">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">
                                Show on Menu
                            </label>
                            <div class="flex items-center gap-3 h-9">
                                <label class="inline-flex items-center gap-1.5 text-xs text-gray-700 dark:text-gray-300 cursor-pointer">
                                    <input type="radio" name="visibility" value="1" checked class="text-brand-500 focus:ring-brand-500">
                                    Yes
                                </label>
                                <label class="inline-flex items-center gap-1.5 text-xs text-gray-700 dark:text-gray-300 cursor-pointer">
                                    <input type="radio" name="visibility" value="0" class="text-brand-500 focus:ring-brand-500">
                                    No
                                </label>
                            </div>
                        </div>
                    </div>

                    <button type="submit" id="btn-add-link"
                        class="w-full py-2.5 px-4 rounded-lg bg-brand-500 hover:bg-brand-600 text-white font-semibold text-xs shadow-xs transition flex items-center justify-center gap-2 cursor-pointer">
                        <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        <span>Add Menu Link</span>
                    </button>
                </form>
            </div>

            <!-- Card 2: Menu Limit Settings Form -->
            <div class="rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-800 shadow-xs p-5">
                <div class="flex items-center gap-2 mb-4 pb-3 border-b border-gray-100 dark:border-gray-700/60">
                    <div class="size-8 rounded-lg bg-amber-50 dark:bg-amber-950/40 text-amber-600 dark:text-amber-400 flex items-center justify-center">
                        <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="1"></circle><circle cx="19" cy="12" r="1"></circle><circle cx="5" cy="12" r="1"></circle></svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900 dark:text-white text-sm">Menu Limit Settings</h4>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Header visible limit & More dropdown</p>
                    </div>
                </div>

                <form id="menu-limit-form" onsubmit="submitMenuLimitForm(event)" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">
                            Maximum Visible Menu Items
                        </label>
                        <p id="menu-limit-error" class="hidden nv-field-error"></p>
                        <input type="number" name="menu_limit" id="setting_menu_limit"
                            value="{{ $settings->menu_limit ?? 8 }}" min="1" max="50" required
                            class="w-full h-9 rounded-lg border border-gray-300 bg-white px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white shadow-2xs">
                        <p class="text-[11px] text-gray-500 dark:text-gray-400 mt-2 leading-relaxed">
                            💡 If items exceed this number, remaining links will automatically group inside a <strong>More (...)</strong> dropdown on the frontend.
                        </p>
                    </div>

                    <button type="submit" id="btn-save-limit"
                        class="w-full py-2.5 px-4 rounded-lg bg-gray-800 hover:bg-gray-900 text-white font-semibold text-xs dark:bg-gray-700 dark:hover:bg-gray-600 shadow-xs transition flex items-center justify-center gap-2 cursor-pointer">
                        <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span>Save Menu Limit</span>
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>

<!-- EDIT ITEM MODAL -->
<div id="editItemModal" class="fixed inset-0 z-50 hidden bg-black/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-2xl max-w-md w-full border border-gray-200 dark:border-gray-700 overflow-hidden transform transition-all">
        <div class="px-5 py-4 border-b border-gray-100 dark:border-gray-700 flex items-center justify-between">
            <h4 class="font-bold text-gray-900 dark:text-white text-sm flex items-center gap-2">
                <svg class="size-4 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                Edit Navigation Item
            </h4>
            <button type="button" onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <form id="edit-item-form" onsubmit="submitEditItemForm(event)" class="p-5 space-y-4">
            @csrf
            <input type="hidden" id="edit_item_type" name="type">
            <input type="hidden" id="edit_item_id" name="id">

            <!-- Title -->
            <div>
                <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">
                    Title <span class="text-red-500">*</span>
                </label>
                <input type="text" name="title" id="edit_title" required maxlength="500"
                    class="w-full h-9 rounded-lg border border-gray-300 bg-white px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white shadow-2xs">
            </div>

            <!-- URL (Only for link or page) -->
            <div id="edit-link-container">
                <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">
                    Link URL
                </label>
                <input type="text" name="link" id="edit_link" maxlength="1000"
                    class="w-full h-9 rounded-lg border border-gray-300 bg-white px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white shadow-2xs">
            </div>

            <!-- Parent Menu -->
            <div>
                <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">
                    Parent Menu
                </label>
                <select name="parent_id" id="edit_parent_id"
                    class="w-full h-9 rounded-lg border border-gray-300 bg-white px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white shadow-2xs">
                    <option value="0">None (Top Level Menu)</option>
                    @foreach ($parentMenus as $pItem)
                        <option value="{{ $pItem->item_id }}">
                            {{ $pItem->item_name }} ({{ ucfirst($pItem->item_type) }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Order & Visibility Grid -->
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Order</label>
                    <input type="number" name="page_order" id="edit_order" min="1"
                        class="w-full h-9 rounded-lg border border-gray-300 bg-white px-3 text-xs text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white shadow-2xs">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Show on Menu</label>
                    <div class="flex items-center gap-3 h-9">
                        <label class="inline-flex items-center gap-1.5 text-xs text-gray-700 dark:text-gray-300 cursor-pointer">
                            <input type="radio" name="visibility" id="edit_vis_1" value="1" class="text-brand-500 focus:ring-brand-500">
                            Yes
                        </label>
                        <label class="inline-flex items-center gap-1.5 text-xs text-gray-700 dark:text-gray-300 cursor-pointer">
                            <input type="radio" name="visibility" id="edit_vis_0" value="0" class="text-brand-500 focus:ring-brand-500">
                            No
                        </label>
                    </div>
                </div>
            </div>

            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="closeEditModal()"
                    class="px-4 py-2 text-xs font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition">
                    Cancel
                </button>
                <button type="submit" id="btn-save-edit"
                    class="px-4 py-2 text-xs font-semibold text-white bg-brand-500 hover:bg-brand-600 rounded-lg shadow-xs transition">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<!-- SortableJS and SweetAlert2 CDNs -->
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    const CSRF_TOKEN = '{{ csrf_token() }}';
    const SORT_URL = '{{ route("admin.navigation.sort") }}';
    const HOME_TOGGLE_URL = '{{ route("admin.navigation.home-toggle") }}';
    const MENU_LIMIT_URL = '{{ route("admin.navigation.menu-limit") }}';
    const VISIBILITY_URL = '{{ route("admin.navigation.visibility") }}';

    const EYE_VISIBLE_SVG = '<svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>';
    const EYE_HIDDEN_SVG = '<svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"></path></svg>';

    function showNavToast(message, isError = false) {
        let container = document.getElementById('nav-toast-container');
        if (!container) {
            container = document.createElement('div');
            container.id = 'nav-toast-container';
            container.style.cssText = 'position:fixed;top:84px;right:24px;z-index:999999;display:flex;flex-direction:column;gap:8px;max-width:360px;';
            document.body.appendChild(container);
        }
        const toast = document.createElement('div');
        toast.style.cssText = isError
            ? 'background:#fef2f2;color:#991b1b;border:1px solid #fecaca;padding:12px 16px;border-radius:10px;font-size:13px;font-weight:600;box-shadow:0 10px 25px rgba(0,0,0,0.12);'
            : 'background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0;padding:12px 16px;border-radius:10px;font-size:13px;font-weight:600;box-shadow:0 10px 25px rgba(0,0,0,0.12);';
        toast.textContent = message;
        container.appendChild(toast);
        setTimeout(() => toast.remove(), 2600);
    }

    // 1. Initialize SortableJS on Root and Sub-lists
    document.addEventListener('DOMContentLoaded', function () {
        initSortableLists();
    });

    function initSortableLists() {
        const root = document.getElementById('navigation-sortable-root');
        if (root) {
            new Sortable(root, {
                group: 'nested-menu',
                animation: 200,
                fallbackOnBody: true,
                swapThreshold: 0.65,
                handle: '.drag-handle',
                ghostClass: 'sortable-ghost',
                onEnd: function () {
                    onSortOrderChange();
                }
            });
        }

        // Sub-lists
        document.querySelectorAll('.sortable-sub-list').forEach(function (subList) {
            new Sortable(subList, {
                group: 'nested-menu',
                animation: 200,
                fallbackOnBody: true,
                swapThreshold: 0.65,
                handle: '.drag-handle',
                ghostClass: 'sortable-ghost',
                onEnd: function () {
                    onSortOrderChange();
                }
            });
        });
    }

    function onSortOrderChange() {
        const btn = document.getElementById('btn-save-order');
        if (btn) {
            btn.classList.remove('hidden');
        }
        // Auto-save via AJAX immediately
        saveSortingOrder();
    }

    // 2. Extract DOM Tree & Send AJAX Sort Order
    function saveSortingOrder() {
        const root = document.getElementById('navigation-sortable-root');
        if (!root) return;

        const treeData = extractTreeData(root);
        const statusText = document.getElementById('sort-status-text');
        if (statusText) statusText.innerText = 'Saving order...';

        fetch(SORT_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': CSRF_TOKEN,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ items: treeData })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                if (statusText) {
                    statusText.innerText = '✓ Order saved';
                    setTimeout(() => { statusText.innerText = ''; }, 3000);
                }
                const btn = document.getElementById('btn-save-order');
                if (btn) btn.classList.add('hidden');
            } else {
                Swal.fire('Error', data.message || 'Failed to update order', 'error');
            }
        })
        .catch(err => {
            console.error('Sort error:', err);
            if (statusText) statusText.innerText = '✗ Save failed';
        });
    }

    function extractTreeData(container) {
        const items = [];
        const itemEls = container.querySelectorAll(':scope > .menu-node-item');

        itemEls.forEach((el, index) => {
            const id = parseInt(el.getAttribute('data-id'));
            const type = el.getAttribute('data-type');
            const subContainer = el.querySelector(':scope > .sub-nodes-wrap > .sortable-sub-list');
            let children = [];

            if (subContainer) {
                children = extractTreeData(subContainer);
            }

            items.push({
                id: id,
                type: type,
                order: index + 1,
                children: children
            });
        });

        return items;
    }

    // 3. Toggle Home Menu Link Switch (AJAX)
    function toggleHomeMenu(isChecked) {
        fetch(HOME_TOGGLE_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': CSRF_TOKEN,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ show_home_link: isChecked ? 1 : 0 })
        })
        .then(res => res.json().then(data => ({ ok: res.ok, data })))
        .then(({ ok, data }) => {
            if (ok && data.success) {
                showNavToast(isChecked ? 'Home menu link enabled.' : 'Home menu link hidden.');
            } else {
                showNavToast(data.message || 'Failed to update Home link setting.', true);
            }
        })
        .catch(() => showNavToast('Failed to update Home link setting.', true));
    }

    // 4. Submit Menu Limit Form (AJAX)
    function submitMenuLimitForm(e) {
        e.preventDefault();
        const limitVal = document.getElementById('setting_menu_limit').value;
        const btn = document.getElementById('btn-save-limit');
        const errEl = document.getElementById('menu-limit-error');
        if (errEl) {
            errEl.textContent = '';
            errEl.classList.add('hidden');
        }
        btn.disabled = true;
        btn.innerText = 'Saving...';

        fetch(MENU_LIMIT_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': CSRF_TOKEN,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ menu_limit: limitVal })
        })
        .then(res => res.json().then(data => ({ ok: res.ok, data })))
        .then(({ ok, data }) => {
            btn.disabled = false;
            btn.innerText = 'Save Menu Limit';
            if (ok && data.success) {
                showNavToast(`Menu limit updated to ${data.menu_limit} items.`);
            } else {
                const msg = (data.errors && data.errors.menu_limit && data.errors.menu_limit[0])
                    || data.message
                    || 'Failed to update menu limit.';
                if (errEl) {
                    errEl.textContent = msg;
                    errEl.classList.remove('hidden');
                }
                showNavToast(msg, true);
            }
        })
        .catch(() => {
            btn.disabled = false;
            btn.innerText = 'Save Menu Limit';
            if (errEl) {
                errEl.textContent = 'Failed to update menu limit.';
                errEl.classList.remove('hidden');
            }
            showNavToast('Failed to update menu limit.', true);
        });
    }

    // 5. Submit Add Link Form (AJAX)
    function submitAddLinkForm(e) {
        e.preventDefault();
        const form = document.getElementById('add-link-form');
        const formData = new FormData(form);
        const btn = document.getElementById('btn-add-link');
        btn.disabled = true;

        fetch('{{ route("admin.navigation.store") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN,
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(res => res.json().then(data => ({ ok: res.ok, status: res.status, data })))
        .then(({ ok, status, data }) => {
            btn.disabled = false;
            if (ok && data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Link Added!',
                    text: 'New menu item has been added to navigation.',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    window.location.reload();
                });
            } else {
                if (status === 422 && data.errors && window.NvFormValidation) {
                    window.NvFormValidation.applyServerErrors(form, data.errors);
                } else {
                    Swal.fire('Validation Error', data.message || 'Please check input fields.', 'warning');
                }
            }
        })
        .catch(err => {
            btn.disabled = false;
            Swal.fire('Error', 'Failed to add link.', 'error');
        });
    }

    // 6. Quick Toggle Visibility (AJAX)
    function toggleItemVisibility(type, id) {
        fetch(VISIBILITY_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': CSRF_TOKEN,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ type: type, id: id })
        })
        .then(res => res.json().then(data => ({ ok: res.ok, data })))
        .then(({ ok, data }) => {
            if (ok && data.success) {
                const isVisible = Number(data.visibility) === 1;
                const node = document.querySelector(`.menu-node-item[data-id="${id}"][data-type="${type}"]`);
                if (node) {
                    node.classList.remove('opacity-50');
                    node.classList.toggle('opacity-60', !isVisible);
                    const visBtn = node.querySelector('.btn-toggle-vis');
                    if (visBtn) {
                        visBtn.classList.toggle('text-emerald-500', isVisible);
                        visBtn.classList.toggle('text-gray-400', !isVisible);
                        visBtn.innerHTML = isVisible ? EYE_VISIBLE_SVG : EYE_HIDDEN_SVG;
                        visBtn.title = isVisible ? 'Visible on menu (Click to hide)' : 'Hidden (Click to show)';
                    }
                }
                showNavToast(data.message || (isVisible ? 'Item is now visible on menu.' : 'Item hidden from menu.'));
            } else {
                showNavToast(data.message || 'Could not update visibility.', true);
            }
        })
        .catch(() => showNavToast('Could not update visibility.', true));
    }

    // 7. Edit Modal Handlers
    function openEditModal(type, id) {
        const url = `{{ url('/admin/navigation') }}/${type}/${id}/edit`;

        fetch(url, {
            headers: { 'Accept': 'application/json' }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const item = data.item;
                document.getElementById('edit_item_type').value = data.type;
                document.getElementById('edit_item_id').value = item.id;
                document.getElementById('edit_title').value = item.title;
                document.getElementById('edit_order').value = item.order || 1;
                document.getElementById('edit_parent_id').value = item.parent_id || 0;

                const linkContainer = document.getElementById('edit-link-container');
                if (data.type === 'category' || data.type === 'subcategory') {
                    linkContainer.style.display = 'none';
                } else {
                    linkContainer.style.display = 'block';
                    document.getElementById('edit_link').value = item.link || '';
                }

                if (item.visibility == 1) {
                    document.getElementById('edit_vis_1').checked = true;
                } else {
                    document.getElementById('edit_vis_0').checked = true;
                }

                document.getElementById('editItemModal').classList.remove('hidden');
            }
        })
        .catch(err => Swal.fire('Error', 'Failed to load item details.', 'error'));
    }

    function closeEditModal() {
        document.getElementById('editItemModal').classList.add('hidden');
    }

    function submitEditItemForm(e) {
        e.preventDefault();
        const type = document.getElementById('edit_item_type').value;
        const id = document.getElementById('edit_item_id').value;
        const form = document.getElementById('edit-item-form');
        const formData = new FormData(form);

        fetch(`{{ url('/admin/navigation') }}/${type}/${id}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN,
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                closeEditModal();
                Swal.fire({
                    icon: 'success',
                    title: 'Updated!',
                    text: data.message,
                    timer: 1200,
                    showConfirmButton: false
                }).then(() => window.location.reload());
            } else {
                Swal.fire('Error', data.message || 'Update failed', 'error');
            }
        })
        .catch(err => Swal.fire('Error', 'Failed to update item.', 'error'));
    }

    // 8. Delete Navigation Item with SweetAlert2
    function deleteNavigationItem(type, id, itemName) {
        Swal.fire({
            title: 'Are you sure?',
            text: `Do you want to remove "${itemName}" from the navigation menu?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`{{ url('/admin/navigation') }}/${type}/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'Accept': 'application/json'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: data.message,
                            timer: 1200,
                            showConfirmButton: false
                        }).then(() => {
                            const node = document.querySelector(`.menu-node-item[data-id="${id}"][data-type="${type}"]`);
                            if (node) node.remove();
                        });
                    } else {
                        Swal.fire('Error', data.message || 'Could not delete item', 'error');
                    }
                })
                .catch(err => Swal.fire('Error', 'Failed to delete item.', 'error'));
            }
        });
    }
</script>

<style>
    .sortable-ghost {
        opacity: 0.35;
        background-color: #f3f4f6 !important;
        border: 2px dashed #8b5cf6 !important;
    }
    .sortable-sub-list:empty {
        min-height: 10px;
    }
</style>
@endsection

