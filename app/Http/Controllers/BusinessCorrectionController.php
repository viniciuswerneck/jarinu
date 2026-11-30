<?php

namespace App\Http\Controllers;

use App\Enums\BusinessCorrectionStatus;
use App\Enums\BusinessStatus;
use App\Models\Business;
use App\Models\BusinessCorrection;
use App\Notifications\NewBusinessCorrection;
use App\Support\AdminNotifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class BusinessCorrectionController extends Controller
{
    public function store(Request $request, Business $business): RedirectResponse
    {
        abort_unless($business->status === BusinessStatus::PUBLISHED, 404);

        try {
            $validated = $request->validateWithBag('correction', [
                'message' => ['required', 'string', 'min:10', 'max:2000'],
                'name' => ['nullable', 'string', 'max:100'],
                'contact' => ['nullable', 'string', 'max:150'],
            ], [
                'message.required' => 'Conte o que está errado.',
                'message.min' => 'Escreva um pouco mais, para a gente entender o que corrigir.',
                'message.max' => 'A mensagem pode ter até 2000 caracteres.',
            ]);
        } catch (ValidationException $exception) {
            throw $exception->redirectTo(route('guide.show', $business).'#dados-corretos');
        }

        $correction = BusinessCorrection::query()->create([
            'business_id' => $business->id,
            'user_id' => $request->user()?->id,
            'message' => $validated['message'],
            'name' => $validated['name'] ?? null,
            'contact' => $validated['contact'] ?? null,
            'ip_address' => $request->ip(),
            'status' => BusinessCorrectionStatus::PENDING,
        ]);

        AdminNotifier::notify(new NewBusinessCorrection($correction));

        return redirect()->to(route('guide.show', $business).'#dados-corretos')
            ->with('correction_status', 'Obrigado por avisar! Vamos conferir e corrigir.');
    }
}
