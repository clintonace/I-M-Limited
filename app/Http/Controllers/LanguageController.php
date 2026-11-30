<?php

namespace App\Http\Controllers;

class LanguageController extends Controller
{
    /**
     * Save the chosen language in the session and return to the previous page.
     */
    public function switch(string $locale)
    {
        abort_unless(in_array($locale, config('app.available_locales', []), true), 404);

        session(['locale' => $locale]);

        return redirect()->back();
    }
}
