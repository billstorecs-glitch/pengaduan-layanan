<?php
namespace App\Mail;

use App\Models\Pengaduan;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;
use Barryvdh\DomPDF\Facade\Pdf;

class JawabanPengaduanDikirim extends Mailable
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
            subject: 'Jawaban Pengaduan Layanan - BPMSPH',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.jawaban-pengaduan',
        );
    }

    public function attachments(): array
    {
        $pdf = Pdf::loadView(
            'admin.pengaduan.pdf-jawaban',
            ['pengaduan' => $this->pengaduan]
        );

        return [
            Attachment::fromData(
                fn () => $pdf->output(),
                'Jawaban-Pengaduan-' . $this->pengaduan->id . '.pdf'
            )->withMime('application/pdf'),
        ];
    }
}