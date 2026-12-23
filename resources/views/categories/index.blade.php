<x-app-layout>
    <div class="space-y-6">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Categories</h1>
                <p class="mt-1 text-sm text-gray-500">Manage your product categories.</p>
            </div>

            <button type="button"
                x-data=""
                x-on:click.prevent="$dispatch('open-modal', 'create-category')"
                class="rounded-lg bg-green-700 px-4 py-2.5 text-center text-sm font-semibold text-white hover:bg-green-800">
                + Add Category
            </button>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <form method="GET" action="{{ route('categories.index') }}" class="mb-5 flex flex-col gap-3 sm:flex-row">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Search category name or description..."
                    class="w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">

                <select name="status"
                    class="rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">
                    <option value="">All statuses</option>
                    <option value="active" @selected(request('status') === 'active')>Active</option>
                    <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                </select>

                <button type="submit"
                    class="rounded-lg bg-gray-800 px-5 py-2 text-sm font-medium text-white hover:bg-gray-700">
                    Filter
                </button>

                <a href="{{ route('categories.index') }}"
                    class="rounded-lg border border-gray-300 px-5 py-2 text-center text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Reset
                </a>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b bg-gray-50 text-xs uppercase text-gray-500">
                        <tr>
                            <th class="px-4 py-3">Category</th>
                            <th class="px-4 py-3">Description</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($categories as $category)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-medium text-gray-800">
                                    {{ $category->name }}
                                </td>
                                <td class="px-4 py-3 text-gray-600">
                                    {{ $category->description ?: '—' }}
                                </td>
                                <td class="px-4 py-3">
                                    <span
                                        class="rounded-full px-3 py-1 text-xs font-semibold
                                        {{ $category->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                        {{ ucfirst($category->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex justify-end gap-3">
                                        <a href="{{ route('categories.show', $category) }}"
                                            class="ka-view-action font-medium text-blue-600 hover:underline">View</a>
                                        <a href="{{ route('categories.edit', $category) }}"
                                            class="font-medium text-green-700 hover:underline">Edit</a>

                                        @if (auth()->user()->role === 'admin')
                                            <form method="POST" action="{{ route('categories.destroy', $category) }}"
                                                onsubmit="return confirm('Delete this category?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="font-medium text-red-600 hover:underline">Delete</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-10 text-center text-gray-500">
                                    No categories found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-5">
                {{ $categories->links() }}
            </div>
        </div>
    </div>

    <x-modal name="create-category" :show="$errors->any()" max-width="2xl" focusable>
        <div class="border-b border-gray-200 px-6 py-5">
            <h2 class="text-xl font-bold text-gray-800">Add Category</h2>
            <p class="mt-1 text-sm text-gray-500">Create a new product category.</p>
        </div>

        <form method="POST" action="{{ route('categories.store') }}" class="space-y-5 p-6">
            @csrf

            <div>
                <label for="category_name" class="mb-1 block text-sm font-medium text-gray-700">
                    Category Name
                </label>
                <input id="category_name" name="name" type="text" value="{{ old('name') }}" required
                    class="w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600">
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="category_description" class="mb-1 block text-sm font-medium text-gray-700">
                    Description
                </label>
                <textarea id="category_description" name="description" rows="4"
                    class="w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600">{{ old('description') }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="category_status" class="mb-1 block text-sm font-medium text-gray-700">
                    Status
                </label>
                <select id="category_status" name="status" required
                    class="w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600">
                    <option value="active" @selected(old('status', 'active') === 'active')>Active</option>
                    <option value="inactive" @selected(old('status') === 'inactive')>Inactive</option>
                </select>
                @error('status')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-3 border-t pt-5">
                <button type="button" x-on:click="$dispatch('close-modal', 'create-category')"
                    class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700">
                    Cancel
                </button>
                <button type="submit"
                    class="rounded-lg bg-green-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-green-800">
                    Save Category
                </button>
            </div>
        </form>
    </x-modal>
</x-app-layout>
