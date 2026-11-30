<?php

namespace App\Notifications;

use App\Models\BusinessReview;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class NewBusinessReview extends Notification implements ShouldQueue
{
    use Queueable;

    /** Se a avaliação/correção for apagada antes do envio, descarta o e-mail. */
    public bool $deleteWhenMissingModels = true;

    public int $tries = 3;

    /** @var list<int> */
    public array $backoff = [60, 300];

    public function __construct(public BusinessReview $review) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $business = $this->review->business;
        $stars = str_repeat('★', $this->review->rating).str_repeat('☆', 5 - $this->review->rating);

        return (new MailMessage)
            ->subject("Nova avaliação em {$business->name}")
            ->greeting('Nova avaliação para moderar')
            ->line("{$this->review->user?->name} avaliou {$business->name}: {$stars}")
            ->when($this->review->comment, fn (MailMessage $mail) => $mail->line('"'.Str::limit((string) $this->review->comment, 300).'"'))
            ->action('Moderar avaliações', url('/admin/reviews'))
            ->line('A avaliação só aparece no site depois de aprovada.');
    }
}
