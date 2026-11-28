@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-[11px] font-bold uppercase tracking-wider text-on-surface-variant']) }}>
    {{ $value ?? $slot }}
</label>
