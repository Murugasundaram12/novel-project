@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-7xl p-4 md:p-6 2xl:p-10">
    <!-- Header -->
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-xl md:text-2xl font-bold text-gray-900 dark:text-white">
                Roles & Permissions Management
            </h2>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                Configure access control matrix across Admin, Moderator, Author, and User roles.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-purple-50 text-[#5b52a3] border border-purple-200">
                <svg class="size-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                Role-Based Access Control (RBAC)
            </span>
        </div>
    </div>

    <!-- Flash Alerts -->
    @if (session('success'))
        <div class="mb-6 rounded-lg bg-emerald-50 border border-emerald-200 p-4 text-sm text-emerald-800 dark:bg-emerald-950/40 dark:border-emerald-800 dark:text-emerald-300 flex items-center gap-3 shadow-theme-xs">
            <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 rounded-lg bg-red-50 border border-red-200 p-4 text-sm text-red-800 dark:bg-red-950/40 dark:border-red-800 dark:text-red-300 shadow-theme-xs">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.roles_permissions.update') }}">
        @csrf

        <!-- Permissions Matrix Card -->
        <div class="rounded-xl border border-gray-200 bg-white shadow-theme-sm dark:border-gray-800 dark:bg-gray-900 overflow-hidden mb-6">
            <div class="p-5 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-semibold text-gray-900 dark:text-white">
                        Permission Matrix
                    </h3>
                    <p class="text-xs text-gray-500 mt-0.5">Check or uncheck permissions for each system role.</p>
                </div>
                
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 bg-gray-50/75 dark:border-gray-800 dark:bg-gray-800/50 text-xs uppercase font-semibold text-gray-500 dark:text-gray-400">
                            <th class="px-5 py-3.5 whitespace-nowrap min-w-[180px]">Role</th>
                            @foreach ($permissions as $permKey => $permName)
                                <th class="px-3.5 py-3.5 text-center whitespace-nowrap text-[11px] leading-tight">
                                    {{ $permName }}
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                        @foreach ($roleNames as $roleKey => $roleLabel)
                            @php
                                $roleModel = $rolesPermissions->get($roleKey);
                                $isAdmin = ($roleKey === 'admin');
                            @endphp
                            <tr class="hover:bg-gray-50/60 dark:hover:bg-gray-800/40 transition">
                                <!-- Role Label -->
                                <td class="px-5 py-4 font-semibold text-gray-900 dark:text-white whitespace-nowrap">
                                    <div class="flex items-center gap-2">
                                        @if ($roleKey === 'admin')
                                            <span class="size-2 rounded-full bg-purple-500"></span>
                                        @elseif ($roleKey === 'moderator')
                                            <span class="size-2 rounded-full bg-blue-500"></span>
                                        @elseif ($roleKey === 'author')
                                            <span class="size-2 rounded-full bg-emerald-500"></span>
                                        @else
                                            <span class="size-2 rounded-full bg-gray-400"></span>
                                        @endif
                                        <span>{{ $roleLabel }}</span>
                                    </div>
                                    @if ($isAdmin)
                                        <span class="text-[10px] text-purple-600 dark:text-purple-400 font-normal block pl-4">
                                            Super Admin - full access
                                        </span>
                                    @endif
                                </td>

                                <!-- Permission Checkboxes -->
                                @foreach ($permissions as $permKey => $permName)
                                    @php
                                        $isChecked = $isAdmin || ($roleModel && $roleModel->{$permKey});
                                        // Specific restrictions
                                        $isRestricted = false;
                                        if ($roleKey === 'moderator' && $permKey === 'general_settings') $isRestricted = true;
                                        if ($roleKey === 'author' && in_array($permKey, ['manage_all_posts', 'manage_users', 'change_user_roles', 'general_settings'])) $isRestricted = true;
                                        if ($roleKey === 'user') $isRestricted = true;
                                    @endphp
                                    <td class="px-3.5 py-4 text-center">
                                        @if ($isAdmin)
                                            <!-- Admin always retains all permissions -->
                                            <input type="checkbox" checked disabled
                                                class="size-4.5 rounded text-[#5b52a3] accent-[#5b52a3] cursor-not-allowed opacity-90"
                                                title="Admin always retains full access">
                                            <input type="hidden" name="permissions[{{ $roleKey }}][{{ $permKey }}]" value="1">
                                        @elseif ($isRestricted)
                                            <!-- Prohibited for this role -->
                                            <input type="checkbox" disabled
                                                class="size-4.5 rounded text-gray-300 accent-gray-300 cursor-not-allowed opacity-40"
                                                title="Restricted for this role">
                                        @else
                                            <!-- Configurable checkbox -->
                                            <input type="checkbox"
                                                name="permissions[{{ $roleKey }}][{{ $permKey }}]"
                                                value="1"
                                                {{ $isChecked ? 'checked' : '' }}
                                                class="size-4.5 rounded text-[#5b52a3] accent-[#5b52a3] focus:ring-[#5b52a3] cursor-pointer">
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-5 border-t border-gray-100 dark:border-gray-800 bg-gray-50/50 dark:bg-gray-800/20 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="text-xs text-gray-500">
                    <span class="font-semibold text-gray-700 dark:text-gray-300">Note:</span> Super Administrator (Admin) always retains complete access. Permission changes take effect immediately.
                </div>
                <div>
                    <button type="submit"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-lg bg-[#5b52a3] hover:bg-[#4b438b] px-6 py-2.5 text-xs font-semibold text-white shadow-theme-xs transition cursor-pointer">
                        <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Save Permissions
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

