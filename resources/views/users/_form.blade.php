@php
    $editing = isset($user);
@endphp

@if ($errors->any())
    <div class="mb-5 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
        <p class="font-semibold">Please correct the following errors:</p>
        <ul class="mt-2 list-inside list-disc">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ $editing ? route('users.update', $user) : route('users.store') }}" class="space-y-5">
    @csrf

    @if ($editing)
        @method('PUT')
    @endif

    <div>
        <label for="name" class="mb-1 block text-sm font-medium text-gray-700">Full Name</label>
        <input id="name" name="name" type="text" value="{{ old('name', $user->name ?? '') }}" required
            maxlength="255" class="w-full rounded-lg border-gray-300 text-sm" placeholder="Enter full name">
        @error('name')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="email" class="mb-1 block text-sm font-medium text-gray-700">Email Address</label>
        <input id="email" name="email" type="email" value="{{ old('email', $user->email ?? '') }}" required
            maxlength="255" class="w-full rounded-lg border-gray-300 text-sm" placeholder="user@example.com">
        @error('email')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
        <div>
            <label for="password" class="mb-1 block text-sm font-medium text-gray-700">
                Password {{ $editing ? '(Leave blank to keep current)' : '' }}
            </label>
            <input id="password" name="password" type="password" {{ $editing ? '' : 'required' }}
                autocomplete="new-password" class="w-full rounded-lg border-gray-300 text-sm"
                placeholder="{{ $editing ? 'Optional new password' : 'At least 8 characters' }}">
            @error('password')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="mb-1 block text-sm font-medium text-gray-700">
                Confirm Password
            </label>
            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
                class="w-full rounded-lg border-gray-300 text-sm" placeholder="Re-enter password">
        </div>
    </div>

    <div>
        <label for="role" class="mb-1 block text-sm font-medium text-gray-700">User Role</label>
        <select id="role" name="role" required class="w-full rounded-lg border-gray-300 text-sm">
            <option value="staff" @selected(old('role', $user->role ?? 'staff') === 'staff')>
                Staff
            </option>
            <option value="admin" @selected(old('role', $user->role ?? '') === 'admin')>
                Admin
            </option>
        </select>
        @error('role')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
        <p class="mt-1 text-xs text-gray-500">
            Admin accounts can manage users. Staff accounts have access to normal system operations.
        </p>
    </div>

    <div class="rounded-lg bg-gray-50 p-4">
        <label class="flex items-start gap-3">
            <input type="checkbox" name="is_active" value="1" @checked((bool) old('is_active', $user->is_active ?? true))
                class="mt-1 rounded border-gray-300 text-green-700 focus:ring-green-600">

            <span>
                <span class="block text-sm font-medium text-gray-800">Active Account</span>
                <span class="mt-1 block text-xs text-gray-500">
                    Active users are allowed to access the system, subject to their assigned role.
                </span>
            </span>
        </label>
        @error('is_active')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-wrap justify-end gap-3 border-t border-gray-100 pt-5">
        <a href="{{ $editing ? route('users.show', $user) : route('users.index') }}"
            class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
            Cancel
        </a>

        <button type="submit"
            class="rounded-lg bg-green-700 px-5 py-2 text-sm font-medium text-white hover:bg-green-800">
            {{ $editing ? 'Update User' : 'Create User' }}
        </button>
    </div>
</form>
