@if (checkUserPermission('manage_all_posts'))
    <!-- Post Owner Box -->
    <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900 space-y-3">
        <h4 class="text-sm font-semibold text-gray-800 dark:text-white border-b border-gray-100 dark:border-gray-800 pb-2">
            Post Owner ( )
        </h4>

        <div>
            <label class="mb-1 block text-xs font-semibold text-gray-700 dark:text-gray-300">
                Author / Owner
            </label>
            <select name="user_id" class="h-10 w-full rounded border border-gray-300 bg-white px-3 text-sm text-gray-800 focus:border-[#5b52a3] focus:ring-1 focus:ring-[#5b52a3] focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                @if (!empty($users) && $users->count())
                    @foreach ($users as $userItem)
                        <option value="{{ $userItem->id }}"
                            {{ (old('user_id', isset($post) ? $post->user_id : auth()->id()) == $userItem->id) ? 'selected' : '' }}>
                            {{ $userItem->username ?? $userItem->name }} ({{ ucfirst($userItem->role) }})
                        </option>
                    @endforeach
                @else
                    <option value="{{ auth()->id() }}">{{ auth()->user()->username ?? auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})</option>
                @endif
            </select>
            <p class="text-[11px] text-gray-500 mt-1">Assign this post to an author or another administrator.</p>
        </div>
    </div>
@else
    <input type="hidden" name="user_id" value="{{ isset($post) ? $post->user_id : auth()->id() }}">
@endif

