@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-(--breakpoint-2xl) p-4 md:p-6 2xl:p-10">
    <!-- Breadcrumb & Header -->
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-title-md2 font-bold text-gray-900 dark:text-white">
                Categories
            </h2>

        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.categories.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-brand-500 px-5 py-2.5 text-center text-sm font-medium text-white shadow-theme-xs hover:bg-brand-600 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Add Category
            </a>
        </div>
    </div>

    <!-- Flash Alerts -->
    @if (session('success'))
        <div class="mb-4 rounded-lg bg-emerald-50 border border-emerald-200 p-4 text-sm text-emerald-800 dark:bg-emerald-950/40 dark:border-emerald-800 dark:text-emerald-300 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if (session('error'))
        <div class="mb-4 rounded-lg bg-red-50 border border-red-200 p-4 text-sm text-red-800 dark:bg-red-950/40 dark:border-red-800 dark:text-red-300 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span>{{ session('error') }}</span>
            </div>
        </div>
    @endif

    <!-- Categories Card -->
    <div class="rounded-2xl border border-gray-200 bg-white shadow-theme-sm dark:border-gray-800 dark:bg-gray-900 overflow-hidden">
        <div class="p-4 sm:p-6 border-b border-gray-200 dark:border-gray-800">
            <div class="mb-4">
                <h3 class="text-base font-semibold text-gray-800 dark:text-white/90">
                    Categories List
                </h3>
            </div>

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:gap-6">
                    <label class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-300">
                        Show
                        <select data-table-page-size
                            class="h-10 rounded-lg border border-gray-300 bg-white px-3 text-sm text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                            <option value="15" selected>15</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                        entries
                    </label>

                    <label class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-300">
                        Language
                        <select data-table-language
                            class="h-10 rounded-lg border border-gray-300 bg-white px-3 text-sm text-gray-800 focus:border-brand-500 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                            <option value="all">All</option>
                            <option value="1">Tamil</option>
                            <option value="2">English</option>
                        </select>
                    </label>
                </div>

                <label class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-300">
                    Search
                    <input type="search" data-table-search placeholder="Search categories..."
                        class="h-10 w-full rounded-lg border border-gray-300 bg-white px-3 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-hidden sm:w-56 dark:border-gray-700 dark:bg-gray-900 dark:text-white" />
                </label>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[800px] text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 bg-gray-50/50 dark:border-gray-800 dark:bg-gray-800/40 text-xs uppercase font-semibold text-gray-500 dark:text-gray-400">
                        <th scope="col" aria-sort="none" class="px-5 py-3.5 text-left">
                            <button type="button" data-table-sort="0" class="inline-flex items-center gap-1.5 hover:text-gray-800 dark:hover:text-white">ID <span aria-hidden="true">↕</span></button>
                        </th>
                        <th scope="col" aria-sort="none" class="px-5 py-3.5 text-left">
                            <button type="button" data-table-sort="1" class="inline-flex items-center gap-1.5 hover:text-gray-800 dark:hover:text-white">Category Name <span aria-hidden="true">↕</span></button>
                        </th>
                        <th scope="col" aria-sort="none" class="px-5 py-3.5 text-left">
                            <button type="button" data-table-sort="2" class="inline-flex items-center gap-1.5 hover:text-gray-800 dark:hover:text-white">Language <span aria-hidden="true">↕</span></button>
                        </th>
                        <th scope="col" aria-sort="none" class="px-5 py-3.5 text-left">
                            <button type="button" data-table-sort="3" class="inline-flex items-center gap-1.5 hover:text-gray-800 dark:hover:text-white">Order <span aria-hidden="true">↕</span></button>
                        </th>
                        <th scope="col" aria-sort="none" class="px-5 py-3.5 text-left">
                            <button type="button" data-table-sort="4" class="inline-flex items-center gap-1.5 hover:text-gray-800 dark:hover:text-white">Color <span aria-hidden="true">↕</span></button>
                        </th>
                        <th scope="col" class="px-5 py-3.5 text-right">Options</th>
                    </tr>
                </thead>
                <tbody data-table-body class="divide-y divide-gray-200 dark:divide-gray-800 text-sm">
                    @forelse ($categories as $cat)
                        <tr data-table-row data-language="{{ $cat->lang_id }}" class="hover:bg-gray-50/60 dark:hover:bg-gray-800/50 transition">
                            <!-- 1. ID -->
                            <td class="px-5 py-4 font-mono font-bold text-gray-700 dark:text-gray-300">
                                #{{ $cat->id }}
                            </td>

                            <!-- 2. Category Name -->
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-2.5">

                                    <div>
                                        <span class="font-semibold text-gray-900 dark:text-white block">{{ $cat->name }}</span>

                                    </div>
                                </div>
                            </td>

                            <!-- 3. Language -->
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium {{ $cat->lang_id == 1 ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950/40 dark:text-indigo-300' : 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300' }}">
                                    {{ $cat->lang_id == 1 ? 'Tamil' : 'English' }}
                                </span>
                            </td>

                            <!-- 4. Order -->
                            <td class="px-5 py-4 font-mono font-semibold text-gray-700 dark:text-gray-300">
                                {{ $cat->category_order }}
                            </td>

                            <!-- 5. Color -->
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-mono font-medium"
                                      style="background-color: {{ $cat->color ?? '#6366f1' }}15; color: {{ $cat->color ?? '#6366f1' }}; border: 1px solid {{ $cat->color ?? '#6366f1' }}30;">
                                    <span class="w-2.5 h-2.5 rounded-full" style="background-color: {{ $cat->color ?? '#6366f1' }};"></span>
                                    {{ $cat->color ?? '#6366f1' }}
                                </span>
                            </td>

                            <!-- 6. Options -->
                            <td class="px-5 py-4 text-right">
                                <details class="relative inline-block text-left">
                                    <summary class="inline-flex cursor-pointer list-none items-center gap-2 rounded-lg bg-brand-500 px-3 py-2 text-xs font-medium text-white hover:bg-brand-600">
                                        Select an option
                                        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 9 6 6 6-6"></path></svg>
                                    </summary>
                                    <div class="absolute right-0 z-10 mt-2 w-36 rounded-lg border border-gray-200 bg-white p-1 shadow-theme-lg dark:border-gray-700 dark:bg-gray-800">
                                    <a href="{{ route('admin.categories.edit', $cat->id) }}"
                                        class="block rounded-md px-3 py-2 text-left text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-700">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.categories.destroy', $cat->id) }}" onsubmit="return confirm('Are you sure you want to delete this category?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-full rounded-md px-3 py-2 text-left text-sm text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-950/40">
                                            Delete
                                        </button>
                                    </form>
                                    </div>
                                </details>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                                No categories found. <a href="{{ route('admin.categories.create') }}" class="text-brand-500 hover:underline">Add a category</a>.
                            </td>
                        </tr>
                    @endforelse
                    <tr data-table-no-results hidden>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">No matching categories found.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="flex flex-col gap-3 border-t border-gray-200 px-4 py-4 text-sm text-gray-600 dark:border-gray-800 dark:text-gray-400 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <p data-table-summary aria-live="polite"></p>
            <nav data-table-pagination aria-label="Category table pages" class="flex items-center gap-2"></nav>
        </div>
    </div>
