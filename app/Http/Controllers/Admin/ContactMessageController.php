<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContactMessageStatus;
use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'status' => ['nullable', Rule::enum(ContactMessageStatus::class)],
        ]);
        $status = ContactMessageStatus::tryFrom($filters['status'] ?? '') ?? ContactMessageStatus::NEW;

        $messages = ContactMessage::query()
            ->with(['user:id,name,email', 'answerer:id,name'])
            ->where('status', $status)
            ->when($status === ContactMessageStatus::NEW, fn ($query) => $query->oldest(), fn ($query) => $query->latest('answered_at'))
            ->paginate(15)
            ->withQueryString();

        return view('admin.contacts.index', [
            'messages' => $messages,
            'status' => $status,
            'counts' => ContactMessage::query()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
        ]);
    }

    public function answer(Request $request, ContactMessage $message): RedirectResponse
    {
        if ($message->status === ContactMessageStatus::ANSWERED) {
            return back()->with('error', 'Esta mensagem já foi marcada como respondida.');
        }

        $message->update([
            'status' => ContactMessageStatus::ANSWERED,
            'answered_by' => $request->user()->id,
            'answered_at' => now(),
        ]);

        return back()->with('status', "Mensagem de {$message->name} marcada como respondida.");
    }

    public function destroy(ContactMessage $message): RedirectResponse
    {
        $message->delete();

        return back()->with('status', "Mensagem de {$message->name} apagada.");
    }
}
