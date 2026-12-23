<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">Edit User</h2>
            <p class="mt-1 text-sm text-gray-500">Update account information and access status.</p>
        </div>
    </x-slot>

    <div class="mx-auto max-w-3xl">
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            @include('users._form', ['user' => $user])
        </div>
    </div>
</x-app-layout>
