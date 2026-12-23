<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center rounded-lg border border-transparent bg-green-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-green-800 focus:ring-2 focus:ring-green-600 focus:ring-offset-2 active:bg-green-900 disabled:cursor-not-allowed disabled:opacity-50']) }}>
    {{ $slot }}
</button>
