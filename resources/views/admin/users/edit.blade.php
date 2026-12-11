@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-4xl p-4 md:p-6 2xl:p-10">
    <!-- Header -->
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-xl md:text-2xl font-bold text-gray-900 dark:text-white">
                Update Profile
            </h2>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Manage user account profile, author slug, bio, and social channels</p>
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
                Please correct the following errors:
            </div>
            <ul class="list-disc list-inside mt-1 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="rounded-xl border border-gray-200 bg-white p-6 md:p-8 shadow-theme-sm dark:border-gray-800 dark:bg-gray-900">
        <form action="{{ route('admin.users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="space-y-5">
                <!-- 1. Username -->
                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-gray-700 dark:text-gray-300">
                        Username <span class="text-red-500">*</span>
                    </label>
                    <x-field-error field="username" />
                    <input type="text" name="username" value="{{ old('username', $user->username) }}" required
                        placeholder="Username"
                        class="h-10 w-full rounded border border-gray-300 bg-white px-3.5 text-sm text-gray-800 focus:border-[#3b82f6] focus:ring-1 focus:ring-[#3b82f6] focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                </div>

                <!-- 2. Slug & Phone -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold text-gray-700 dark:text-gray-300">
                            Slug
                        </label>
                        <x-field-error field="slug" />
                        <input type="text" name="slug" value="{{ old('slug', $user->slug) }}"
                            placeholder="Slug"
                            class="h-10 w-full rounded border border-gray-300 bg-white px-3.5 text-sm text-gray-800 focus:border-[#3b82f6] focus:ring-1 focus:ring-[#3b82f6] focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                        <p class="text-[11px] text-gray-400 mt-1">Used in author public profile url: <code>/profile/{slug}</code></p>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold text-gray-700 dark:text-gray-300">
                            Phone Number
                        </label>
                        <x-field-error field="phone" />
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" maxlength="30"
                            placeholder="+91 98765 43210"
                            class="h-10 w-full rounded border border-gray-300 bg-white px-3.5 text-sm text-gray-800 focus:border-[#3b82f6] focus:ring-1 focus:ring-[#3b82f6] focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                    </div>
                </div>

                <!-- 3. About Me -->
                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-gray-700 dark:text-gray-300">
                        About Me
                    </label>
                    <textarea name="about_me" rows="3" placeholder="About Me"
                        class="w-full rounded border border-gray-300 bg-white p-3 text-sm text-gray-800 focus:border-[#3b82f6] focus:ring-1 focus:ring-[#3b82f6] focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white">{{ old('about_me', $user->about_me) }}</textarea>
                </div>

                <!-- 4. Social Accounts (Matching Screenshot Header) -->
                <div class="pt-2">
                    <div class="inline-block text-white text-xs font-bold px-3 py-1 rounded-sm uppercase tracking-wide mb-3"
                        style="background-color: #3b82f6 !important; color: #ffffff !important;">
                        Social Accounts
                    </div>

                    <div class="space-y-3">
                        <!-- Facebook URL -->
                        <div>
                            <x-field-error field="facebook_url" />
                            <input type="text" name="facebook_url" value="{{ old('facebook_url', $user->facebook_url) }}"
                                placeholder="Facebook URL"
                                class="h-10 w-full rounded border border-gray-300 bg-white px-3.5 text-sm text-gray-800 focus:border-[#3b82f6] focus:ring-1 focus:ring-[#3b82f6] focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                        </div>

                        <!-- Twitter URL -->
                        <div>
                            <x-field-error field="twitter_url" />
                            <input type="text" name="twitter_url" value="{{ old('twitter_url', $user->twitter_url) }}"
                                placeholder="Twitter URL"
                                class="h-10 w-full rounded border border-gray-300 bg-white px-3.5 text-sm text-gray-800 focus:border-[#3b82f6] focus:ring-1 focus:ring-[#3b82f6] focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                        </div>

                        <!-- Instagram URL -->
                        <div>
                            <x-field-error field="instagram_url" />
                            <input type="text" name="instagram_url" value="{{ old('instagram_url', $user->instagram_url) }}"
                                placeholder="Instagram URL"
                                class="h-10 w-full rounded border border-gray-300 bg-white px-3.5 text-sm text-gray-800 focus:border-[#3b82f6] focus:ring-1 focus:ring-[#3b82f6] focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                        </div>

                        <!-- Pinterest URL -->
                        <div>
                            <input type="text" name="pinterest_url" value="{{ old('pinterest_url', $user->pinterest_url) }}"
                                placeholder="Pinterest URL"
                                class="h-10 w-full rounded border border-gray-300 bg-white px-3.5 text-sm text-gray-800 focus:border-[#3b82f6] focus:ring-1 focus:ring-[#3b82f6] focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                        </div>

                        <!-- LinkedIn URL -->
                        <div>
                            <x-field-error field="linkedin_url" />
                            <input type="text" name="linkedin_url" value="{{ old('linkedin_url', $user->linkedin_url) }}"
                                placeholder="LinkedIn URL"
                                class="h-10 w-full rounded border border-gray-300 bg-white px-3.5 text-sm text-gray-800 focus:border-[#3b82f6] focus:ring-1 focus:ring-[#3b82f6] focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                        </div>

                        <!-- VK URL -->
                        <div>
                            <input type="text" name="vk_url" value="{{ old('vk_url', $user->vk_url) }}"
                                placeholder="VK URL"
                                class="h-10 w-full rounded border border-gray-300 bg-white px-3.5 text-sm text-gray-800 focus:border-[#3b82f6] focus:ring-1 focus:ring-[#3b82f6] focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                        </div>

                        <!-- Youtube URL -->
                        <div>
                            <x-field-error field="youtube_url" />
                            <input type="text" name="youtube_url" value="{{ old('youtube_url', $user->youtube_url) }}"
                                placeholder="Youtube URL"
                                class="h-10 w-full rounded border border-gray-300 bg-white px-3.5 text-sm text-gray-800 focus:border-[#3b82f6] focus:ring-1 focus:ring-[#3b82f6] focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                        </div>
                    </div>
                </div>

                <!-- 5. Balance -->
                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-gray-700 dark:text-gray-300">
                        Balance
                    </label>
                    <input type="number" step="0.01" name="balance" value="{{ old('balance', $user->balance ?? 0) }}"
                        class="h-10 w-full rounded border border-gray-300 bg-white px-3.5 text-sm text-gray-800 focus:border-[#3b82f6] focus:ring-1 focus:ring-[#3b82f6] focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                </div>

                <!-- 6. Total Pageviews -->
                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-gray-700 dark:text-gray-300">
                        Total Pageviews
                    </label>
                    <input type="number" name="total_pageviews" value="{{ old('total_pageviews', $user->total_pageviews ?? 0) }}"
                        class="h-10 w-full rounded border border-gray-300 bg-white px-3.5 text-sm text-gray-800 focus:border-[#3b82f6] focus:ring-1 focus:ring-[#3b82f6] focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                </div>

                <!-- 7. Avatar Upload -->
                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-gray-700 dark:text-gray-300">
                        Author Avatar
                    </label>
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-lg overflow-hidden border border-gray-200 dark:border-gray-700 shrink-0 bg-gray-50 dark:bg-gray-800 flex items-center justify-center">
                            <img src="{{ $user->avatar_url }}" alt="{{ $user->author_name }}" class="w-full h-full object-cover">
                        </div>
                        <input type="file" name="avatar" accept="image/*"
                            class="block w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    </div>
                </div>

                <!-- 8. Account Credentials & Roles -->
                <div class="pt-4 border-t border-gray-100 dark:border-gray-800">
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white mb-3">Account & Access Settings</h3>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-4">
                        <!-- Email -->
                        <div>
                            <label class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">
                                Email Address <span class="text-red-500">*</span>
                            </label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                                class="h-10 w-full rounded border border-gray-300 bg-white px-3 text-sm text-gray-800 focus:border-[#3b82f6] focus:ring-1 focus:ring-[#3b82f6] focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                        </div>

                        <!-- Role -->
                        @php
                            $canChangeRole = checkUserPermission('change_user_roles') && (int)$user->id !== (int)auth()->id();
                        @endphp
                        <div>
                            <label class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">
                                Role <span class="text-red-500">*</span>
                            </label>
                            <select name="role" required {{ !$canChangeRole ? 'disabled' : '' }}
                                class="h-10 w-full rounded border border-gray-300 bg-white px-3 text-sm text-gray-800 focus:border-[#3b82f6] focus:ring-1 focus:ring-[#3b82f6] focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white {{ !$canChangeRole ? 'opacity-60 cursor-not-allowed' : '' }}">
                                @if (auth()->user()->role === 'admin')
                                    <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                                @endif
                                <option value="moderator" {{ old('role', $user->role) === 'moderator' ? 'selected' : '' }}>Moderator</option>
                                <option value="author" {{ old('role', $user->role) === 'author' ? 'selected' : '' }}>Author</option>
                                <option value="user" {{ old('role', $user->role) === 'user' ? 'selected' : '' }}>User</option>
                            </select>
                            @if (!$canChangeRole)
                                <input type="hidden" name="role" value="{{ $user->role }}">
                            @endif
                        </div>

                        <!-- Status -->
                        <div>
                            <label class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">
                                Status <span class="text-red-500">*</span>
                            </label>
                            <select name="status" required {{ (int)$user->id === (int)auth()->id() ? 'disabled' : '' }}
                                class="h-10 w-full rounded border border-gray-300 bg-white px-3 text-sm text-gray-800 focus:border-[#3b82f6] focus:ring-1 focus:ring-[#3b82f6] focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                <option value="1" {{ old('status', (string)$user->status) === '1' ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('status', (string)$user->status) === '0' ? 'selected' : '' }}>Banned</option>
                            </select>
                            @if ((int)$user->id === (int)auth()->id())
                                <input type="hidden" name="status" value="1">
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Password -->
                        <div>
                            <label class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">
                                New Password <span class="text-xs font-normal text-gray-400">(Blank to keep)</span>
                            </label>
                            <input type="password" name="password" minlength="6"
                                class="h-10 w-full rounded border border-gray-300 bg-white px-3 text-sm text-gray-800 focus:border-[#3b82f6] focus:ring-1 focus:ring-[#3b82f6] focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                                placeholder="New password">
                        </div>

                        <!-- Confirm Password -->
                        <div>
                            <label class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">
                                Confirm New Password
                            </label>
                            <input type="password" name="password_confirmation" minlength="6"
                                class="h-10 w-full rounded border border-gray-300 bg-white px-3 text-sm text-gray-800 focus:border-[#3b82f6] focus:ring-1 focus:ring-[#3b82f6] focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                                placeholder="Confirm new password">
                        </div>
                    </div>
                </div>

                <!-- 9. Save Changes Button (Matching Screenshot Blue Button on Right) -->
                <div class="pt-6 flex items-center justify-end gap-3 border-t border-gray-100 dark:border-gray-800 mt-6">
                    <a href="{{ route('admin.users.index') }}"
                        style="padding: 0.65rem 1.4rem; font-size: 0.875rem; font-weight: 500; border-radius: 4px; border: 1px solid #d1d5db; background-color: #ffffff; color: #374151; text-decoration: none; display: inline-flex; align-items: center;"
                        class="hover:bg-gray-50 transition">
                        Cancel
                    </a>
                    <button type="submit"
                        style="background-color: #0284c7 !important; color: #ffffff !important; font-weight: 600; font-size: 0.875rem; padding: 0.65rem 1.75rem; border-radius: 4px; border: none; cursor: pointer; box-shadow: 0 1px 3px rgba(0,0,0,0.15); display: inline-flex; align-items: center; gap: 8px;"
                        onmouseover="this.style.backgroundColor='#0369a1'"
                        onmouseout="this.style.backgroundColor='#0284c7'">
                        <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span>Save Changes</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
