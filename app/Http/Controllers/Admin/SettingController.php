<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public const KEYS = ['contact_email', 'google_analytics_id', 'instagram_url', 'facebook_url', 'whatsapp', 'announcement_enabled', 'announcement_text'];

    public function edit(): View
    {
        return view('admin.settings.edit', [
            'settings' => collect(self::KEYS)->mapWithKeys(fn (string $key) => [$key => Setting::get($key)])->all(),
            'envContactEmail' => config('mail.contact_address') ?: config('mail.from.address'),
            'envAnalyticsId' => config('services.google_analytics.id'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'contact_email' => ['nullable', 'email', 'max:150'],
            'google_analytics_id' => ['nullable', 'regex:'.Setting::ANALYTICS_PATTERN],
            'instagram_url' => ['nullable', 'url:https', 'max:255'],
            'facebook_url' => ['nullable', 'url:https', 'max:255'],
            'whatsapp' => ['nullable', 'string', 'max:30', 'regex:/^[\d\s()+-]{10,}$/'],
            'announcement_enabled' => ['nullable', 'boolean'],
            'announcement_text' => ['nullable', 'string', 'max:160', 'required_if_accepted:announcement_enabled'],
        ], [
            'contact_email.email' => 'Informe um e-mail válido.',
            'google_analytics_id.regex' => 'O ID do Google Analytics 4 começa com G-, por exemplo G-ABC123XYZ.',
            'instagram_url.url' => 'Use o endereço completo, começando com https://.',
            'facebook_url.url' => 'Use o endereço completo, começando com https://.',
            'whatsapp.regex' => 'Informe o número com DDD, por exemplo (11) 99999-0000.',
            'announcement_text.max' => 'O aviso pode ter até 160 caracteres.',
            'announcement_text.required_if_accepted' => 'Escreva o texto do aviso ou desligue-o.',
        ]);

        foreach (self::KEYS as $key) {
            Setting::put($key, $key === 'announcement_enabled' ? ($request->boolean($key) ? '1' : null) : ($validated[$key] ?? null));
        }

        return redirect()->route('admin.settings.edit')->with('status', 'Configurações salvas.');
    }
}
