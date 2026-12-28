<?php

namespace App\Mail;

use App\Models\ImportantDay;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ImportantDayReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public ImportantDay $event,
        public User $recipient,
        public int $daysBefore = 1,
    ) {
    }

    public function envelope(): Envelope
    {
        $tanggalShort = $this->event->tanggal->locale('id')->translatedFormat('d M Y');
        $prefix = match (true) {
            $this->daysBefore === 0 => 'Info Acara Hari Ini',
            $this->daysBefore === 1 => 'Pengingat Besok',
            default => "Pengingat {$this->daysBefore} Hari Lagi",
        };

        return new Envelope(
            subject: "{$prefix}: {$this->event->nama_acara} ({$tanggalShort}) - SIAPEL",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.important-day-reminder',
        );
    }
}
