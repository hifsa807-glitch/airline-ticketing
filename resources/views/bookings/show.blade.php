@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2>Booking Details</h2>
    <ul class="list-group">
        <li class="list-group-item"><strong>Passenger:</strong> {{ $booking->passenger_name }}</li>
        <li class="list-group-item"><strong>Flight:</strong> {{ $booking->flight->flight_number }}</li>
        <li class="list-group-item"><strong>From:</strong> {{ $booking->flight->fromAirport->name }}</li>
        <li class="list-group-item"><strong>To:</strong> {{ $booking->flight->toAirport->name }}</li>
        <li class="list-group-item"><strong>Departure:</strong> {{ \Carbon\Carbon::parse($booking->flight->departure_time)->format('d M Y H:i') }}</li>
        <li class="list-group-item"><strong>Arrival:</strong> {{ \Carbon\Carbon::parse($booking->flight->arrival_time)->format('d M Y H:i') }}</li>
        <li class="list-group-item"><strong>Seat:</strong> {{ $booking->seat_number }}</li>
        <li class="list-group-item"><strong>Price:</strong> ${{ $booking->price }}</li>
        <li class="list-group-item"><strong>Status:</strong> {{ $booking->status }}</li>
    </ul>
</div>
@endsection