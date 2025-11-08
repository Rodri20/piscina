<!doctype html>
<html>
<body>
    <h2>Comprobante de Reserva - Piscina Municipal</h2>
    <p>Hola {{ $booking->main_name }},</p>
    <p>Su reserva (ID: {{ $booking->id }}) para el día {{ $booking->timeSlot->date->format('Y-m-d') }} a las {{ $booking->timeSlot->start_time }} ha sido confirmada.</p>
    <p>Total: S/ {{ number_format($booking->total_amount,2) }}</p>
    <p>Adjuntamos su comprobante en PDF.</p>
</body>
</html>
