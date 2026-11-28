<aside class="sticky top-0 flex h-screen w-60 shrink-0 flex-col justify-between bg-primary text-white">
    <div class="overflow-y-auto px-4 py-5">
        <a href="{{ url('/') }}" class="flex items-center gap-space-sm px-2">
            <x-ui.book-logo class="h-7 w-7 text-on-primary" />
            <span class="flex flex-col">
                <span class="font-headline text-lg font-bold leading-none">BacaKuy</span>
                <span class="mt-1 text-[9px] uppercase tracking-widest text-on-primary-container">Redaksi CMS</span>
            </span>
        </a>

        @php
            $links = [
                ['Utama', [
                    ['dashboard', 'dashboard', 'Overview', route('dashboard')],
                    ['posts.*', 'article', 'Artikel', route('posts.index')],
                    ['reviews.*', 'rate_review', 'Review Redaksi', route('reviews.index')],
                ]],
                ['Publikasi', [
                    ['categories.*', 'folder', 'Kategori', route('categories.index')],
                    ['cms.tags', 'tag', 'Tagar', route('cms.tags')],
                    ['cms.media', 'photo_library', 'Pustaka Media', route('cms.media')],
                ]],
                ['Interaksi & Tim', [
                    ['cms.comments', 'chat_bubble', 'Komentar', route('cms.comments')],
                    ['cms.analytics', 'analytics', 'Analisis Trafik', route('cms.analytics')],
                    ['cms.team', 'group', 'Manajemen Tim', route('cms.team')],
                ]],
                ['Sistem', [
                    ['cms.pages', 'pages', 'Halaman Statis', route('cms.pages')],
                    ['cms.settings', 'settings', 'Pengaturan Portal', route('cms.settings')],
                ]],
            ];
        @endphp

        @foreach ($links as [$group, $items])
            <p class="mb-space-xs mt-space-lg px-3 text-[9px] font-bold uppercase tracking-widest text-on-primary-container">{{ $group }}</p>
            <ul class="space-y-0.5">
                @foreach ($items as [$pattern, $icon, $label, $url])
                    <li>
                        <a href="{{ $url }}" class="flex items-center gap-2 rounded px-3 py-2 text-xs font-medium transition {{ request()->routeIs($pattern) ? 'bg-primary-container text-white' : 'text-on-primary-container hover:bg-primary-container hover:text-white' }}">
                            <span class="material-symbols-outlined text-base">{{ $icon }}</span>
                            {{ $label }}
                        </a>
                    </li>
                @endforeach
            </ul>
        @endforeach
    </div>

    <div class="border-t border-primary-container p-4">
        <div class="flex items-center gap-space-sm">
            <div class="flex h-9 w-9 items-center justify-center rounded-full bg-secondary text-xs font-bold text-on-secondary">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <div class="min-w-0">
                <p class="truncate text-xs font-semibold text-white">{{ Auth::user()->name }}</p>
                <p class="truncate text-[10px] text-on-primary-container">{{ Auth::user()->email }}</p>
            </div>
        </div>
    </div>
</aside>
