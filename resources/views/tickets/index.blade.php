@extends('layouts.app')

@section('content')
<style>
* { box-sizing: border-box; }

.tickets-page {
    padding: 28px 24px 40px;
    max-width: 1100px;
    margin: 0 auto;
    font-family: 'Nunito', sans-serif;
}

/* ── HEADER ── */
.tkt-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 24px;
}
.tkt-header h1 {
    font-size: 24px;
    font-weight: 900;
    color: #1a3d2b;
    margin: 0 0 3px;
}
.tkt-header p {
    font-size: 13px;
    color: #7a9a8a;
    margin: 0;
    font-weight: 600;
}
.btn-book {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #c9a227;
    color: #1a3d2b;
    padding: 11px 20px;
    border-radius: 12px;
    font-size: 13px;
    font-weight: 800;
    text-decoration: none;
    white-space: nowrap;
    box-shadow: 0 4px 14px rgba(201,162,39,0.3);
    transition: transform 0.18s, box-shadow 0.18s;
}
.btn-book:hover {
    transform: translateY(-2px);
    box-shadow: 0 7px 18px rgba(201,162,39,0.4);
    color: #1a3d2b;
    text-decoration: none;
}

/* ── DESKTOP TABLE ── */
.desktop-table-wrap {
    background: #fff;
    border-radius: 18px;
    border: 1px solid #d0e8dc;
    overflow: hidden;
    box-shadow: 0 4px 18px rgba(26,61,43,0.07);
}

