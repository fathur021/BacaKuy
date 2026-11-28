<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    /** @var array<string, int> */
    private const URUTAN_GRUP = [
        'identity' => 1,
        'meta' => 2,
        'footer' => 3,
    ];

    /**
     * Show the portal settings form.
     */
    public function edit(): View
    {
        $urutanGrup = self::URUTAN_GRUP;

        $settings = SiteSetting::query()
            ->get()
            ->sortBy(fn (SiteSetting $setting): array => [
                $urutanGrup[$setting->group] ?? 99,
                $setting->sort_order,
                $setting->id,
            ])
            ->values();

        return view('cms.settings', compact('settings'));
    }

    /**
     * Update the portal settings.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'settings' => ['required', 'array'],
            'settings.*.label' => ['required', 'string', 'max:150'],
            'settings.*.value' => ['nullable', 'string', 'max:1000'],
        ]);

        foreach ($validated['settings'] as $id => $setting) {
            SiteSetting::query()->whereKey($id)->update([
                'label' => $setting['label'],
                'value' => $setting['value'] ?? null,
            ]);
        }

        return redirect()->route('cms.settings')->with('success', 'Pengaturan portal diperbarui.');
    }
}
