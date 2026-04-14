@extends('layouts.app')

@section('content')
<div style="padding: 32px;">

  {{-- Breadcrumb --}}
  <div style="font-size:13px; color:#5a7a6a; margin-bottom:20px;">
    <a href="{{ route('dashboard') }}" style="color:#5a7a6a; text-decoration:none;">Dashboard</a>
    <span style="margin:0 6px;">›</span>
    <a href="{{ route('tickets.index') }}" style="color:#5a7a6a; text-decoration:none;">My Tickets</a>
    <span style="margin:0 6px;">›</span>
    <span style="color:#1a3d2b; font-weight:600;">Book Flight</span>
  </div>

  <div style="background:#fff; border-radius:18px; border:1px solid #d0e8dc; max-width:620px; overflow:hidden;">

    {{-- Header --}}
    <div style="background:#1a3d2b; padding:24px 32px;">
      <h2 style="color:#fff; font-size:18px; font-weight:700;">✈ Book a Flight</h2>
      <p style="color:#8baaa0; font-size:12px; margin-top:4px;">
        Flight: <strong style="color:#c9a227;">{{ $flight->flight_number }}</strong>
        &nbsp;|&nbsp; Price: <strong style="color:#c9a227;">${{ number_format($flight->price) }}</strong>
      </p>
    </div>

    {{-- Form --}}
    <form method="POST" action="{{ route('bookings.store', $flight) }}" style="padding:28px 32px;">
      @csrf
      <input type="hidden" name="flight_id" value="{{ $flight->id }}">
      <input type="hidden" name="total_price" value="{{ $flight->price }}">

      {{-- Passenger Name --}}
      <div style="margin-bottom:18px;">
        <label style="display:block; font-size:11px; color:#7a9a8a; letter-spacing:1px; text-transform:uppercase; margin-bottom:6px; font-weight:700;">
          Passenger Name
        </label>
        <input type="text" name="passenger_name" value="{{ old('passenger_name', auth()->user()->name) }}"
          required
          style="width:100%; padding:11px 14px; border:1.5px solid #d0e8dc; border-radius:10px; font-size:14px; color:#1a3d2b; outline:none;">
        @error('passenger_name')
          <div style="color:#dc2626; font-size:12px; margin-top:4px;">{{ $message }}</div>
        @enderror
      </div>

      {{-- Email --}}
      <div style="margin-bottom:18px;">
        <label style="display:block; font-size:11px; color:#7a9a8a; letter-spacing:1px; text-transform:uppercase; margin-bottom:6px; font-weight:700;">
          Email Address
        </label>
        <input type="email" name="passenger_email" value="{{ old('passenger_email', auth()->user()->email) }}"
          required
          style="width:100%; padding:11px 14px; border:1.5px solid #d0e8dc; border-radius:10px; font-size:14px; color:#1a3d2b; outline:none;">
        @error('passenger_email')
          <div style="color:#dc2626; font-size:12px; margin-top:4px;">{{ $message }}</div>
        @enderror
      </div>

      {{-- Phone --}}
      <div style="margin-bottom:18px;">
        <label style="display:block; font-size:11px; color:#7a9a8a; letter-spacing:1px; text-transform:uppercase; margin-bottom:6px; font-weight:700;">
          Phone Number
        </label>
        <input type="text" name="passenger_phone" value="{{ old('passenger_phone') }}"
          style="width:100%; padding:11px 14px; border:1.5px solid #d0e8dc; border-radius:10px; font-size:14px; color:#1a3d2b; outline:none;">
      </div>

      {{-- Seats --}}
      <div style="margin-bottom:24px;">
        <label style="display:block; font-size:11px; color:#7a9a8a; letter-spacing:1px; text-transform:uppercase; margin-bottom:6px; font-weight:700;">
          Number of Seats
        </label>
        <select name="seats_booked"
          style="width:100%; padding:11px 14px; border:1.5px solid #d0e8dc; border-radius:10px; font-size:14px; color:#1a3d2b; outline:none; background:#fff;">
          @for($i = 1; $i <= 5; $i++)
            <option value="{{ $i }}">{{ $i }} Seat(s)</option>
          @endfor
        </select>
      </div>

      {{-- Price Summary --}}
      <div style="background:#f7fdf9; border:1px dashed #d0e8dc; border-radius:12px; padding:16px 20px; margin-bottom:24px; display:flex; justify-content:space-between; align-items:center;">
        <div style="font-size:13px; color:#5a7a6a; font-weight:600;">Total Price</div>
        <div style="font-size:20px; font-weight:700; color:#c9a227;">${{ number_format($flight->price) }}</div>
      </div>

      {{-- Buttons --}}
      <div style="display:flex; gap:12px;">
        <a href="{{ route('flights.index') }}"
          style="flex:1; text-align:center; padding:13px; border-radius:10px; font-size:14px; font-weight:600; border:1.5px solid #1a3d2b; color:#1a3d2b; text-decoration:none;">
          Cancel
        </a>
        <button type="submit"
          style="flex:1; background:#1a3d2b; color:#fff; border:none; padding:13px; border-radius:10px; font-size:14px; font-weight:700; cursor:pointer;">
          Confirm Booking ✓
        </button>
      </div>
    </form>
  </div>
</div>
@endsection