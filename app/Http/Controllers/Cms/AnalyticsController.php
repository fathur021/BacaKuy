<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AnalyticsController extends Controller
{
    /**
     * Display traffic metrics calculated from the database.
     */
    public function analytics(): View
    {
        $publishedCount = Post::where('status', 'publish')->count();

        $metrics = [
            ['label' => 'Artikel Terbit', 'value' => (string) $publishedCount, 'change' => 'Dari seluruh naskah'],
            ['label' => 'Komentar Tayang', 'value' => (string) Comment::where('status', 'approved')->count(), 'change' => 'Sudah disetujui redaksi'],
            ['label' => 'Pembaca Terdaftar', 'value' => (string) User::where('role', 'pembaca')->count(), 'change' => 'Akun dengan peran pembaca'],
            ['label' => 'Kanal Aktif', 'value' => (string) Category::count(), 'change' => 'Kategori yang terdaftar'],
        ];

        $sources = Category::withCount([
            'posts as articles_count' => fn ($query) => $query->where('posts.status', 'publish'),
        ])
            ->get()
            ->map(fn (Category $category): array => [
                'label' => $category->name,
                'value' => $publishedCount > 0
                    ? (int) round($category->articles_count / $publishedCount * 100)
                    : 0,
            ])
            ->filter(fn (array $source): bool => $source['value'] > 0)
            ->values()
            ->all();

        $topPosts = Post::where('status', 'publish')
            ->with('category')
            ->latest('published_at')
            ->take(5)
            ->get(['id', 'title', 'category_id', 'published_at']);

        return view('cms.analytics', compact('metrics', 'sources', 'topPosts'));
    }

    /**
     * Stream the analytics report as CSV.
     */
    public function exportAnalytics(): StreamedResponse
    {
        return response()->streamDownload(function (): void {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, ['Judul', 'Kategori', 'Status', 'Diterbitkan', 'Komentar Disetujui']);

            Post::with('category')
                ->withCount(['comments as approved_comments' => fn ($query) => $query->where('status', 'approved')])
                ->latest('published_at')
                ->chunk(100, function ($posts) use ($handle): void {
                    foreach ($posts as $post) {
                        fputcsv($handle, [
                            $post->title,
                            $post->category?->name ?? 'Umum',
                            $post->status,
                            $post->published_at?->format('Y-m-d') ?? '-',
                            $post->approved_comments,
                        ]);
                    }
                });

            fclose($handle);
        }, 'laporan-bacakuy.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
