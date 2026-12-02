<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LanguageController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'locale' => ['required', 'in:id,en'],
            'return_to' => ['nullable', 'string', 'max:2048'],
        ]);

        $request->session()->put('locale', $validated['locale']);

        $returnTo = $validated['return_to'] ?? '/';
        if (! str_starts_with($returnTo, '/') || str_starts_with($returnTo, '//') || str_contains($returnTo, '\\')) {
            $returnTo = '/';
        }

        return redirect($returnTo);
    }
}
