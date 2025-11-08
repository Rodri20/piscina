<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\BookingReceipt;

class NiubizWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $payload = $request->all();

        $orderId = data_get($payload, 'order.id') ?? data_get($payload, 'orderId');
        $txnStatus = data_get($payload, 'transaction.status') ?? data_get($payload, 'status');
        $txnId = data_get($payload, 'transaction.id') ?? data_get($payload, 'transactionId');

        if (!$orderId) {
            return response()->json(['ok' => false, 'message' => 'orderId not found'], 400);
        }

        if (preg_match('/BOOK-(\d+)-/', $orderId, $m)) {
            $bookingId = intval($m[1]);
        } else {
            return response()->json(['ok' => false, 'message' => 'invalid order id format'], 400);
        }

        DB::transaction(function () use ($bookingId, $txnStatus, $txnId, $payload) {
            $booking = Booking::find($bookingId);
            if (!$booking) return;

            $payment = $booking->payments()->latest()->first();
            if (!$payment) {
                $payment = $booking->payments()->create([
                    'amount' => $booking->total_amount,
                    'status' => 'pending',
                    'raw_response' => $payload
                ]);
            }

            $approvedStates = ['APPROVED', 'AUTHORIZED', 'PAID', 'SUCCESS'];
            $failedStates = ['REJECTED', 'FAILED', 'CANCELLED'];

            if (in_array(strtoupper($txnStatus), $approvedStates)) {
                $payment->update(['status' => 'approved', 'transaction_id' => $txnId, 'raw_response' => $payload]);
                $booking->update(['status' => 'paid']);

                Mail::to($booking->main_email)->send(new BookingReceipt($booking));

            } elseif (in_array(strtoupper($txnStatus), $failedStates)) {
                $payment->update(['status' => 'failed', 'transaction_id' => $txnId, 'raw_response' => $payload]);
                $booking->update(['status' => 'pending']);

                $timeSlot = $booking->timeSlot()->lockForUpdate()->first();
                if ($timeSlot) {
                    $timeSlot->available_capacity = min(
                        $timeSlot->max_capacity,
                        $timeSlot->available_capacity + (1 + $booking->guests_count)
                    );
                    $timeSlot->save();
                }

            } else {
                $payment->update(['raw_response' => $payload]);
            }
        });

        return response()->json(['ok' => true]);
    }
}