.tkt-table {
    width: 100%;
    border-collapse: collapse;
}
.tkt-table thead tr {
    background: #f7fdf9;
    border-bottom: 1px solid #d0e8dc;
}
.tkt-table thead th {
    padding: 13px 18px;
    font-size: 10px;
    font-weight: 800;
    color: #7a9a8a;
    text-transform: uppercase;
    letter-spacing: 1.2px;
    text-align: left;
    white-space: nowrap;
}
.tkt-table tbody tr {
    border-bottom: 1px solid #f0f8f4;
    transition: background 0.15s;
}
.tkt-table tbody tr:last-child { border-bottom: none; }
.tkt-table tbody tr:hover { background: #f9fefc; }
.tkt-table tbody td {
    padding: 15px 18px;
    font-size: 13px;
    color: #1a3d2b;
    vertical-align: middle;
}

.tkt-no-badge {
    font-size: 11.5px;
    font-weight: 800;
    color: #1a3d2b;
    background: #e8f5f0;
    padding: 4px 10px;
    border-radius: 7px;
    font-family: 'Courier New', monospace;
    letter-spacing: 0.3px;
    white-space: nowrap;
    display: inline-block;
}
.tkt-date { font-size: 11px; color: #7a9a8a; font-weight: 600; margin-top: 4px; }
.tkt-flight-no { font-size: 13px; font-weight: 700; color: #1a3d2b; }
.tkt-route { font-size: 11px; color: #7a9a8a; font-weight: 600; margin-top: 2px; }
.tkt-price { font-size: 14px; font-weight: 900; color: #c9a227; white-space: nowrap; }

/* Status badges */
.badge-confirmed {
    background: #e8f5f0; color: #1a3d2b;
    border: 1.5px solid #2a5040;
    padding: 4px 11px; border-radius: 20px;
    font-size: 10.5px; font-weight: 800;
    text-transform: uppercase; letter-spacing: 0.4px;
    white-space: nowrap; display: inline-block;
}
.badge-cancelled {
    background: #fef2f2; color: #991b1b;
    border: 1.5px solid #fca5a5;
    padding: 4px 11px; border-radius: 20px;
    font-size: 10.5px; font-weight: 800;
    text-transform: uppercase; letter-spacing: 0.4px;
    white-space: nowrap; display: inline-block;
}
.badge-pending {
    background: #fffbeb; color: #92400e;
    border: 1.5px solid #fcd34d;
    padding: 4px 11px; border-radius: 20px;
    font-size: 10.5px; font-weight: 800;
    text-transform: uppercase; letter-spacing: 0.4px;
    white-space: nowrap; display: inline-block;
}

.btn-view {
    display: inline-flex; align-items: center; gap: 4px;
    background: #1a3d2b; color: #fff;
    padding: 6px 13px; border-radius: 8px;
    font-size: 12px; font-weight: 700;
    text-decoration: none; transition: background 0.15s, transform 0.15s;
    white-space: nowrap;
}
.btn-view:hover { background: #2D4A3E; color: #fff; transform: translateY(-1px); text-decoration: none; }

.btn-cancel {
    background: #fef2f2; color: #dc2626;
    border: 1.5px solid #fca5a5;
    padding: 6px 13px; border-radius: 8px;
    font-size: 12px; font-weight: 700;
    cursor: pointer; transition: background 0.15s;
    white-space: nowrap;
}
.btn-cancel:hover { background: #fee2e2; }

/* ── MOBILE CARDS ── */
.mobile-cards { display: none; }

.m-card {
    background: #fff;
    border-radius: 16px;
    border: 1px solid #d0e8dc;
    padding: 16px;
    margin-bottom: 12px;
    box-shadow: 0 3px 14px rgba(26,61,43,0.07);
    animation: fadeUp 0.35s ease both;
}
@keyframes fadeUp {
    from { opacity:0; transform:translateY(10px); }
    to   { opacity:1; transform:translateY(0); }
}

.m-card-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 8px;
    margin-bottom: 14px;
}

.m-card-body {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 14px;
}
.m-plane-icon {
    width: 44px; height: 44px;
    background: linear-gradient(135deg, #2D4A3E, #1a3d2b);
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 20px;
    flex-shrink: 0;
}
.m-flight-no { font-size: 15px; font-weight: 900; color: #1a3d2b; }
.m-route { font-size: 12px; color: #7a9a8a; font-weight: 600; margin-top: 3px; }
.m-date  { font-size: 11px; color: #aabcb5; font-weight: 600; margin-top: 2px; }

.m-card-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    padding-top: 13px;
    border-top: 1px solid #f0f8f4;
}
.m-price { font-size: 18px; font-weight: 900; color: #c9a227; }
.m-price small { font-size: 11px; color: #7a9a8a; font-weight: 600; }
.m-actions { display: flex; gap: 8px; align-items: center; flex-wrap: wrap; }

/* ── EMPTY STATE ── */
.empty-state {
    text-align: center;
    padding: 60px 20px;
}
.empty-icon {
    font-size: 48px; margin-bottom: 16px;
    display: block;
    animation: float 3s ease-in-out infinite;
    opacity: 0.5;
}
@keyframes float {
    0%,100%{ transform: translateY(0); }
    50%    { transform: translateY(-10px); }
}
.empty-state h3 { font-size: 17px; font-weight: 800; color: #1a3d2b; margin-bottom: 8px; }
.empty-state p  { font-size: 13px; color: #7a9a8a; margin-bottom: 20px; }

.count-label {
    margin-top: 12px;
    font-size: 12px;
    color: #7a9a8a;
    text-align: right;
    font-weight: 600;
}

/* ── RESPONSIVE ── */
@media (max-width: 768px) {
    .tickets-page { padding: 18px 14px 40px; }
    .tkt-header h1 { font-size: 20px; }
    .btn-book { padding: 10px 14px; font-size: 12px; }

    /* Hide table, show mobile cards */
    .desktop-table-wrap { display: none; }
    .mobile-cards { display: block; }
    .count-label { text-align: center; }
}

@media (max-width: 480px) {
    .m-price { font-size: 16px; }
    .tkt-no-badge { font-size: 10.5px; }
}
</style>

<div class="tickets-page">

    {{-- Header --}}
    <div class="tkt-header">
        <div>
            <h1>🎫 My Tickets</h1>
            <p>Overview of all your flight tickets</p>
        </div>
        <a href="{{ route('flights.index') }}" class="btn-book">✈ Book New Flight</a>
    </div>

    {{-- ══════════ DESKTOP TABLE ══════════ --}}
    <div class="desktop-table-wrap">
        <table class="tkt-table">
            <thead>
                <tr>
                    <th>Ticket No.</th>
                    <th>Flight</th>
                    <th>Seats</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tickets as $ticket)
                <tr style="{{ $ticket->status === 'cancelled' ? 'opacity:0.55;' : '' }}">
                    <td>
                        <span class="tkt-no-badge">{{ $ticket->ticket_number }}</span>
                        <div class="tkt-date">{{ $ticket->created_at->format('d M Y') }}</div>
                    </td>
                    <td>
                        <div class="tkt-flight-no">{{ $ticket->flight->flight_number ?? 'N/A' }}</div>
                        <div class="tkt-route">
                            {{ $ticket->flight->fromAirport->city ?? '' }}
                            @if($ticket->flight->fromAirport && $ticket->flight->toAirport) → @endif
                            {{ $ticket->flight->toAirport->city ?? '' }}
                        </div>
                    </td>
                    <td>{{ $ticket->seats_booked }}</td>
                    <td class="tkt-price">${{ number_format($ticket->total_price) }}</td>
                    <td>
                        @if($ticket->status === 'confirmed')
                            <span class="badge-confirmed">✔ Confirmed</span>
                        @elseif($ticket->status === 'cancelled')
                            <span class="badge-cancelled">✕ Cancelled</span>
                        @else
                            <span class="badge-pending">⏳ Pending</span>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
                            <a href="{{ route('tickets.show', $ticket) }}" class="btn-view">View</a>
                            @if($ticket->status === 'confirmed')
                            <form method="POST" action="{{ route('tickets.cancel', $ticket) }}"
                                  onsubmit="return confirm('Cancel this ticket?')" style="margin:0;">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn-cancel">Cancel</button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <div class="empty-state">
                            <span class="empty-icon">🎫</span>
                            <h3>No tickets yet</h3>
                            <p>Book a flight to get your first ticket!</p>
                            <a href="{{ route('flights.index') }}" class="btn-book">Browse Flights</a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- ══════════ MOBILE CARDS ══════════ --}}
    <div class="mobile-cards">
        @forelse($tickets as $i => $ticket)
        <div class="m-card" style="{{ $ticket->status === 'cancelled' ? 'opacity:0.6;' : '' }}">

            <div class="m-card-top">
                <span class="tkt-no-badge">{{ $ticket->ticket_number }}</span>
                @if($ticket->status === 'confirmed')
                    <span class="badge-confirmed">✔ Confirmed</span>
                @elseif($ticket->status === 'cancelled')
                    <span class="badge-cancelled">✕ Cancelled</span>
                @else
                    <span class="badge-pending">⏳ Pending</span>
                @endif
            </div>

            <div class="m-card-body">
                <div class="m-plane-icon">✈️</div>
                <div>
                    <div class="m-flight-no">{{ $ticket->flight->flight_number ?? 'N/A' }}</div>
                    <div class="m-route">
                        {{ $ticket->flight->fromAirport->city ?? '' }}
                        @if($ticket->flight->fromAirport && $ticket->flight->toAirport) → @endif
                        {{ $ticket->flight->toAirport->city ?? '' }}
                    </div>
                    <div class="m-date">
                        {{ $ticket->created_at->format('d M Y') }}
                        · {{ $ticket->seats_booked }} seat(s)
                    </div>
                </div>
            </div>

            <div class="m-card-footer">
                <div class="m-price">
                    ${{ number_format($ticket->total_price) }}
                    <small>total</small>
                </div>
                <div class="m-actions">
                    <a href="{{ route('tickets.show', $ticket) }}" class="btn-view">View</a>
                    @if($ticket->status === 'confirmed')
                    <form method="POST" action="{{ route('tickets.cancel', $ticket) }}"
                          onsubmit="return confirm('Cancel this ticket?')" style="margin:0;">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn-cancel">Cancel</button>
                    </form>
                    @endif
                </div>
            </div>

        </div>
        @empty
        <div class="empty-state">
            <span class="empty-icon">🎫</span>
            <h3>No tickets yet</h3>
            <p>Book a flight to get your first ticket!</p>
            <a href="{{ route('flights.index') }}" class="btn-book">Browse Flights</a>
        </div>
        @endforelse
    </div>

    @if($tickets->count() > 0)
    <div class="count-label">Showing {{ $tickets->count() }} ticket(s) total</div>
    @endif

</div>
@endsection