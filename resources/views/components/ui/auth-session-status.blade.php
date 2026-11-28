@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'mb-space-md border-l-2 border-secondary bg-surface-container px-space-sm py-space-xs text-xs font-semibold text-on-surface']) }}>
        {{ $status }}
    </div>
@endif
