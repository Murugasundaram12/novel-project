@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-4xl p-4 md:p-6 2xl:p-10">
    <div class="mb-6 flex items-center justify-between">
        <h2 class="text-title-md2 font-bold text-gray-900 dark:text-white">Edit Competition</h2>
        <a href="{{ route('admin.competitions.index') }}" class="text-sm text-gray-600 hover:underline dark:text-gray-300">← Back to Competitions</a>
    </div>

    @if ($errors->any())
        <div class="mb-5 rounded-xl bg-red-50 border border-red-200 p-4 text-sm text-red-700">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.competitions.update', $competition) }}" method="POST" enctype="multipart/form-data" class="space-y-5 rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Title *</label>
                <x-field-error field="title" />
                <input type="text" name="title" value="{{ old('title', $competition->title) }}" required class="w-full rounded-lg border border-gray-300 px-3.5 py-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
            </div>
            <div>
                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Badge / Tagline</label>
                <input type="text" name="badge_text" value="{{ old('badge_text', $competition->badge_text) }}" class="w-full rounded-lg border border-gray-300 px-3.5 py-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
            </div>
            <div>
                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Category <span class="text-red-500">*</span></label>
                <x-field-error field="category_id" />
                <select name="category_id" required class="w-full rounded-lg border border-gray-300 px-3.5 py-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                    <option value="">-- Select Category --</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(old('category_id', $competition->category_id) == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Prize Pool</label>
                <input type="text" name="prize_pool" value="{{ old('prize_pool', $competition->prize_pool) }}" class="w-full rounded-lg border border-gray-300 px-3.5 py-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
            </div>
            <div>
                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Start Date</label>
                <x-field-error field="start_date" />
                <input type="date" name="start_date" value="{{ old('start_date', optional($competition->start_date)->format('Y-m-d')) }}" class="w-full rounded-lg border border-gray-300 px-3.5 py-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
            </div>
            <div>
                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">End Date</label>
                <x-field-error field="end_date" />
                <input type="date" name="end_date" value="{{ old('end_date', optional($competition->end_date)->format('Y-m-d')) }}" class="w-full rounded-lg border border-gray-300 px-3.5 py-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
            </div>
            <div>
                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Status *</label>
                <select name="status" class="w-full rounded-lg border border-gray-300 px-3.5 py-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                    @foreach (['live' => 'Live', 'upcoming' => 'Upcoming', 'closed' => 'Closed', 'completed' => 'Completed'] as $val => $lbl)
                        <option value="{{ $val }}" @selected(old('status', $competition->status) === $val)>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Replace Cover Image</label>
                <x-field-error field="cover_image" />
                <input type="file" name="cover_image" accept="image/*" class="w-full text-sm text-gray-600 dark:text-gray-300">
            </div>
        </div>

        <div>
            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Description</label>
            <textarea name="description" rows="3" class="w-full rounded-lg border border-gray-300 px-3.5 py-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">{{ old('description', $competition->description) }}</textarea>
        </div>

        <div>
            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Rules &amp; Guidelines</label>
            <textarea name="rules" rows="5" class="w-full rounded-lg border border-gray-300 px-3.5 py-2 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">{{ old('rules', $competition->rules) }}</textarea>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-600">
                Update Competition
            </button>
        </div>
    </form>
</div>
@endsection
