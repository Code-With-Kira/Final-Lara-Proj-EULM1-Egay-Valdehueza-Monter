<div class="space-y-5">
    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="sku" class="mb-1 block text-sm font-medium text-gray-700">SKU</label>
            <input id="sku" name="sku" type="text"
                value="{{ old('sku', $product->sku ?? '') }}" required
                class="w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600">
            @error('sku')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="name" class="mb-1 block text-sm font-medium text-gray-700">Product Name</label>
            <input id="name" name="name" type="text"
                value="{{ old('name', $product->name ?? '') }}" required
                class="w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600">
            @error('name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="category_id" class="mb-1 block text-sm font-medium text-gray-700">Category</label>
            <select id="category_id" name="category_id" required
                class="w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600">
                <option value="">Select category</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        @selected((string) old('category_id', $product->category_id ?? '') === (string) $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="unit_id" class="mb-1 block text-sm font-medium text-gray-700">Unit</label>
            <select id="unit_id" name="unit_id" required
                class="w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600">
                <option value="">Select unit</option>
                @foreach ($units as $unit)
                    <option value="{{ $unit->id }}"
                        @selected((string) old('unit_id', $product->unit_id ?? '') === (string) $unit->id)>
                        {{ $unit->name }} ({{ $unit->abbreviation }})
                    </option>
                @endforeach
            </select>
            @error('unit_id')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="description" class="mb-1 block text-sm font-medium text-gray-700">Description</label>
        <textarea id="description" name="description" rows="3"
            class="w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600">{{ old('description', $product->description ?? '') }}</textarea>
        @error('description')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="selling_price" class="mb-1 block text-sm font-medium text-gray-700">Selling Price (₱)</label>
            <input id="selling_price" name="selling_price" type="number"
                min="0" step="0.01"
                value="{{ old('selling_price', $product->selling_price ?? '') }}" required
                class="w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600">
            @error('selling_price')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="reorder_level" class="mb-1 block text-sm font-medium text-gray-700">Reorder Level</label>
            <input id="reorder_level" name="reorder_level" type="number"
                min="0" step="0.001"
                value="{{ old('reorder_level', $product->reorder_level ?? '0') }}" required
                class="w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600">
            @error('reorder_level')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="requires_expiration" class="mb-1 block text-sm font-medium text-gray-700">
            Expiration Tracking
        </label>
        <select id="requires_expiration" name="requires_expiration" required
            class="w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600">
            <option value="1"
                @selected((string) old('requires_expiration', isset($product) ? (int) $product->requires_expiration : 0) === '1')>
                Required
            </option>
            <option value="0"
                @selected((string) old('requires_expiration', isset($product) ? (int) $product->requires_expiration : 0) === '0')>
                Not Required
            </option>
        </select>
        @error('requires_expiration')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="status" class="mb-1 block text-sm font-medium text-gray-700">Status</label>
        <select id="status" name="status" required
            class="w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600">
            <option value="active"
                @selected(old('status', $product->status ?? 'active') === 'active')>
                Active
            </option>
            <option value="inactive"
                @selected(old('status', $product->status ?? '') === 'inactive')>
                Inactive
            </option>
        </select>
        @error('status')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>
