<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">User Details</h2>
                <p class="mt-1 text-sm text-gray-500">Account information and access status.</p>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('users.index') }}"
                   class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Back
                </a>

                <a href="{{ route('users.edit', $user) }}"
                   class="rounded-lg bg-green-700 px-4 py-2 text-sm font-medium text-white hover:bg-green-800">
                    Edit User
                </a>
            </div>
        </div>
    </x-slot>

    <div class="mx-auto max-w-3xl space-y-6">
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <div class="flex flex-wrap items-center gap-4">
                <div class="flex h-16 w-16 items-center justify-center rounded-full bg-green-100 text-2xl font-bold text-green-800">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

                <div>
                    <h3 class="text-xl font-semibold text-gray-900">{{ $user->name }}</h3>
                    <p class="text-sm text-gray-500">{{ $user->email }}</p>
                </div>
            </div>

            <div class="mt-6 border-t border-gray-100 pt-5">
                <h4 class="font-semibold text-gray-900">Account Information</h4>

                <div class="mt-4 grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <p class="text-xs uppercase tracking-wide text-gray-500">User ID</p>
                        <p class="mt-1 font-medium text-gray-900">{{ $user->id }}</p>
                    </div>

                    <div>
                        <p class="text-xs uppercase tracking-wide text-gray-500">Email Address</p>
                        <p class="mt-1 font-medium text-gray-900">{{ $user->email }}</p>
                    </div>

                    <div>
                        <p class="text-xs uppercase tracking-wide text-gray-500">Role</p>
                        <p class="mt-1">
                            @if ($user->role === 'admin')
                                <span class="rounded-full bg-purple-100 px-2.5 py-1 text-xs font-semibold text-purple-800">
                                    Admin
                                </span>
                            @else
                                <span class="rounded-full bg-blue-100 px-2.5 py-1 text-xs font-semibold text-blue-800">
                                    Staff
                                </span>
                            @endif
                        </p>
                    </div>

                    <div>
                        <p class="text-xs uppercase tracking-wide text-gray-500">Account Status</p>
                        <p class="mt-1">
                            @if ($user->is_active)
                                <span class="rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-800">
                                    Active
                                </span>
                            @else
                                <span class="rounded-full bg-red-100 px-2.5 py-1 text-xs font-semibold text-red-800">
                                    Inactive
                                </span>
                            @endif
                        </p>
                    </div>

                    <div>
                        <p class="text-xs uppercase tracking-wide text-gray-500">Registered At</p>
                        <p class="mt-1 font-medium text-gray-900">
                            {{ $user->created_at?->format('F d, Y h:i A') ?? '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs uppercase tracking-wide text-gray-500">Last Updated</p>
                        <p class="mt-1 font-medium text-gray-900">
                            {{ $user->updated_at?->format('F d, Y h:i A') ?? '—' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        @if (auth()->id() !== $user->id)
            <div class="rounded-xl border border-red-200 bg-white p-6 shadow-sm">
                <h4 class="font-semibold text-red-800">Delete User Account</h4>
                <p class="mt-2 text-sm text-gray-600">
                    Deletion is restricted by the system's account and transaction rules. A user linked to existing records cannot be deleted.
                </p>

                <form method="POST" action="{{ route('users.destroy', $user) }}"
                      class="mt-4"
                      onsubmit="return confirm('Are you sure you want to delete this user account?');">
                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="rounded-lg border border-red-300 px-4 py-2 text-sm font-medium text-red-700 hover:bg-red-50">
                        Delete User
                    </button>
                </form>
            </div>
        @endif
    </div>
</x-app-layout>
