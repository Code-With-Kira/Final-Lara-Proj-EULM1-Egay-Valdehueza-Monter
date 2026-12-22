<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center rounded-lg border border-transparent bg-red-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-red-800 focus:ring-2 focus:ring-red-600 focus:ring-offset-2 active:bg-red-900 disabled:cursor-not-allowed disabled:opacity-50']) }}>
    {{ $slot }}
</button>
