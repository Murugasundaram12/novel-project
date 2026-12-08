@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-7xl p-4 md:p-6 2xl:p-10" x-data="userRoleModal()">
    <!-- Header -->
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-xl md:text-2xl font-bold text-gray-900 dark:text-white">
                Users Management
            </h2>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Manage user roles, status, and permissions</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.users.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#5b52a3] hover:bg-[#4b438b] px-4 py-2.5 text-center text-sm font-semibold text-white shadow-theme-xs transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Add New User
            </a>
        </div>
    </div>

    <!-- Flash Alerts -->
    @if (session('success'))
        <div class="mb-6 rounded-lg bg-emerald-50 border border-emerald-200 p-4 text-sm text-emerald-800 dark:bg-emerald-950/40 dark:border-emerald-800 dark:text-emerald-300 flex items-center gap-3 shadow-theme-xs">
            <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if (session('error'))
        <div class="mb-6 rounded-lg bg-red-50 border border-red-200 p-4 text-sm text-red-800 dark:bg-red-950/40 dark:border-red-800 dark:text-red-300 flex items-center gap-3 shadow-theme-xs">
            <svg class="w-5 h-5 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 rounded-lg bg-red-50 border border-red-200 p-4 text-sm text-red-800 dark:bg-red-950/40 dark:border-red-800 dark:text-red-300 shadow-theme-xs">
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

    <!-- Filter & Search Bar -->
    <div class="mb-6 rounded-xl border border-gray-200 bg-white p-4 shadow-theme-sm dark:border-gray-800 dark:bg-gray-900">
        <form method="GET" action="{{ route('admin.users.index') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-2 md:grid-cols-4 items-center">
            <!-- Search -->
            <div>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search username, name, email..."
                    class="h-10 w-full rounded-lg border border-gray-300 bg-transparent px-3 text-xs text-gray-800 focus:border-[#5b52a3] focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white">
            </div>

            <!-- Role Filter -->
            <div>
                <select name="role" class="h-10 w-full rounded-lg border border-gray-300 bg-transparent px-3 text-xs text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                    <option value="">All Roles</option>
                    <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="moderator" {{ request('role') == 'moderator' ? 'selected' : '' }}>Moderator</option>
                    <option value="author" {{ request('role') == 'author' ? 'selected' : '' }}>Author</option>
                    <option value="user" {{ request('role') == 'user' ? 'selected' : '' }}>User</option>
                </select>
            </div>

            <!-- Status Filter -->
            <div>
                <select name="status" class="h-10 w-full rounded-lg border border-gray-300 bg-transparent px-3 text-xs text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                    <option value="">All Statuses</option>
                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Banned</option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="h-10 px-4 rounded-lg bg-[#5b52a3] hover:bg-[#4b438b] text-xs font-semibold text-white transition cursor-pointer">
                    Filter
                </button>
                <a href="{{ route('admin.users.index') }}" class="h-10 px-3 flex items-center justify-center rounded-lg border border-gray-200 text-xs text-gray-500 hover:bg-gray-50 dark:border-gray-800 dark:text-gray-400">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Users Table Card -->
    <div class="rounded-xl border border-gray-200 bg-white shadow-theme-sm dark:border-gray-800 dark:bg-gray-900 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="border-b border-gray-200 bg-gray-50/50 dark:border-gray-800 dark:bg-gray-800/40 text-xs uppercase font-semibold text-gray-500 dark:text-gray-400">
                        <th class="px-5 py-3.5">User</th>
                        <th class="px-5 py-3.5">Email</th>
                        <th class="px-5 py-3.5">Role</th>
                        <th class="px-5 py-3.5 text-center">Status</th>
                        <th class="px-5 py-3.5">Registered</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800 text-sm">
                    @forelse ($users as $user)
                        <tr class="hover:bg-gray-50/60 dark:hover:bg-gray-800/50 transition">
                            <!-- User Details -->
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="size-9 rounded-full bg-purple-100 text-[#5b52a3] flex items-center justify-center font-bold text-sm shrink-0">
                                        {{ strtoupper(substr($user->username ?? $user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="font-semibold text-gray-900 dark:text-white">
                                            {{ $user->username ?? $user->name }}
                                        </div>
                                        <span class="text-xs text-gray-400">{{ $user->name }}</span>
                                    </div>
                                </div>
                            </td>

                            <!-- Email -->
                            <td class="px-5 py-4 text-xs font-mono text-gray-600 dark:text-gray-300">
                                {{ $user->email }}
                            </td>

                            <!-- Role Badge -->
                            <td class="px-5 py-4">
                                @if ($user->role === 'admin')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-purple-100 text-purple-800 dark:bg-purple-950/50 dark:text-purple-300">
                                        Admin
                                    </span>
                                @elseif ($user->role === 'moderator')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-800 dark:bg-blue-950/50 dark:text-blue-300">
                                        Moderator
                                    </span>
                                @elseif ($user->role === 'author')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 dark:bg-emerald-950/50 dark:text-emerald-300">
                                        Author
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                                        User
                                    </span>
                                @endif
                            </td>

                            <!-- Status Badge -->
                            <td class="px-5 py-4 text-center">
                                @if ((int)$user->status === 1)
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800">
                                        <span class="size-1.5 rounded-full bg-emerald-500"></span>
                                        Active
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-2.5 py-0.5 text-xs font-medium text-red-700 dark:bg-red-950/40 dark:text-red-300 border border-red-200 dark:border-red-800">
                                        <span class="size-1.5 rounded-full bg-red-500"></span>
                                        Banned
                                    </span>
                                @endif
                            </td>

                            <!-- Date -->
                            <td class="px-5 py-4 text-xs text-gray-500 dark:text-gray-400">
                                {{ $user->created_at ? $user->created_at->format('M d, Y') : '-' }}
                            </td>

                            <!-- Actions -->
                            <td class="px-5 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <!-- Edit User -->
                                    <a href="{{ route('admin.users.edit', $user->id) }}"
                                        class="inline-flex items-center justify-center size-8 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700 transition"
                                        title="Edit User">
                                        <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </a>

                                    <!-- Change Role Button (Opens Modal) -->
                                    @if ((int)$user->id !== (int)auth()->id() && (checkUserPermission('change_user_roles') || auth()->user()->role === 'admin'))
                                        <button type="button" @click="openModal({{ $user->id }}, '{{ $user->username ?? $user->name }}', '{{ $user->role }}')"
                                            class="inline-flex items-center justify-center size-8 rounded-lg bg-purple-50 hover:bg-purple-100 text-[#5b52a3] dark:bg-purple-950/40 dark:text-purple-300 transition cursor-pointer"
                                            title="Change Role">
                                            <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                                        </button>
                                    @endif

                                    <!-- Activate / Ban Form -->
                                    @if ((int)$user->id !== (int)auth()->id())
                                        <form method="POST" action="{{ route('admin.users.status') }}" class="inline"
                                            onsubmit="return confirm('     ?');">
                                            @csrf
                                            <input type="hidden" name="user_id" value="{{ $user->id }}">
                                            @if ((int)$user->status === 1)
                                                <input type="hidden" name="status" value="0">
                                                <button type="submit"
                                                    class="inline-flex items-center justify-center size-8 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 dark:bg-red-950/40 dark:text-red-400 transition cursor-pointer"
                                                    title="Ban User">
                                                    <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
                                                </button>
                                            @else
                                                <input type="hidden" name="status" value="1">
                                                <button type="submit"
                                                    class="inline-flex items-center justify-center size-8 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-600 dark:bg-emerald-950/40 dark:text-emerald-400 transition cursor-pointer"
                                                    title="Activate User">
                                                    <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                </button>
                                            @endif
                                        </form>
                                    @endif

                                    <!-- Delete User -->
                                    @if ((int)$user->id !== (int)auth()->id() && (int)$user->id !== 1 && ($user->role !== 'admin' || auth()->user()->role === 'admin'))
                                        <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}" class="inline"
                                            onsubmit="return confirm('Are you sure you want to delete this user?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="inline-flex items-center justify-center size-8 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 dark:bg-red-950/40 dark:text-red-400 transition cursor-pointer"
                                                title="Delete User">
                                                <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-sm text-gray-500">
                                   (No users found).
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="border-t border-gray-200 dark:border-gray-800 p-4">
                {{ $users->links() }}
            </div>
        @endif
    </div>

    <!-- Change Role Modal -->
    <div x-show="isOpen" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
        @keydown.escape.window="isOpen = false">
        <div class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl dark:bg-gray-900 border border-gray-200 dark:border-gray-800"
            @click.away="isOpen = false">
            <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">
                Change User Role (  )
            </h3>
            <p class="text-xs text-gray-500 dark:text-gray-400 mb-4">
                Select a new role for <span class="font-bold text-gray-800 dark:text-white" x-text="targetName"></span>:
            </p>

            <form method="POST" action="{{ route('admin.users.change_role') }}">
                @csrf
                <input type="hidden" name="user_id" :value="targetId">

                <div class="mb-5">
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Select Role</label>
                    <select name="role" x-model="selectedRole" class="h-10 w-full rounded-lg border border-gray-300 bg-white px-3 text-sm text-gray-800 focus:border-[#5b52a3] focus:outline-hidden dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                        <option value="admin">Admin ()</option>
                        <option value="moderator">Moderator ()</option>
                        <option value="author">Author ()</option>
                        <option value="user">User ()</option>
                    </select>
                </div>

                <div class="flex items-center justify-end gap-3">
                    <button type="button" @click="isOpen = false"
                        class="px-4 py-2 rounded-lg border border-gray-300 text-xs font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800 transition">
                        Cancel
                    </button>
                    <button type="submit"
                        class="px-4 py-2 rounded-lg bg-[#5b52a3] hover:bg-[#4b438b] text-xs font-semibold text-white shadow-theme-xs transition cursor-pointer">
                        Save Role
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function userRoleModal() {
        return {
            isOpen: false,
            targetId: null,
            targetName: '',
            selectedRole: 'user',
            openModal(id, name, role) {
                this.targetId = id;
                this.targetName = name;
                this.selectedRole = role;
                this.isOpen = true;
            }
        };
    }
</script>
@endsection

