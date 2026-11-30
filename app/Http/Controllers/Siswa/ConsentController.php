<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ConsentController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        if ($request->user()->consent_at) {
            return redirect()->route('siswa.dashboard');
        }

        return view('siswa.consent', [
            'disclaimer' => config('adventure.disclaimer'),
            'privacyNotice' => config('adventure.reflection_privacy_notice'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate(['agree' => ['accepted']], [
            'agree.accepted' => 'Kamu perlu menyetujui sebelum melanjutkan.',
        ]);

        $request->user()->forceFill(['consent_at' => now()])->save();

        return redirect()->route('siswa.dashboard');
    }
}