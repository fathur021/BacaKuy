<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center gap-1 rounded bg-secondary px-space-md py-space-sm text-[11px] font-bold uppercase tracking-wider text-on-secondary transition hover:bg-secondary-container hover:text-on-secondary-container focus:outline-none focus:ring-2 focus:ring-secondary focus:ring-offset-2']) }}>
    {{ $slot }}
</button>
