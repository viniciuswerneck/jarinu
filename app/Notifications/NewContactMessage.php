<?php

namespace App\Notifications;

use App\Models\ContactMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\HtmlString;

class NewContactMessage extends Notification implements ShouldQueue
{
    use Queueable;

    /** Se a mensagem for apagada antes do envio, descarta o e-mail. */
    public bool $deleteWhenMissingModels = true;

    public int $tries = 3;

    /** @var list<int> */
    public array $backoff = [60, 300];

    public function __construct(public ContactMessage $contact) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("Contato: {$this->contact->subject->label()} — {$this->contact->name}")
            ->replyTo($this->contact->email, $this->contact->name)
            ->greeting('Nova mensagem pelo formulário de contato')
            ->line("De: {$this->contact->name} <{$this->contact->email}>")
            ->line("Assunto: {$this->contact->subject->label()}")
            ->line(new HtmlString(nl2br(e($this->contact->message))))
            ->action('Ver no admin', route('admin.contacts.index'))
            ->line('Para responder, use "Responder" no seu e-mail: a resposta vai direto para quem escreveu.');
    }
}
