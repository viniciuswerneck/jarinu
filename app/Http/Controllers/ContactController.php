<?php

namespace App\Http\Controllers;

use App\Enums\ContactMessageStatus;
use App\Enums\ContactSubject;
use App\Models\ContactMessage;
use App\Notifications\NewContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ContactController extends Controller
{
    public const SUCCESS = 'Recebemos sua mensagem! Respondemos no e-mail informado.';

    public function create(): View
    {
        return view('contact.create', ['subjects' => ContactSubject::cases()]);
    }

    public function store(Request $request): RedirectResponse
    {
        // Campo escondido: só robôs preenchem. Finge sucesso e não grava nada.
        if (filled($request->input('website'))) {
            return redirect()->route('contact.create')->with('status', self::SUCCESS);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:150'],
            'subject' => ['required', Rule::enum(ContactSubject::class)],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ], [
            'name.required' => 'Informe seu nome.',
            'email.required' => 'Informe seu e-mail para podermos responder.',
            'email.email' => 'Este e-mail não parece válido.',
            'subject.required' => 'Escolha um assunto.',
            'subject.enum' => 'Escolha um assunto da lista.',
            'message.required' => 'Escreva sua mensagem.',
            'message.min' => 'Escreva um pouco mais, para a gente entender.',
            'message.max' => 'A mensagem pode ter até 3000 caracteres.',
        ]);

        $contact = ContactMessage::query()->create([
            ...$validated,
            'user_id' => $request->user()?->id,
            'ip_address' => $request->ip(),
            'status' => ContactMessageStatus::NEW,
        ]);

        Notification::route('mail', config('mail.contact_address') ?: config('mail.from.address'))
            ->notify(new NewContactMessage($contact));

        return redirect()->route('contact.create')->with('status', self::SUCCESS);
    }
}
