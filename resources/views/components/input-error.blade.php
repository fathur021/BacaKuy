@props(['messages'])

@if ($messages)
    <ul {{ $attributes->merge(['class' => 'mt-space-xs space-y-1 text-[11px] font-medium text-secondary']) }}>
        @foreach ((array) $messages as $message)
            <li>{{ $message }}</li>
        @endforeach
    </ul>
@endif
