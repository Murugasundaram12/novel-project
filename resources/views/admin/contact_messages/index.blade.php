@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-7xl p-4 md:p-6 2xl:p-10">
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-title-md2 font-bold text-gray-900 dark:text-white">
                Contact Messages
                @if (($unreadCount ?? 0) > 0)
                    <span class="ml-2 inline-flex rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-800">
                        {{ $unreadCount }} Unread
                    </span>
                @endif
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Review and manage reader inquiries submitted via the contact form.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-5 rounded-xl bg-emerald-50 border border-emerald-200 p-4 text-sm text-emerald-800 dark:bg-emerald-950/40 dark:border-emerald-800 dark:text-emerald-300">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-5 rounded-xl bg-rose-50 border border-rose-200 p-4 text-sm text-rose-800 dark:bg-rose-950/40 dark:border-rose-800 dark:text-rose-300">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-5 rounded-xl bg-rose-50 border border-rose-200 p-4 text-sm text-rose-800 dark:bg-rose-950/40 dark:border-rose-800 dark:text-rose-300">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-wrap gap-2">
            @foreach (['all' => 'All', 'unread' => 'Unread', 'read' => 'Read'] as $key => $label)
                <a href="{{ route('admin.contact-messages.index', array_filter(['status' => $key, 'q' => $search])) }}"
                   class="rounded-lg px-3.5 py-1.5 text-sm font-medium {{ $status === $key ? 'bg-brand-500 text-white' : 'bg-white text-gray-700 border border-gray-200 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <form action="{{ route('admin.contact-messages.index') }}" method="GET" class="flex items-center gap-2">
            <input type="hidden" name="status" value="{{ $status }}">
            <input type="text" name="q" value="{{ $search }}" placeholder="Search name, email, subject..."
                   class="rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
            <button type="submit" class="rounded-lg bg-brand-500 px-3.5 py-1.5 text-sm font-medium text-white hover:bg-brand-600">Search</button>
        </form>
    </div>

    <form id="bulk-delete-form" action="{{ route('admin.contact-messages.bulk_delete') }}" method="POST" onsubmit="return confirm('Delete selected contact messages?');">
        @csrf
        <div class="mb-3 flex items-center justify-between">
            <button type="submit" class="rounded-lg bg-rose-600 px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-rose-700">
                Delete Selected
            </button>
        </div>
    </form>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800 text-sm">
                <thead class="bg-gray-50 dark:bg-gray-800/60 text-left text-xs font-semibold uppercase text-gray-500 dark:text-gray-400">
                    <tr>
                        <th class="px-4 py-3 w-10">
                            <input type="checkbox" onclick="document.querySelectorAll('.contact-msg-checkbox').forEach(cb => cb.checked = this.checked);" aria-label="Select all">
                        </th>
                        <th class="px-4 py-3">Sender</th>
                        <th class="px-4 py-3">Subject &amp; Message</th>
                        <th class="px-4 py-3">Date</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @forelse ($messages as $item)
                        <tr class="{{ !$item->is_read ? 'bg-amber-50/40 dark:bg-amber-950/10' : '' }}">
                            <td class="px-4 py-3">
                                <input type="checkbox" form="bulk-delete-form" name="ids[]" value="{{ $item->id }}" class="contact-msg-checkbox">
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-gray-900 dark:text-white">{{ $item->name }}</div>
                                <div class="text-xs text-gray-500">{{ $item->email }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-medium text-gray-900 dark:text-white">{{ $item->subject ?: '(No Subject)' }}</div>
                                <div class="text-xs text-gray-600 dark:text-gray-300 mt-0.5 break-words">{{ \Illuminate\Support\Str::limit($item->message, 120) }}</div>
                            </td>
                            <td class="px-4 py-3 text-xs text-gray-500 whitespace-nowrap">
                                {{ $item->created_at?->format('d M Y, H:i') }}
                            </td>
                            <td class="px-4 py-3">
                                @if ($item->is_read)
                                    <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">Read</span>
                                @else
                                    <span class="inline-flex rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-800">Unread</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                                @if ($item->is_read)
                                    <form action="{{ route('admin.contact-messages.unread', $item) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="text-amber-600 hover:underline">Mark Unread</button>
                                    </form>
                                @else
                                    <form action="{{ route('admin.contact-messages.read', $item) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="text-emerald-600 hover:underline">Mark Read</button>
                                    </form>
                                @endif

                                <form action="{{ route('admin.contact-messages.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Delete this contact message?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-500">No contact messages found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $messages->links() }}</div>
</div>
@endsection
