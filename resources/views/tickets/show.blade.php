@extends('layouts.app')

@section('content')
<div style="padding: 36px 32px;">

  {{-- Breadcrumb --}}
  <div style="font-size:13px; color:#5a7a6a; margin-bottom:18px; max-width:640px; margin-left:auto; margin-right:auto;">
    <a href="{{ route('dashboard') }}" style="color:#5a7a6a; text-decoration:none;">Dashboard</a>
    <span style="margin:0 6px;">›</span>
    <a href="{{ route('tickets.index') }}" style="color:#5a7a6a; text-decoration:none;">My Tickets</a>
    <span style="margin:0 6px;">›</span>
    <span style="color:#1a3d2b; font-weight:600;">{{ $ticket->ticket_number }}</span>
  </div>

  <div style="background:#fff; border-radius:18px; max-width:640px; margin:0 auto; overflow:hidden; border:1px solid #d0e8dc;">

    {{-- Header --}}
    <div style="background:#1a3d2b; padding:28px 32px; display:flex; align-items:center; justify-content:space-between;">
      <div>
        <h2 style="color:#fff; font-size:20px; font-weight:600;">✈ Flight Ticket</h2>
        <p style="color:#8baaa0; font-size:12px; margin-top:4px;">
          Booking confirmed — {{ $ticket->created_at->format('d M Y') }}
        </p>
      </div>
      <div style="background:#c9a227; color:#1a3d2b; font-size:13px; font-weight:700; padding:8px 18px; border-radius:24px;">
        {{ $ticket->ticket_number }}
      </div>
    </div>

    {{-- Flight Route --}}
    <div style="padding:28px 32px; display:flex; align-items:center; justify-content:space-between; border-bottom:1px dashed #d0e8dc;">
      <div style="text-align:center;">
        <div style="font-size:32px; font-weight:700; color:#1a3d2b;">
          {{ $ticket->flight->origin ?? 'ORG' }}
        </div>
        <div style="font-size:12px; color:#7a9a8a;">Origin</div>
      </div>
      <div style="flex:1; display:flex; flex-direction:column; align-items:center; gap:6px; padding:0 20px;">
        <div style="font-size:11px; color:#7a9a8a; font-weight:600;">
          FLIGHT {{ $ticket->flight->flight_number ?? 'N/A' }}
        </div>
        <div style="width:100%; display:flex; align-items:center; gap:6px;">
          <div style="flex:1; height:1px; background:#d0e8dc;"></div>
          <span style="font-size:20px;">✈</span>
          <div style="flex:1; height:1px; background:#d0e8dc;"></div>
        </div>
        <div style="font-size:11px; color:#7a9a8a;">Non-stop</div>
      </div>
      <div style="text-align:center;">
        <div style="font-size:32px; font-weight:700; color:#1a3d2b;">
          {{ $ticket->flight->destination ?? 'DST' }}
        </div>
        <div style="font-size:12px; color:#7a9a8a;">Destination</div>
      </div>
    </div>

    {{-- Info Grid --}}
    <div style="display:grid; grid-template-columns:1fr 1fr 1fr; border-bottom:1px dashed #d0e8dc;">
      <div style="padding:20px 24px; border-right:1px dashed #d0e8dc;">
        <div style="font-size:10px; color:#7a9a8a; letter-spacing:1px; text-transform:uppercase; margin-bottom:6px;">Date</div>
        <div style="font-size:15px; font-weight:600; color:#1a3d2b;">
          {{ $ticket->flight->departure_time ? \Carbon\Carbon::parse($ticket->flight->departure_time)->format('d M Y') : 'N/A' }}
        </div>
      </div>
      <div style="padding:20px 24px; border-right:1px dashed #d0e8dc;">
        <div style="font-size:10px; color:#7a9a8a; letter-spacing:1px; text-transform:uppercase; margin-bottom:6px;">Seats</div>
        <div style="font-size:15px; font-weight:600; color:#1a3d2b;">{{ $ticket->seats_booked }} Seat(s)</div>
      </div>
      <div style="padding:20px 24px;">
        <div style="font-size:10px; color:#7a9a8a; letter-spacing:1px; text-transform:uppercase; margin-bottom:6px;">Class</div>
        <div style="font-size:15px; font-weight:600; color:#1a3d2b;">Economy</div>
      </div>
    </div>

    {{-- Passenger Details --}}
    <div style="padding:22px 32px; border-bottom:1px dashed #d0e8dc;">
      <div style="font-size:10px; color:#7a9a8a; letter-spacing:1.5px; text-transform:uppercase; margin-bottom:14px;">Passenger Details</div>
      <div style="display:flex; gap:32px; flex-wrap:wrap;">
        <div>
          <div style="font-size:10px; color:#7a9a8a; letter-spacing:1px; text-transform:uppercase; margin-bottom:4px;">Name</div>
          <div style="font-size:14px; font-weight:600; color:#1a3d2b;">{{ $ticket->passenger_name }}</div>
        </div>
        <div>
          <div style="font-size:10px; color:#7a9a8a; letter-spacing:1px; text-transform:uppercase; margin-bottom:4px;">Email</div>
          <div style="font-size:13px; font-weight:600; color:#1a3d2b;">{{ $ticket->passenger_email }}</div>
        </div>
        @if($ticket->passenger_phone)
        <div>
          <div style="font-size:10px; color:#7a9a8a; letter-spacing:1px; text-transform:uppercase; margin-bottom:4px;">Phone</div>
          <div style="font-size:14px; font-weight:600; color:#1a3d2b;">{{ $ticket->passenger_phone }}</div>
        </div>
        @endif
      </div>
    </div>

    {{-- Boarding Pass Divider --}}
    <div style="display:flex; align-items:center; padding:0 24px; background:#f7fdf9; border-top:1px dashed #d0e8dc; border-bottom:1px dashed #d0e8dc;">
      <div style="width:22px; height:22px; border-radius:50%; background:#e8f5f0; flex-shrink:0;"></div>
      <div style="flex:1; border-top:2px dashed #c0d8cc; margin:0 10px;"></div>
      <div style="font-size:10px; color:#7a9a8a; letter-spacing:2px; text-transform:uppercase; padding:12px 0;">Boarding Pass</div>
      <div style="flex:1; border-top:2px dashed #c0d8cc; margin:0 10px;"></div>
      <div style="width:22px; height:22px; border-radius:50%; background:#e8f5f0; flex-shrink:0;"></div>
    </div>

    {{-- Status & Price --}}
    <div style="padding:18px 32px; display:flex; align-items:center; justify-content:space-between; border-bottom:1px dashed #d0e8dc;">
      <div>
        <div style="font-size:10px; color:#7a9a8a; letter-spacing:1px; text-transform:uppercase; margin-bottom:8px;">Status</div>
        <span style="background:#e8f5f0; color:#1a3d2b; border:1.5px solid #2a5040; padding:6px 20px; border-radius:20px; font-size:12px; font-weight:700; letter-spacing:1px;">
          {{ strtoupper($ticket->status) }}
        </span>
      </div>
      <div style="text-align:right;">
        <div style="font-size:10px; color:#7a9a8a; letter-spacing:1px; text-transform:uppercase; margin-bottom:4px;">Total Price</div>
        <div style="font-size:22px; font-weight:700; color:#c9a227;">
          ${{ number_format($ticket->total_price) }}
        </div>
      </div>
    </div>

   {{-- Buttons --}}
