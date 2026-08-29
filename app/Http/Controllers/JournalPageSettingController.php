<?php

namespace App\Http\Controllers;

use App\Models\HomePageSetting;
use Illuminate\Http\Request;
use Inertia\Inertia;

class JournalPageSettingController extends Controller
{
    public function edit()
    {
        $settings = HomePageSetting::singleton();

        return Inertia::render('Admin/JournalPage/Edit', [
            'settings' => [
                'journal_page_eyebrow' => $settings->journal_page_eyebrow,
                'journal_page_title' => $settings->journal_page_title,
                'journal_page_description' => $settings->journal_page_description,
            ],
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'journal_page_eyebrow' => ['nullable', 'string', 'max:100'],
            'journal_page_title' => ['nullable', 'string', 'max:255'],
            'journal_page_description' => ['nullable', 'string'],
        ]);

        HomePageSetting::singleton()->update($validated);

        return redirect()->route('admin.journal-page.edit')->with('message', 'Pengaturan halaman jurnal berhasil diperbarui.');
    }
}
