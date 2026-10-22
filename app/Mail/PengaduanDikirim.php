<?php

namespace App\Mail;

use App\Models\Pengaduan;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Barryvdh\DomPDF\Facade\Pdf;

class PengaduanDikirim extends Mailable
{
    use Queueable, SerializesModels;

    public Pengaduan $pengaduan;

    public function __construct(Pengaduan $pengaduan)
    {
        $this->pengaduan = $pengaduan;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Bukti Pengaduan Layanan - BPMSPH',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.pengaduan-dikirim',
        );
    }

    public function attachments(): array
    {
        $pdf = Pdf::loadView(
            'admin.pengaduan.pdf',
            ['pengaduan' => $this->pengaduan]
        );

        return [
            \Illuminate\Mail\Mailables\Attachment::fromData(
                fn () => $pdf->output(),
                'Pengaduan-'.$this->pengaduan->nama.'.pdf'
            )->withMime('application/pdf'),
        ];
    }
}