<div style="padding:20px 32px; display:flex; gap:12px; flex-wrap:wrap;">

  {{-- Back --}}
  <a href="{{ route('tickets.index') }}"
    style="flex:1; text-align:center; padding:13px; border-radius:10px; font-size:14px; font-weight:600; border:1.5px solid #1a3d2b; color:#1a3d2b; text-decoration:none; min-width:120px;">
    ← Back
  </a>

  {{-- Print --}}
  <button onclick="window.print()"
    style="flex:1; background:#1a3d2b; color:#fff; border:none; padding:13px; border-radius:10px; font-size:14px; font-weight:700; cursor:pointer; min-width:120px;">
    🖨 Print
  </button>

  {{-- Cancel - sirf confirmed ticket pe show hoga --}}
  @if($ticket->status === 'confirmed')
  <form method="POST" action="{{ route('tickets.cancel', $ticket) }}"
    style="flex:1; min-width:120px;"
    onsubmit="return confirm('Are you sure you want to cancel this ticket?')">
    @csrf
    @method('PATCH')
    <button type="submit"
      style="width:100%; background:#dc2626; color:#fff; border:none; padding:13px; border-radius:10px; font-size:14px; font-weight:700; cursor:pointer;">
      ✕ Cancel Ticket
    </button>
  </form>
  @endif

</div>

  <button onclick="window.print()"
    style="flex:1; background:#1a3d2b; color:#fff; border:none; padding:13px; border-radius:10px; font-size:14px; font-weight:700; cursor:pointer;">
    🖨 Print Ticket
  </button>
</div>

  </div>
</div>

@push('styles')
<style>
  @media print {
    .sidebar, nav, header, footer { display: none !important; }
    body { background: white !important; }
  }
</style>
@endpush

@endsection