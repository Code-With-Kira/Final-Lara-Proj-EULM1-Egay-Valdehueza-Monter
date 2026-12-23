<div class="space-y-5">
    <div>
        <label for="supplier_code" class="mb-1 block text-sm font-medium text-gray-700">
            Supplier Code
        </label>
        <input id="supplier_code" name="supplier_code" type="text"
            value="{{ old('supplier_code', $supplier->supplier_code ?? '') }}"
            required
            class="w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600">
        @error('supplier_code')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="name" class="mb-1 block text-sm font-medium text-gray-700">
            Supplier Name
        </label>
        <input id="name" name="name" type="text"
            value="{{ old('name', $supplier->name ?? '') }}"
            required
            class="w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600">
        @error('name')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="contact_person" class="mb-1 block text-sm font-medium text-gray-700">
            Contact Person
        </label>
        <input id="contact_person" name="contact_person" type="text"
            value="{{ old('contact_person', $supplier->contact_person ?? '') }}"
            class="w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600">
        @error('contact_person')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="email" class="mb-1 block text-sm font-medium text-gray-700">
                Email Address
            </label>
            <input id="email" name="email" type="email"
                value="{{ old('email', $supplier->email ?? '') }}"
                class="w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600">
            @error('email')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="phone" class="mb-1 block text-sm font-medium text-gray-700">
                Phone Number
            </label>
            <input id="phone" name="phone" type="text"
                value="{{ old('phone', $supplier->phone ?? '') }}"
                class="w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600">
            @error('phone')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="address" class="mb-1 block text-sm font-medium text-gray-700">
            Address
        </label>
        <textarea id="address" name="address" rows="3"
            class="w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600">{{ old('address', $supplier->address ?? '') }}</textarea>
        @error('address')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="notes" class="mb-1 block text-sm font-medium text-gray-700">
            Notes
        </label>
        <textarea id="notes" name="notes" rows="3"
            class="w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600">{{ old('notes', $supplier->notes ?? '') }}</textarea>
        @error('notes')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="status" class="mb-1 block text-sm font-medium text-gray-700">
            Status
        </label>
        <select id="status" name="status" required
            class="w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600">
            <option value="active"
                @selected(old('status', $supplier->status ?? 'active') === 'active')>
                Active
            </option>
            <option value="inactive"
                @selected(old('status', $supplier->status ?? '') === 'inactive')>
                Inactive
            </option>
        </select>
        @error('status')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>
