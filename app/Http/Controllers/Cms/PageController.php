<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\StaticPage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PageController extends Controller
{
    /**
     * Display the list of static pages.
     */
    public function index(): View
    {
        $pages = StaticPage::latest()->get();

        return view('cms.pages.index', compact('pages'));
    }

    /**
     * Show the form for creating a static page.
     */
    public function create(): View
    {
        $page = new StaticPage(['location' => 'Institusi Redaksi', 'status' => 'draft']);
        $formAction = route('cms.pages.store');

        return view('cms.pages.form', compact('page', 'formAction'));
    }

    /**
     * Store a newly created static page.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateRequest($request);
        $slug = Str::slug($validated['title']);

        if (StaticPage::where('slug', $slug)->exists()) {
            throw ValidationException::withMessages(['title' => 'Judul halaman ini sudah digunakan.']);
        }

        StaticPage::create($validated + ['slug' => $slug]);

        return redirect()->route('cms.pages')->with('success', 'Halaman statis ditambahkan.');
    }

    /**
     * Show the form for editing a static page.
     */
    public function edit(StaticPage $staticPage): View
    {
        $page = $staticPage;
        $formAction = route('cms.pages.update', $page);

        return view('cms.pages.form', compact('page', 'formAction'));
    }

    /**
     * Update the given static page.
     */
    public function update(Request $request, StaticPage $staticPage): RedirectResponse
    {
        $validated = $this->validateRequest($request);
        $slug = Str::slug($validated['title']);

        if (StaticPage::where('slug', $slug)->whereKeyNot($staticPage->id)->exists()) {
            throw ValidationException::withMessages(['title' => 'Judul halaman ini sudah digunakan.']);
        }

        $staticPage->update($validated + ['slug' => $slug]);

        return redirect()->route('cms.pages')->with('success', 'Halaman statis diperbarui.');
    }

    /**
     * Delete the given static page.
     */
    public function destroy(StaticPage $staticPage): RedirectResponse
    {
        $staticPage->delete();

        return redirect()->route('cms.pages')->with('success', 'Halaman statis dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateRequest(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:100'],
            'status' => ['required', 'in:publish,draft'],
            'body' => ['nullable', 'string'],
        ]);
    }
}
