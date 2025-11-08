<?php
namespace App\Mail;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use PDF;

class BookingReceipt extends Mailable
{
    use Queueable, SerializesModels;

    public Booking $booking;

    public function __construct(Booking $booking) { $this->booking = $booking; }

    public function build()
    {
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('emails.booking_receipt_pdf', ['booking'=>$this->booking]);
        return $this->subject('Comprobante de reserva - Piscina Municipal')
                    ->view('emails.booking_receipt') // html email
                    ->attachData($pdf->output(), "comprobante_reserva_{$this->booking->id}.pdf", [
                        'mime' => 'application/pdf',
                    ]);
    }
}
