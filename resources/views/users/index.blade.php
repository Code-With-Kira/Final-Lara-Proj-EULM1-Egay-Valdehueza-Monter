<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">User Management</h2>
                <p class="mt-1 text-sm text-gray-500">Manage administrator and staff accounts.</p>
            </div>

            <a href="{{ route('users.create') }}"
               class="rounded-lg bg-green-700 px-4 py-2 text-sm font-medium text-white hover:bg-green-800">
                Add User
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">
        <form method="GET" action="{{ route('users.index') }}"
              class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div>
                    <label for="search" class="mb-1 block text-sm font-medium text-gray-700">Search</label>
                    <input id="search" name="search" type="text"
                           value="{{ request('search') }}"
                           placeholder="Name or email"
                           class="w-full rounded-lg border-gray-300 text-sm">
                </div>

                <div>
                    <label for="role" class="mb-1 block text-sm font-medium text-gray-700">Role</label>
                    <select id="role" name="role"
                            class="w-full rounded-lg border-gray-300 text-sm">
                        <option value="">All roles</option>
                        <option value="admin" @selected(request('role') === 'admin')>Admin</option>
                        <option value="staff" @selected(request('role') === 'staff')>Staff</option>
                    </select>
                </div>

                <div>
                    <label for="status" class="mb-1 block text-sm font-medium text-gray-700">Account Status</label>
                    <select id="status" name="status"
                            class="w-full rounded-lg border-gray-300 text-sm">
                        <option value="">All statuses</option>
                        <option value="active" @selected(request('status') === 'active')>Active</option>
                        <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                    </select>
                </div>
            </div>

            <div class="mt-4 flex flex-wrap gap-2">
                <button type="submit"
                        class="rounded-lg bg-gray-800 px-4 py-2 text-sm font-medium text-white hover:bg-gray-900">
                    Apply Filters
                </button>

                <a href="{{ route('users.index') }}"
                   class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Clear
                </a>
            </div>
        </form>

        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-xs uppercase tracking-wider text-gray-500">
                        <tr>
                            <th class="px-4 py-3">User</th>
                            <th class="px-4 py-3">Email</th>
                            <th class="px-4 py-3">Role</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Registered</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse ($users as $user)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3">
                                    <p class="font-medium text-gray-900">{{ $user->name }}</p>
                                    @if (auth()->id() === $user->id)
                                        <span class="text-xs text-green-700">Your account</span>
                                    @endif
                                </td>

                                <td class="px-4 py-3 text-gray-700">{{ $user->email }}</td>

                                <td class="px-4 py-3">
                                    @if ($user->role === 'admin')
                                        <span class="rounded-full bg-purple-100 px-2.5 py-1 text-xs font-semibold text-purple-800">
                                            Admin
                                        </span>
                                    @else
                                        <span class="rounded-full bg-blue-100 px-2.5 py-1 text-xs font-semibold text-blue-800">
                                            Staff
                                        </span>
                                    @endif
                                </td>

                                <td class="px-4 py-3">
                                    @if ($user->is_active)
                                        <span class="rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-800">
                                            Active
                                        </span>
                                    @else
                                        <span class="rounded-full bg-red-100 px-2.5 py-1 text-xs font-semibold text-red-800">
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                <td class="px-4 py-3 text-gray-700">
                                    {{ $user->created_at?->format('M d, Y') ?? '—' }}
                                </td>

                                <td class="px-4 py-3">
                                    <div class="flex justify-end gap-3">
                                        <a href="{{ route('users.show', $user) }}"
                                           class="font-medium text-green-700 hover:text-green-900">
                                            View
                                        </a>

                                        <a href="{{ route('users.edit', $user) }}"
                                           class="font-medium text-blue-700 hover:text-blue-900">
                                            Edit
                                        </a>

                                        @if (auth()->id() !== $user->id)
                                            <form method="POST"
                                                  action="{{ route('users.destroy', $user) }}"
                                                  onsubmit="return confirm('Are you sure you want to delete this user account?');">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="font-medium text-red-700 hover:text-red-900">
                                                    Delete
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-10 text-center text-gray-500">
                                    No user accounts found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($users->hasPages())
                <div class="border-t border-gray-200 px-4 py-3">
                    {{ $users->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
