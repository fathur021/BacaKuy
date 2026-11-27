@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'block w-full rounded border-surface-variant bg-surface-container-lowest px-space-sm py-2 text-sm text-on-surface placeholder:text-outline focus:border-secondary focus:ring-secondary']) }}>
