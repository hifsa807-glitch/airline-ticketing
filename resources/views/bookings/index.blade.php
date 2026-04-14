{{-- resources/views/bookings/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Bookings — Airline System')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700;800;900&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0;}
:root{
  --dark:#1E3530;--dark2:#2D4A3E;--gold:#C9A227;--gold2:#E8BC35;
  --teal:#26B5B5;--teal2:#1A9E9E;--bg:#DFF0EA;--bg2:#E8F4F0;
  --white:#FFFFFF;--text:#1E3530;--muted:#6B8C80;
  --border:rgba(45,74,62,0.12);--card-r:20px;--r:12px;
  --ff:'Outfit',sans-serif;--ff2:'DM Sans',sans-serif;
}
body{font-family:var(--ff);background:var(--bg);color:var(--text);min-height:100vh;display:flex;}
.main{flex:1;padding:28px 24px;display:flex;flex-direction:column;gap:20px;overflow:auto;}

/* HEADER */
.page-header{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;flex-wrap:wrap;animation:fadeUp 0.4s both;}
.page-label{font-size:11px;font-weight:700;color:var(--teal);text-transform:uppercase;letter-spacing:1.2px;font-family:var(--ff2);margin-bottom:4px;}
.page-title{font-size:24px;font-weight:900;color:var(--text);letter-spacing:-0.5px;}

/* FILTER TABS */
.filter-tabs{display:flex;gap:5px;background:var(--white);border-radius:var(--r);padding:4px;box-shadow:0 2px 10px rgba(30,53,48,0.06);flex-wrap:wrap;}
.filter-tab{padding:7px 14px;border-radius:9px;font-size:12px;font-weight:700;font-family:var(--ff2);color:var(--muted);cursor:pointer;transition:all 0.18s;border:none;background:none;white-space:nowrap;}
.filter-tab.active,.filter-tab:hover{background:var(--dark2);color:#fff;}

/* STAT CHIPS */
.stat-chips{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;animation:fadeUp 0.45s 0.05s both;}
.chip{background:var(--white);border-radius:16px;padding:14px 16px;box-shadow:0 2px 12px rgba(30,53,48,0.06);display:flex;align-items:center;gap:12px;}
.chip-icon{width:42px;height:42px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;}
.chip-icon.dark{background:rgba(45,74,62,0.10);}
.chip-icon.teal{background:rgba(38,181,181,0.12);}
.chip-icon.gold{background:rgba(201,162,39,0.15);}
.chip-icon.red{background:rgba(224,82,82,0.10);}
.chip-val{font-size:22px;font-weight:900;color:var(--text);line-height:1;}
.chip-lbl{font-size:11px;color:var(--muted);font-family:var(--ff2);margin-top:2px;}

/* CARD */
.card{background:var(--white);border-radius:var(--card-r);box-shadow:0 2px 20px rgba(30,53,48,0.07);overflow:hidden;animation:fadeUp 0.5s 0.1s both;}
.card-header{padding:18px 22px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;border-bottom:1.5px solid var(--border);}
.card-title{font-size:16px;font-weight:800;color:var(--text);}
.card-sub{font-size:12px;color:var(--muted);font-family:var(--ff2);margin-top:2px;}
.search-box{position:relative;}
.search-box input{padding:9px 14px 9px 36px;border:1.5px solid var(--border);border-radius:var(--r);font-family:var(--ff2);font-size:13px;color:var(--text);background:var(--bg);outline:none;width:200px;max-width:100%;transition:all 0.2s;}
.search-box input:focus{border-color:var(--teal);background:var(--white);box-shadow:0 0 0 3px rgba(38,181,181,0.10);}
.search-icon{position:absolute;left:11px;top:50%;transform:translateY(-50%);color:var(--muted);}

/* TABLE WRAPPER — scrolls horizontally on mobile */
.table-wrap{width:100%;overflow-x:auto;-webkit-overflow-scrolling:touch;}

/* TABLE */
.bookings-table{width:100%;border-collapse:collapse;min-width:620px;}
.bookings-table th{font-size:10.5px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.8px;padding:11px 16px;text-align:left;border-bottom:1.5px solid var(--border);background:var(--bg2);white-space:nowrap;}
.bookings-table td{padding:12px 16px;border-bottom:1px solid var(--border);vertical-align:middle;font-family:var(--ff2);}
.bookings-table tr:last-child td{border-bottom:none;}
.bookings-table tbody tr{transition:background 0.15s;}
.bookings-table tbody tr:hover{background:var(--bg2);}

/* CELLS */
.id-badge{width:34px;height:34px;border-radius:9px;background:var(--bg2);display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:800;color:var(--dark2);}
.user-cell{display:flex;align-items:center;gap:9px;}
.user-av{width:34px;height:34px;border-radius:50%;background:var(--dark2);display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:800;color:#fff;flex-shrink:0;}
.user-name{font-size:13px;font-weight:700;color:var(--text);}
.flight-tag{display:inline-flex;align-items:center;gap:5px;padding:5px 10px;border-radius:8px;background:var(--dark);color:#fff;font-size:11px;font-weight:700;white-space:nowrap;}
.seats-badge{width:30px;height:30px;border-radius:8px;background:var(--gold);color:var(--dark);font-size:13px;font-weight:800;display:flex;align-items:center;justify-content:center;}
.seats-badge.many{background:var(--dark2);color:#fff;}
.price-val{font-size:13px;font-weight:800;color:var(--text);white-space:nowrap;}
.date-val{font-size:12px;color:var(--muted);font-weight:600;white-space:nowrap;}

/* STATUS BADGES */
.status-badge{display:inline-flex;align-items:center;gap:5px;padding:4px 11px;border-radius:20px;font-size:11px;font-weight:700;white-space:nowrap;}
.status-badge::before{content:'';width:5px;height:5px;border-radius:50%;flex-shrink:0;}
.status-confirmed{background:rgba(38,181,181,0.12);color:var(--teal2);}
.status-confirmed::before{background:var(--teal2);}
.status-pending{background:rgba(201,162,39,0.15);color:#9A7A1C;}
.status-pending::before{background:var(--gold);}
.status-cancelled{background:rgba(224,82,82,0.10);color:#c04040;}
.status-cancelled::before{background:#e05252;}
.status-default{background:var(--bg2);color:var(--muted);}
.status-default::before{background:var(--muted);}

/* EMPTY */
.empty-state{text-align:center;padding:52px 20px;color:var(--muted);}
.empty-icon{font-size:44px;margin-bottom:12px;opacity:0.35;}
.empty-text{font-size:13px;font-family:var(--ff2);}
.no-results-row td{text-align:center;padding:28px;color:var(--muted);font-family:var(--ff2);font-size:13px;}

/* ── RESPONSIVE ── */
@media(max-width:1024px){
  .stat-chips{grid-template-columns:repeat(2,1fr);}
}
@media(max-width:768px){
  .main{padding:18px 14px;}
  .stat-chips{grid-template-columns:repeat(2,1fr);}
  .search-box input{width:160px;}
}
@media(max-width:480px){
  .page-title{font-size:20px;}
  .page-header{flex-direction:column;gap:10px;}
  .filter-tabs{width:100%;}
  .filter-tab{flex:1;text-align:center;}
  .stat-chips{grid-template-columns:1fr 1fr;}
  .card-header{flex-direction:column;align-items:flex-start;}
  .search-box,.search-box input{width:100%;}
}

@keyframes fadeUp{from{opacity:0;transform:translateY(12px);}to{opacity:1;transform:translateY(0);}}
</style>
@endpush

@section('content')
@php
  $total     = $bookings->count();
  $confirmed = $bookings->where('status','confirmed')->count();
  $pending   = $bookings->where('status','pending')->count();
  $cancelled = $bookings->where('status','cancelled')->count();
@endphp
<div class="main">

  <div class="page-header">
    <div>
      <div class="page-label">Booking Management</div>
      <div class="page-title">Bookings</div>
    </div>
    <div class="filter-tabs">
      <button class="filter-tab active" onclick="filterStatus('all',this)">All</button>
      <button class="filter-tab" onclick="filterStatus('confirmed',this)">Confirmed</button>
      <button class="filter-tab" onclick="filterStatus('pending',this)">Pending</button>
      <button class="filter-tab" onclick="filterStatus('cancelled',this)">Cancelled</button>
    </div>
  </div>

  <div class="stat-chips">
    <div class="chip">
      <div class="chip-icon dark">✈️</div>
      <div><div class="chip-val">{{ $total }}</div><div class="chip-lbl">Total</div></div>
    </div>
    <div class="chip">
      <div class="chip-icon teal">✅</div>
      <div><div class="chip-val">{{ $confirmed }}</div><div class="chip-lbl">Confirmed</div></div>
    </div>
    <div class="chip">
      <div class="chip-icon gold">⏳</div>
      <div><div class="chip-val">{{ $pending }}</div><div class="chip-lbl">Pending</div></div>
    </div>
    <div class="chip">
      <div class="chip-icon red">❌</div>
      <div><div class="chip-val">{{ $cancelled }}</div><div class="chip-lbl">Cancelled</div></div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <div>
        <div class="card-title">All Bookings</div>
        <div class="card-sub">Complete booking history</div>
      </div>
      <div class="search-box">
        <svg class="search-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
        <input type="text" placeholder="Search bookings…" oninput="searchTable(this.value)">
      </div>
    </div>

    @if($bookings->isEmpty())
    <div class="empty-state">
      <div class="empty-icon">🎫</div>
      <div class="empty-text">No bookings found.</div>
    </div>
    @else
    <div class="table-wrap">
      <table class="bookings-table" id="bookingsTable">
        <thead>
          <tr>
            <th>ID</th>
            <th>Passenger</th>
            <th>Flight</th>
            <th>Seats</th>
            <th>Price</th>
            <th>Status</th>
            <th>Date</th>
          </tr>
        </thead>
        <tbody>
          @foreach($bookings as $booking)
          @php
            $status = strtolower($booking->status ?? 'pending');
            $statusClass = match($status){
              'confirmed'=>'status-confirmed','pending'=>'status-pending',
              'cancelled'=>'status-cancelled',default=>'status-default'
            };
            $seats    = $booking->seats_booked ?? 1;
            $price    = $booking->total_price  ?? 0;
            $name     = $booking->user?->name  ?? 'N/A';
            $initials = strtoupper(implode('',array_map(fn($w)=>$w[0],array_slice(explode(' ',$name),0,2))));
          @endphp
          <tr data-status="{{ $status }}" data-search="{{ strtolower($name.' '.$booking->flight?->flight_number) }}">
            <td><div class="id-badge">#{{ $booking->id }}</div></td>
            <td>
              <div class="user-cell">
                <div class="user-av">{{ $initials }}</div>
                <div class="user-name">{{ $name }}</div>
              </div>
            </td>
            <td><div class="flight-tag">✈ {{ $booking->flight?->flight_number ?? 'N/A' }}</div></td>
            <td><div class="seats-badge {{ $seats > 3 ? 'many' : '' }}">{{ $seats }}</div></td>
            <td><span class="price-val">${{ $price >= 1000 ? number_format($price/1000,1).'K' : number_format($price) }}</span></td>
            <td><span class="status-badge {{ $statusClass }}">{{ ucfirst($status) }}</span></td>
            <td><span class="date-val">{{ $booking->created_at?->format('d M Y') ?? '—' }}</span></td>
          </tr>
          @endforeach
          <tr class="no-results-row" id="noResults" style="display:none;"><td colspan="7">No bookings match your search.</td></tr>
        </tbody>
      </table>
    </div>
    @endif
  </div>

</div>
<script>
function filterStatus(status, btn){
  document.querySelectorAll('.filter-tab').forEach(t=>t.classList.remove('active'));
  btn.classList.add('active');
  document.querySelectorAll('#bookingsTable tbody tr:not(#noResults)').forEach(row=>{
    row.style.display = (status==='all'||row.dataset.status===status) ? '' : 'none';
  });
}
function searchTable(q){
  q = q.toLowerCase();
  let visible = 0;
  document.querySelectorAll('#bookingsTable tbody tr:not(#noResults)').forEach(row=>{
    const show = row.dataset.search?.includes(q) || row.textContent.toLowerCase().includes(q);
    row.style.display = show ? '' : 'none';
    if(show) visible++;
  });
  const nr = document.getElementById('noResults');
  if(nr) nr.style.display = visible===0 ? '' : 'none';
}
</script>
@endsection