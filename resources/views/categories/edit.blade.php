
<x-app-layout>
    <div class="mx-auto max-w-3xl space-y-6">
        <div>
            <a href="{{ route('categories.index') }}" class="text-sm text-green-700 hover:underline">
                ← Back to Categories
            </a>
            <h1 class="mt-3 text-2xl font-bold text-gray-800">Edit Category</h1>
            <p class="mt-1 text-sm text-gray-500">Update category information.</p>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <form method="POST" action="{{ route('categories.update', $category) }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="mb-1 block text-sm font-medium text-gray-700">Category Name</label>
                    <input id="name" name="name" type="text"
                        value="{{ old('name', $category->name) }}" required
                        class="w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600">
                    @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="description" class="mb-1 block text-sm font-medium text-gray-700">Description</label>
                    <textarea id="description" name="description" rows="4"
                        class="w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600">{{ old('description', $category->description) }}</textarea>
                    @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="status" class="mb-1 block text-sm font-medium text-gray-700">Status</label>
                    <select id="status" name="status" required
                        class="w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600">
                        <option value="active" @selected(old('status', $category->status) === 'active')>Active</option>
                        <option value="inactive" @selected(old('status', $category->status) === 'inactive')>Inactive</option>
                    </select>
                    @error('status') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="flex justify-end gap-3 border-t pt-5">
                    <a href="{{ route('categories.index') }}"
                        class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700">
                        Cancel
                    </a>
                    <button type="submit"
                        class="rounded-lg bg-green-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-green-800">
                        Update Category
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
