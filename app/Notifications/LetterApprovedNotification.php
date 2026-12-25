<?php

namespace App\Notifications;

use App\Models\LetterRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LetterApprovedNotification extends Notification
{
    use Queueable;

    protected $letterRequest;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(LetterRequest $letterRequest)
    {
        $this->letterRequest = $letterRequest;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->subject('Surat Pengantar Anda Telah Disetujui')
                    ->greeting('Halo ' . $this->letterRequest->name . ',')
                    ->line('Permohonan surat pengantar Anda telah disetujui!')
                    ->line('**Nomor Surat:** ' . $this->letterRequest->letter_number)
                    ->line('**Keperluan:** ' . $this->letterRequest->purpose)
                    ->line('Silakan datang ke kantor RT untuk mengambil surat pengantar Anda.')
                    ->line('Jangan lupa membawa KTP asli sebagai identitas.')
                    ->line('Terima kasih.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            'letter_request_id' => $this->letterRequest->id,
            'letter_number' => $this->letterRequest->letter_number,
        ];
    }
}
