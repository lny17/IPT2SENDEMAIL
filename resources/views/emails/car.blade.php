<!DOCTYPE html>
<html>
<head>
    <title>{{ $emailSubject ?? 'Car Details' }}</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background-color: #3b82f6; color: white; padding: 20px; text-align: center; }
        .content { padding: 30px; background-color: #f9fafb; }
        .car-details { background-color: white; border-radius: 8px; padding: 20px; margin: 20px 0; }
        .car-title { color: #1f2937; font-size: 24px; margin-bottom: 10px; }
        .car-info { color: #6b7280; margin: 10px 0; }
        .car-price { color: #059669; font-size: 28px; font-weight: bold; margin: 20px 0; }
        .footer { text-align: center; padding: 20px; color: #6b7280; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>{{ config('app.name') }}</h1>
        </div>

        <div class="content">
            <p>Dear Customer,</p>

            <p>{{ $emailBody ?? 'Message not available' }}</p>

            <div class="car-details">
                <h2 class="car-title">{{ $car->year }} {{ $car->make }} {{ $car->model }}</h2>

                <div class="car-price">${{ number_format($car->price, 2) }}</div>

                <p class="car-info"><strong>Color:</strong> {{ $car->color }}</p>
                <p class="car-info"><strong>Mileage:</strong> {{ number_format($car->mileage) }} miles</p>
                <p class="car-info"><strong>Type:</strong> {{ $car->type }}</p>
                <p class="car-info"><strong>Transmission:</strong> {{ $car->transmission }}</p>
                <p class="car-info"><strong>Fuel Type:</strong> {{ $car->fuel_type }}</p>

                @if($car->description)
                <p class="car-info"><strong>Description:</strong><br>{{ $car->description }}</p>
                @endif

                <p class="car-info"><strong>Status:</strong> <span style="color: {{ $car->status === 'available' ? '#059669' : ($car->status === 'pending' ? '#f59e0b' : '#dc2626') }}">{{ ucfirst($car->status) }}</span></p>
            </div>

            <p>Thank you for your interest in our vehicles!</p>

            <p>Best regards,<br>{{ config('app.name') }}</p>
        </div>

        <div class="footer">
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
            <p>This email was sent from our car dealership system.</p>
        </div>
    </div>
</body>
</html>
