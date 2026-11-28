<x-layouts.public-layout :title="$page->title">

    <section class="mx-auto w-full max-w-[1360px] px-margin-mobile py-space-xl lg:px-margin">
        <div class="flex flex-wrap items-center justify-between gap-space-sm">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-space-xs text-[11px] font-bold uppercase tracking-wider text-secondary transition hover:underline">
                &larr; Kembali ke Beranda
            </a>
            <span class="text-[11px] font-bold uppercase tracking-widest text-outline">{{ $page->location }}</span>
        </div>

        <article class="mx-auto mt-space-lg max-w-3xl">
            <span class="text-[11px] font-bold uppercase tracking-widest text-secondary">Halaman BacaKuy</span>
            <h1 class="mt-space-xs font-headline text-4xl leading-tight text-primary sm:text-5xl">{{ $page->title }}</h1>
            <div class="mt-space-md h-1 w-20 bg-secondary"></div>

            @if ($page->body)
                <div class="mt-space-lg font-headline text-base leading-loose text-on-surface">
                    {!! nl2br(e($page->body)) !!}
                </div>
            @else
                <p class="mt-space-lg text-sm text-on-surface-variant">
                    Isi halaman ini belum ditambahkan oleh redaksi.
                </p>
            @endif
        </article>
    </section>
</x-layouts.public-layout>
