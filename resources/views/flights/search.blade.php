@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">Search Flights</div>
    <div class="card-body">
        <form action="{{ route('flights.results') }}" method="GET">
            @csrf
            <div class="mb-3">
                <label>From Airport</label>
                <select name="from_airport_id" class="form-control" required>
                    @foreach($airports as $airport)
                        <option value="{{ $airport->id }}">{{ $airport->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label>To Airport</label>
                <select name="to_airport_id" class="form-control" required>
                    @foreach($airports as $airport)
                        <option value="{{ $airport->id }}">{{ $airport->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label>Departure Date</label>
                <input type="date" name="departure_date" class="form-control" required>
            </div>
            <button class="btn btn-primary">Search</button>
        </form>
    </div>
</div>
@endsection