</div>

@push('scripts')
<script>
    (() => {
        const table = document.querySelector('[data-table-body]');
        if (!table) return;

        const rows = Array.from(table.querySelectorAll('[data-table-row]'));
        const searchInput = document.querySelector('[data-table-search]');
        const languageSelect = document.querySelector('[data-table-language]');
        const pageSizeSelect = document.querySelector('[data-table-page-size]');
        const summary = document.querySelector('[data-table-summary]');
        const pagination = document.querySelector('[data-table-pagination]');
        const noResults = table.querySelector('[data-table-no-results]');
        const sortButtons = document.querySelectorAll('[data-table-sort]');
        let currentPage = 1;
        let sortColumn = -1;
        let sortDirection = 1;

        const render = () => {
            const query = searchInput.value.trim().toLocaleLowerCase();
            const language = languageSelect.value;
            const matchingRows = rows.filter((row) => {
                const matchesLanguage = language === 'all' || row.dataset.language === language;
                const matchesSearch = row.textContent.toLocaleLowerCase().includes(query);
                return matchesLanguage && matchesSearch;
            });
            const pageSize = Number(pageSizeSelect.value);
            const pageCount = Math.ceil(matchingRows.length / pageSize);
            currentPage = Math.min(currentPage, Math.max(pageCount, 1));
            const start = (currentPage - 1) * pageSize;
            const visibleRows = new Set(matchingRows.slice(start, start + pageSize));

            rows.forEach((row) => {
                row.hidden = !visibleRows.has(row);
            });
            noResults.hidden = matchingRows.length > 0 || rows.length === 0;

            const shownStart = matchingRows.length === 0 ? 0 : start + 1;
            const shownEnd = Math.min(start + pageSize, matchingRows.length);
            summary.textContent = `Showing ${shownStart} to ${shownEnd} of ${matchingRows.length} entries`;
            pagination.replaceChildren();

            const addPageButton = (label, page, disabled, current = false) => {
                const button = document.createElement('button');
                button.type = 'button';
                button.textContent = label;
                button.disabled = disabled;
                button.setAttribute('aria-label', label === 'Previous' || label === 'Next' ? label + ' page' : 'Page ' + label);
                if (current) button.setAttribute('aria-current', 'page');
                button.className = `rounded-lg border px-3 py-2 text-sm transition ${current ? 'border-brand-500 bg-brand-500 text-white' : 'border-gray-300 bg-white text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:hover:bg-gray-800'}`;
                button.addEventListener('click', () => {
                    currentPage = page;
                    render();
                });
                pagination.append(button);
            };

            addPageButton('Previous', Math.max(currentPage - 1, 1), currentPage <= 1);
            for (let page = 1; page <= pageCount; page += 1) {
                addPageButton(String(page), page, false, page === currentPage);
            }
            addPageButton('Next', Math.min(currentPage + 1, pageCount), currentPage >= pageCount || pageCount === 0);
        };

        searchInput.addEventListener('input', () => {
            currentPage = 1;
            render();
        });
        languageSelect.addEventListener('change', () => {
            currentPage = 1;
            render();
        });
        pageSizeSelect.addEventListener('change', () => {
            currentPage = 1;
            render();
        });

        sortButtons.forEach((button) => {
            button.addEventListener('click', () => {
                const column = Number(button.dataset.tableSort);
                sortDirection = sortColumn === column ? -sortDirection : 1;
                sortColumn = column;
                rows.sort((a, b) => {
                    const left = a.cells[column].textContent.trim();
                    const right = b.cells[column].textContent.trim();
                    const comparison = column === 0 || column === 3
                        ? Number(left.replace(/\D/g, '')) - Number(right.replace(/\D/g, ''))
                        : left.localeCompare(right, undefined, { numeric: true, sensitivity: 'base' });
                    return comparison * sortDirection;
                });
                rows.forEach((row) => table.insertBefore(row, noResults));
                sortButtons.forEach((sortButton) => {
                    sortButton.closest('th').setAttribute('aria-sort', sortButton === button
                        ? (sortDirection === 1 ? 'ascending' : 'descending')
                        : 'none');
                });
                currentPage = 1;
                render();
            });
        });

        render();
    })();
</script>
@endpush
@endsection
