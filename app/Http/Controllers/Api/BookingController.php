<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\BookingGuest;
use App\Models\Payment;
use App\Models\TimeSlot;
use App\Services\NiubizService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Mail;
use App\Mail\BookingReceipt;

class BookingController extends Controller
{
    protected NiubizService $niubiz;
    public function __construct(NiubizService $niubiz) { $this->niubiz = $niubiz; }

    public function availableTimeSlots(Request $req)
    {
        $date = $req->query('date');
        $q = TimeSlot::with('serviceType')->where('status','active');
        if($date) $q->where('date',$date);
        return $q->orderBy('start_time')->get();
    }

    public function store(StoreBookingRequest $r)
    {
        $data = $r->validated();
        $guests = $data['guests'] ?? [];
        $guestsCount = count($guests);
        // DB transaction + lock to avoid overbooking
        return DB::transaction(function() use($data, $guests, $guestsCount) {
            $timeSlot = TimeSlot::where('id',$data['time_slot_id'])->lockForUpdate()->firstOrFail();

            $requiredSeats = 1 + $guestsCount;
            if($timeSlot->available_capacity < $requiredSeats) {
                return response()->json(['message'=>'No hay cupos suficientes en ese horario'], 422);
            }

            // calcular total
            $servicePrice = $timeSlot->serviceType->price;
            $total = ($requiredSeats) * $servicePrice;

            $booking = Booking::create([
                'time_slot_id' => $timeSlot->id,
                'user_id' => null, // no require user account
                'main_name' => $data['main_name'],
                'main_dni' => $data['main_dni'],
                'main_email' => $data['main_email'],
                'main_phone' => $data['main_phone'] ?? null,
                'guests_count' => $guestsCount,
                'total_amount' => $total,
                'status' => 'pending',
            ]);

            // guests
            foreach($guests as $g) {
                BookingGuest::create([
                    'booking_id' => $booking->id,
                    'name' => $g['name'],
                    'dni' => $g['dni'] ?? null,
                    'age' => $g['age'] ?? null
                ]);
            }

            // decrement capacity
            $timeSlot->available_capacity -= $requiredSeats;
            $timeSlot->save();

            // create payment record pending
            $payment = Payment::create([
                'booking_id' => $booking->id,
                'amount' => $total,
                'status' => 'pending'
            ]);

            // create Niubiz order
            $orderId = 'BOOK-' . $booking->id . '-' . Str::random(6);
            $payload = $this->niubiz->buildOrderPayload($orderId, (float)$total);

            try {
                $resp = $this->niubiz->createTransaction($payload);
            } catch (\Exception $e) {
                // rollback will occur automatically if exception thrown
                // but we prefer to return user-friendly msg
                return response()->json(['message'=>'Error al crear transacción de pago','error'=>$e->getMessage()], 500);
            }

            // example: depends on Niubiz response structure
            $token = $resp['token'] ?? $resp['transaction']['token'] ?? null;
            $redirectUrl = $resp['redirectUrl'] ?? $resp['payment_url'] ?? null;

            $booking->update(['niubiz_order_id' => $orderId, 'niubiz_token' => $token]);
            $payment->update(['raw_response' => $resp]);

            return response()->json([
                'booking' => $booking->load('guests','timeSlot.serviceType'),
                'payment' => $payment,
                'niubiz' => [
                    'token' => $token,
                    'payment_url' => $redirectUrl,
                ]
            ], 201);
        });
    }

    public function show($id)
    {
        $booking = Booking::with('guests','timeSlot.serviceType')->findOrFail($id);
        return $booking;
    }
}
