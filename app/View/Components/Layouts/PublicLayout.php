<?php

namespace App\View\Components\Layouts;

use App\Models\Category;
use App\Models\Post;
use App\Models\SiteSetting;
use App\Models\StaticPage;
use Illuminate\Support\Collection;
use Illuminate\View\Component;
use Illuminate\View\View;

class PublicLayout extends Component
{
    /**
     * @var Collection<int, Category>
     */
    public Collection $categories;

    /**
     * @var Collection<int, StaticPage>
     */
    public Collection $staticPages;

    /**
     * @var Collection<string, SiteSetting>
     */
    public Collection $siteSettings;

    public ?Post $kilasBerita;

    /**
     * @param  Collection<int, Category>|null  $categories
     */
    public function __construct(?Collection $categories = null)
    {
        $this->categories = $categories ?? Category::query()->orderBy('name')->get();
        $this->kilasBerita = Post::query()
            ->where('status', 'publish')
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->first();
        $this->staticPages = StaticPage::query()
            ->where('status', 'publish')
            ->orderBy('location')
            ->orderBy('title')
            ->get();
        $this->siteSettings = SiteSetting::query()
            ->orderBy('group')
            ->orderBy('sort_order')
            ->get()
            ->keyBy('key');
    }

    /**
     * Get the view / contents that represents the component.
     */
    public function render(): View
    {
        return view('layouts.public');
    }
}
