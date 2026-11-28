<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\StaticPage;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    /**
     * Display a published static page.
     */
    public function show(StaticPage $staticPage): View
    {
        abort_unless($staticPage->status === 'publish', 404);

        return view('static-pages.show', ['page' => $staticPage]);
    }
}
