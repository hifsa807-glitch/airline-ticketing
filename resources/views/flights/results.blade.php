@extends('layouts.app')

@section('content')
<h2>Search Results</h2>

@if($flights->count() > 0)
<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>Flight Number</th>
            <th>From</th>
            <th>To</th>
            <th>Departure</th>
            <th>Arrival</th>
            <th>Price</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($flights as $flight)
        <tr>
            <td>{{ $flight->flight_number }}</td>
            <td>{{ $flight->fromAirport->name }}</td>
            <td>{{ $flight->toAirport->name }}</td>
            <td>{{ $flight->departure_time }}</td>
            <td>{{ $flight->arrival_time }}</td>
            <td>${{ $flight->price }}</td>
            <td>
                <a href="{{ route('bookings.create', $flight->id) }}" class="btn btn-success btn-sm">Book Now</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@else
<p class="alert alert-warning">No flights found for selected route/date.</p>
@endif

<a href="{{ route('flights.search') }}" class="btn btn-secondary mt-3">New Search</a>
@endsection