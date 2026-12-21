@if ($errors->any())
    <div class="rounded-lg border border-red-200 bg-red-50 p-4">
        <p class="font-medium text-red-800">
            Please correct the following errors:
        </p>

        <ul class="mt-2 list-inside list-disc text-sm text-red-700">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
