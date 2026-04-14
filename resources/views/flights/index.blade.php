{{-- resources/views/flights/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Flights — Airline System')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet">
<style>
:root {
    --dark:  #2D4A3E;
    --dark2: #3A5C4E;
    --gold:  #C9A227;
    --gold2: #E8BC35;
    --teal:  #26B5B5;
    --bg:    #DFF0EA;
    --ff:    'Nunito', sans-serif;
}
* { box-sizing: border-box; margin: 0; padding: 0; }
.flights-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; flex-wrap: wrap; gap: 12px; }
.flights-title { font-family: var(--ff); font-size: 24px; font-weight: 900; color: var(--dark); }
.flights-title span { color: var(--gold); }
.search-bar-wrap { background: #fff; border-radius: 16px; box-shadow: 0 2px 16px rgba(45,74,62,0.08); padding: 20px 24px; margin-bottom: 24px; display: flex; gap: 14px; flex-wrap: wrap; align-items: flex-end; }
.search-bar-wrap label { font-family: var(--ff); font-size: 10px; font-weight: 800; color: var(--dark); text-transform: uppercase; letter-spacing: 0.8px; margin-bottom: 5px; display: block; }
.search-bar-wrap select, .search-bar-wrap input[type="date"] { border: 1.5px solid #dde8e4; border-radius: 9px; padding: 9px 14px; font-family: var(--ff); font-size: 13px; color: var(--dark); background: #f5faf8; outline: none; min-width: 165px; transition: border 0.2s; }
.search-bar-wrap select:focus, .search-bar-wrap input[type="date"]:focus { border-color: var(--teal); background: #fff; }
.btn-search { background: var(--dark); color: #fff; border: none; border-radius: 9px; padding: 10px 22px; font-family: var(--ff); font-weight: 800; font-size: 12px; text-transform: uppercase; letter-spacing: 0.7px; cursor: pointer; display: inline-block; transition: background 0.18s; }
.btn-search:hover { background: var(--dark2); color: #fff; }
.btn-clear { background: #edf2f0; color: #7a9990; border: none; border-radius: 9px; padding: 10px 18px; font-family: var(--ff); font-weight: 800; font-size: 12px; text-transform: uppercase; cursor: pointer; text-decoration: none; display: inline-block; }
.btn-clear:hover { background: #d8e5e0; color: var(--dark); }
.flights-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(310px, 1fr)); gap: 18px; }
.flight-card { background: #fff; border-radius: 18px; box-shadow: 0 2px 16px rgba(45,74,62,0.07); overflow: hidden; border: 1.5px solid transparent; transition: transform 0.18s, box-shadow 0.18s, border-color 0.18s; animation: fadeUp 0.35s both; }
.flight-card:hover { transform: translateY(-4px); box-shadow: 0 10px 36px rgba(45,74,62,0.13); border-color: var(--teal); }
.flight-card-top { background: var(--dark); padding: 18px 20px 16px; }
.flight-number { font-family: var(--ff); font-size: 10px; font-weight: 800; color: var(--gold2); text-transform: uppercase; letter-spacing: 1.2px; margin-bottom: 12px; }
.flight-route { display: flex; align-items: center; gap: 8px; }
.airport-code { font-family: var(--ff); font-size: 24px; font-weight: 900; color: #fff; letter-spacing: 1px; line-height: 1; }
.airport-city { font-family: var(--ff); font-size: 10px; color: rgba(255,255,255,0.45); margin-top: 3px; text-transform: uppercase; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 90px; }
.route-mid { flex: 1; display: flex; flex-direction: column; align-items: center; gap: 2px; }
.route-dashes { width: 100%; height: 1.5px; background: linear-gradient(90deg, rgba(255,255,255,0.1), rgba(201,162,39,0.55), rgba(255,255,255,0.1)); }
.route-plane-icon { font-size: 13px; margin-top: -2px; opacity: 0.85; }
.flight-card-body { padding: 16px 20px 20px; }
.flight-meta { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 16px; }
.meta-item label { font-family: var(--ff); font-size: 9px; font-weight: 800; color: #b0c4bc; text-transform: uppercase; letter-spacing: 0.8px; display: block; margin-bottom: 3px; }
.meta-item span { font-family: var(--ff); font-size: 12.5px; font-weight: 700; color: var(--dark); }
.flight-footer { display: flex; align-items: center; justify-content: space-between; border-top: 1px solid #edf2f0; padding-top: 13px; gap: 8px; }
.flight-price { font-family: var(--ff); font-size: 21px; font-weight: 900; color: var(--dark); line-height: 1; }
.flight-price small { font-size: 11px; font-weight: 600; color: #b0c4bc; }
.seats-tag { display: inline-flex; align-items: center; gap: 4px; padding: 3px 9px; border-radius: 20px; font-family: var(--ff); font-size: 10px; font-weight: 800; text-transform: uppercase; margin-top: 5px; }
.seats-ok  { background: rgba(38,181,181,0.1);  color: var(--teal);  border: 1px solid rgba(38,181,181,0.25); }
.seats-low { background: rgba(230,57,70,0.08);  color: #e63946;      border: 1px solid rgba(230,57,70,0.2); }
.seats-out { background: rgba(0,0,0,0.05);      color: #aaa;         border: 1px solid #ddd; }
.btn-book { background: var(--gold); color: var(--dark) !important; border: none; border-radius: 10px; padding: 10px 20px; font-family: var(--ff); font-weight: 900; font-size: 12px; text-transform: uppercase; cursor: pointer; text-decoration: none !important; display: inline-block; white-space: nowrap; transition: background 0.18s, transform 0.15s; }
.btn-book:hover { background: var(--gold2); transform: scale(1.04); }
.btn-book-add { background: var(--dark); color: #fff !important; border: none; border-radius: 10px; padding: 10px 20px; font-family: var(--ff); font-weight: 900; font-size: 12px; text-transform: uppercase; cursor: pointer; text-decoration: none !important; display: inline-block; white-space: nowrap; }
.btn-book-add:hover { background: var(--dark2); }
.btn-book-disabled { background: #e8eeec; color: #aab8b3 !important; border-radius: 10px; padding: 10px 20px; font-family: var(--ff); font-weight: 900; font-size: 12px; text-transform: uppercase; display: inline-block; white-space: nowrap; cursor: not-allowed; }
.empty-state { text-align: center; padding: 64px 20px; background: #fff; border-radius: 18px; box-shadow: 0 2px 16px rgba(45,74,62,0.07); }
.empty-state .empty-icon { font-size: 52px; margin-bottom: 14px; }
.empty-state h4 { font-family: var(--ff); font-weight: 900; color: var(--dark); margin-bottom: 6px; font-size: 17px; }
.empty-state p  { font-family: var(--ff); color: #b0c4bc; font-size: 13px; }
@keyframes fadeUp { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: translateY(0); } }
.flight-card:nth-child(1){animation-delay:0.05s}
.flight-card:nth-child(2){animation-delay:0.10s}
.flight-card:nth-child(3){animation-delay:0.15s}
.flight-card:nth-child(4){animation-delay:0.20s}
.flight-card:nth-child(5){animation-delay:0.25s}
.flight-card:nth-child(6){animation-delay:0.30s}
@media(max-width:600px){
    .flights-grid{grid-template-columns:1fr}
    .search-bar-wrap{flex-direction:column;align-items:stretch}
    .search-bar-wrap select, .search-bar-wrap input[type="date"]{min-width:unset;width:100%}
}
</style>
@endpush

@section('content')

{{-- Page Header --}}
<div class="flights-header">
    <div class="flights-title">✈ Available <span>Flights</span></div>
    @if(auth()->check() && auth()->user()->hasRole('admin'))
        <a href="{{ route('flights.create') }}" class="btn-book-add">+ Add Flight</a>
    @endif
</div>

{{-- Search / Filter Form --}}
<form method="GET" action="{{ route('flights.index') }}">
    <div class="search-bar-wrap">
        <div>
            <label>From Airport</label>
            <select name="from">
                <option value="">All Airports</option>
                @foreach($airports as $airport)
                    <option value="{{ $airport->id }}" {{ request('from') == $airport->id ? 'selected' : '' }}>
                        {{ $airport->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label>To Airport</label>
            <select name="to">
                <option value="">All Airports</option>
                @foreach($airports as $airport)
                    <option value="{{ $airport->id }}" {{ request('to') == $airport->id ? 'selected' : '' }}>
                        {{ $airport->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label>Departure Date</label>
            <input type="date" name="date" value="{{ request('date') }}">
        </div>
        <div style="display:flex;gap:8px;align-items:flex-end;">
            <button type="submit" class="btn-search">🔍 Search</button>
            @if(request()->hasAny(['from','to','date']))
                <a href="{{ route('flights.index') }}" class="btn-clear">✕ Clear</a>
            @endif
        </div>
    </div>
</form>

{{-- Flights Grid --}}
@if($flights->count() > 0)
    <div class="flights-grid">
        @foreach($flights as $flight)
        @php
            $fromName = $flight->fromAirport->city ?? $flight->fromAirport->name ?? 'N/A';
            $toName   = $flight->toAirport->city   ?? $flight->toAirport->name   ?? 'N/A';
            $fromCode = !empty($flight->fromAirport->code) ? strtoupper($flight->fromAirport->code) : strtoupper(substr($fromName, 0, 3));
            $toCode   = !empty($flight->toAirport->code)   ? strtoupper($flight->toAirport->code)   : strtoupper(substr($toName,   0, 3));
            $seats    = (int)($flight->available_seats ?? 0);
            $depTime  = \Carbon\Carbon::parse($flight->departure_time);
            $arrTime  = $flight->arrival_time ? \Carbon\Carbon::parse($flight->arrival_time) : null;
        @endphp

        <div class="flight-card">
            <div class="flight-card-top">
                <div class="flight-number">Flight {{ $flight->flight_number }}</div>
                <div class="flight-route">
                    <div>
                        <div class="airport-code">{{ $fromCode }}</div>
                        <div class="airport-city">{{ $fromName }}</div>
                    </div>
                    <div class="route-mid">
                        <div class="route-dashes"></div>
                        <div class="route-plane-icon">✈</div>
                    </div>
                    <div style="text-align:right;">
                        <div class="airport-code">{{ $toCode }}</div>
                        <div class="airport-city">{{ $toName }}</div>
                    </div>
                </div>
            </div>

            <div class="flight-card-body">
                <div class="flight-meta">
                    <div class="meta-item">
                        <label>Departure</label>
                        <span>{{ $depTime->format('d M, h:i A') }}</span>
                    </div>
                    <div class="meta-item">
                        <label>Arrival</label>
                        <span>{{ $arrTime ? $arrTime->format('d M, h:i A') : '—' }}</span>
                    </div>
                </div>

                <div class="flight-footer">
                    <div>
                        <div class="flight-price">
                            PKR {{ number_format($flight->price) }}<small> / seat</small>
                        </div>
                        @if($seats > 10)
                            <span class="seats-tag seats-ok">✓ {{ $seats }} seats left</span>
                        @elseif($seats > 0)
                            <span class="seats-tag seats-low">⚠ Only {{ $seats }} left!</span>
                        @else
                            <span class="seats-tag seats-out">✗ Sold Out</span>
                        @endif
                    </div>

                    @if($seats > 0)
                        <a href="{{ route('flights.book', $flight->id) }}" class="btn-book">Book Now →</a>
                    @else
                        <span class="btn-book-disabled">Sold Out</span>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>

@else
    <div class="empty-state">
        <div class="empty-icon">✈️</div>
        <h4>No Flights Found</h4>
        <p>Try changing airports or date to find available flights.</p>
    </div>
@endif

@endsection