<!doctype html>
<html>
<head>
    <meta charset="utf-8"/>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size:12px; }
        .header { text-align:center; }
        .details { margin-top:20px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>PISCINA MUNICIPAL</h1>
        <p>Comprobante de Reserva</p>
    </div>
    <div class="details">
        <p><strong>Reserva ID:</strong> {{ $booking->id }}</p>
        <p><strong>Titular:</strong> {{ $booking->main_name }} (DNI: {{ $booking->main_dni }})</p>
        <p><strong>Fecha:</strong> {{ $booking->timeSlot->date->format('Y-m-d') }}</p>
        <p><strong>Horario:</strong> {{ $booking->timeSlot->start_time }} - {{ $booking->timeSlot->end_time }}</p>
        <p><strong>Invitados:</strong> {{ $booking->guests_count }}</p>
        <p><strong>Total:</strong> S/ {{ number_format($booking->total_amount,2) }}</p>
    </div>
</body>
</html>
