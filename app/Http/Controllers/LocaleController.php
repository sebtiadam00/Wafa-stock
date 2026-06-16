<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;

class LocaleController extends Controller
{
    private const SUPPORTED_LOCALES = ['fr', 'en', 'ar'];

    public function switch(string $locale): RedirectResponse
    {
        if (! in_array($locale, self::SUPPORTED_LOCALES, true)) {
            $locale = 'fr';
        }

        session(['locale' => $locale]);

        return back();
    }
}
