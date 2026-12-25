<?php

namespace App\Notifications;

use App\Models\LetterRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewLetterRequestNotification extends Notification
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
        $url = url('/letter-requests/' . $this->letterRequest->id);

        return (new MailMessage)
                    ->subject('Permohonan Surat Pengantar Baru')
                    ->greeting('Halo Admin,')
                    ->line('Ada permohonan surat pengantar baru yang perlu ditinjau.')
                    ->line('**Detail Pemohon:**')
                    ->line('Nama: ' . $this->letterRequest->name)
                    ->line('No. KTP: ' . $this->letterRequest->ktp_number)
                    ->line('Email: ' . $this->letterRequest->email)
                    ->line('Keperluan: ' . $this->letterRequest->purpose)
                    ->action('Lihat Permohonan', $url)
                    ->line('Silakan segera tinjau dan proses permohonan ini.');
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
            'name' => $this->letterRequest->name,
        ];
    }
}
