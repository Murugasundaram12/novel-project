@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-4xl p-4 md:p-6 2xl:p-10">
    <!-- Header -->
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-xl md:text-2xl font-bold text-gray-900 dark:text-white">
                Add New User
            </h2>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Create a new user account with role and initial status</p>
        </div>
        <div>
            <a href="{{ route('admin.users.index') }}"
                class="inline-flex items-center gap-1.5 rounded-lg border border-gray-300 bg-white px-3.5 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700 transition shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                All Users
            </a>
        </div>
    </div>

    <!-- Error Alerts -->
    @if ($errors->any())
        <div class="mb-6 rounded-lg bg-red-50 border border-red-200 p-4 text-sm text-red-800 dark:bg-red-950/40 dark:border-red-800 dark:text-red-300 shadow-sm">
            <div class="font-semibold mb-1 flex items-center gap-2">
                <svg class="w-5 h-5 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                   :
            </div>
            <ul class="list-disc list-inside mt-1 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-theme-sm dark:border-gray-800 dark:bg-gray-900">
        <form action="{{ route('admin.users.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="space-y-4">
                <!-- Username -->
                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-gray-700 dark:text-gray-300">
                        Username <span class="text-red-500">*</span>
                    </label>
                    <x-field-error field="username" />
                    <input type="text" name="username" value="{{ old('username') }}" required
                        class="h-10 w-full rounded border border-gray-300 bg-white px-3 text-sm text-gray-800 focus:border-[#5b52a3] focus:ring-1 focus:ring-[#5b52a3] focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                        placeholder="e.g. suja_author">
                </div>

                <!-- Email -->
                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-gray-700 dark:text-gray-300">
                        Email Address <span class="text-red-500">*</span>
                    </label>
                    <x-field-error field="email" />
                    <input type="email" name="email" value="{{ old('email') }}" required
                        class="h-10 w-full rounded border border-gray-300 bg-white px-3 text-sm text-gray-800 focus:border-[#5b52a3] focus:ring-1 focus:ring-[#5b52a3] focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                        placeholder="user@example.com">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Phone Number -->
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold text-gray-700 dark:text-gray-300">
                            Phone Number
                        </label>
                        <x-field-error field="phone" />
                        <input type="text" name="phone" value="{{ old('phone') }}" maxlength="30"
                            class="h-10 w-full rounded border border-gray-300 bg-white px-3 text-sm text-gray-800 focus:border-[#5b52a3] focus:ring-1 focus:ring-[#5b52a3] focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                            placeholder="+91 98765 43210">
                    </div>

                    <!-- Profile Photo -->
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold text-gray-700 dark:text-gray-300">
                            Profile Photo
                        </label>
                        <x-field-error field="avatar" />
                        <input type="file" name="avatar" accept="image/*"
                            class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-[#5b52a3]/10 file:text-[#5b52a3]">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Role -->
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold text-gray-700 dark:text-gray-300">
                            Role <span class="text-red-500">*</span>
                        </label>
                        <x-field-error field="role" />
                        <select name="role" required
                            class="h-10 w-full rounded border border-gray-300 bg-white px-3 text-sm text-gray-800 focus:border-[#5b52a3] focus:ring-1 focus:ring-[#5b52a3] focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                            @if (auth()->user()->role === 'admin')
                                <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin (Super Administrator)</option>
                            @endif
                            <option value="moderator" {{ old('role') === 'moderator' ? 'selected' : '' }}>Moderator (Content Manager)</option>
                            <option value="author" {{ old('role', 'author') === 'author' ? 'selected' : '' }}>Author (Content Creator)</option>
                            <option value="user" {{ old('role') === 'user' ? 'selected' : '' }}>User (Frontend Reader)</option>
                        </select>
                    </div>

                    <!-- Status -->
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold text-gray-700 dark:text-gray-300">
                            Status <span class="text-red-500">*</span>
                        </label>
                        <x-field-error field="status" />
                        <select name="status" required
                            class="h-10 w-full rounded border border-gray-300 bg-white px-3 text-sm text-gray-800 focus:border-[#5b52a3] focus:ring-1 focus:ring-[#5b52a3] focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                            <option value="1" {{ old('status', '1') === '1' ? 'selected' : '' }}>Active </option>
                            <option value="0" {{ old('status') === '0' ? 'selected' : '' }}>Banned </option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Password -->
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold text-gray-700 dark:text-gray-300">
                            Password <span class="text-red-500">*</span>
                        </label>
                        <x-field-error field="password" />
                        <input type="password" name="password" required minlength="6"
                            class="h-10 w-full rounded border border-gray-300 bg-white px-3 text-sm text-gray-800 focus:border-[#5b52a3] focus:ring-1 focus:ring-[#5b52a3] focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                            placeholder="Min 6 characters">
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold text-gray-700 dark:text-gray-300">
                            Confirm Password <span class="text-red-500">*</span>
                        </label>
                        <x-field-error field="password_confirmation" />
                        <input type="password" name="password_confirmation" required minlength="6"
                            class="h-10 w-full rounded border border-gray-300 bg-white px-3 text-sm text-gray-800 focus:border-[#5b52a3] focus:ring-1 focus:ring-[#5b52a3] focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                            placeholder="Re-enter password">
                    </div>
                </div>

                <div class="pt-4 flex items-center justify-end gap-3 border-t border-gray-100 dark:border-gray-800 mt-6">
                    <a href="{{ route('admin.users.index') }}"
                        class="px-5 py-2.5 rounded-lg border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800 transition">
                        Cancel
                    </a>
                    <button type="submit"
                        class="px-6 py-2.5 rounded-lg bg-[#5b52a3] hover:bg-[#4b438b] text-sm font-semibold text-white shadow-theme-xs transition cursor-pointer">
                        Save User
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

