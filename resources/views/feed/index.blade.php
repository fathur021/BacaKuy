{!! '<?xml version="1.0" encoding="UTF-8" ?>' !!}
<rss version="2.0">
    <channel>
        <title>{{ $judul }}</title>
        <link>{{ url('/') }}</link>
        <description>Portal berita digital BacaKuy.</description>
        <language>id-ID</language>
        @foreach ($posts as $post)
            <item>
                <title>{{ $post->title }}</title>
                <link>{{ route('articles.show', $post) }}</link>
                <guid isPermaLink="true">{{ route('articles.show', $post) }}</guid>
                <pubDate>{{ $post->published_at?->toRfc2822String() }}</pubDate>
                <category>{{ $post->category?->name ?? 'Umum' }}</category>
                <description>{{ \Illuminate\Support\Str::limit(strip_tags($post->content), 300) }}</description>
            </item>
        @endforeach
    </channel>
</rss>
