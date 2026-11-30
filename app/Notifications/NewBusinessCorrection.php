<?php

namespace App\Notifications;

use App\Models\BusinessCorrection;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class NewBusinessCorrection extends Notification implements ShouldQueue
{
    use Queueable;

    /** Se a avaliação/correção for apagada antes do envio, descarta o e-mail. */
    public bool $deleteWhenMissingModels = true;

    public int $tries = 3;

    /** @var list<int> */
    public array $backoff = [60, 300];

    public function __construct(public BusinessCorrection $correction) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $business = $this->correction->business;
        $from = collect([$this->correction->name, $this->correction->contact])->filter()->implode(' · ');

        return (new MailMessage)
            ->subject("Correção reportada em {$business->name}")
            ->greeting('Alguém avisou que há dados errados')
            ->line('"'.Str::limit($this->correction->message, 500).'"')
            ->when($from !== '', fn (MailMessage $mail) => $mail->line("Enviado por: {$from}"))
            ->action('Ver correções', url('/admin/corrections'));
    }
}
