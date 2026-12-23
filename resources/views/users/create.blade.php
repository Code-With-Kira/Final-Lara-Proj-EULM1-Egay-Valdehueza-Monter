<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">Create User</h2>
            <p class="mt-1 text-sm text-gray-500">Add a new Admin or Staff account.</p>
        </div>
    </x-slot>

    <div class="mx-auto max-w-3xl">
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            @include('users._form')
        </div>
    </div>
</x-app-layout>
