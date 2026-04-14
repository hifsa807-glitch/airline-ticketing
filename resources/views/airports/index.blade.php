{{-- resources/views/airports/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Airports — Airline System')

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
.btn-add{display:inline-flex;align-items:center;gap:7px;padding:11px 20px;border-radius:var(--r);background:var(--gold);color:var(--dark);font-family:var(--ff);font-weight:800;font-size:13px;text-decoration:none;transition:all 0.2s;box-shadow:0 4px 14px rgba(201,162,39,0.3);white-space:nowrap;flex-shrink:0;}
.btn-add:hover{background:var(--gold2);transform:translateY(-1px);}
.btn-add svg{width:15px;height:15px;}

/* ALERT */
.alert-success{background:rgba(38,181,181,0.10);border:1.5px solid rgba(38,181,181,0.3);border-radius:var(--r);padding:13px 16px;font-family:var(--ff2);font-size:13px;color:var(--teal2);font-weight:600;display:flex;align-items:center;gap:10px;}

/* STAT CHIPS */
.stat-chips{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;animation:fadeUp 0.45s 0.05s both;}
.chip{background:var(--white);border-radius:16px;padding:14px 18px;box-shadow:0 2px 12px rgba(30,53,48,0.06);display:flex;align-items:center;gap:12px;}
.chip-icon{width:42px;height:42px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:19px;flex-shrink:0;}
.chip-icon.gold{background:rgba(201,162,39,0.15);}
.chip-icon.teal{background:rgba(38,181,181,0.12);}
.chip-icon.dark{background:rgba(45,74,62,0.10);}
.chip-val{font-size:22px;font-weight:900;color:var(--text);line-height:1;}
.chip-lbl{font-size:11px;color:var(--muted);font-family:var(--ff2);margin-top:2px;}

/* CARD */
.card{background:var(--white);border-radius:var(--card-r);box-shadow:0 2px 20px rgba(30,53,48,0.07);overflow:hidden;animation:fadeUp 0.5s 0.1s both;}
.card-header{padding:18px 22px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;border-bottom:1.5px solid var(--border);}
.card-title{font-size:16px;font-weight:800;color:var(--text);}
.card-sub{font-size:12px;color:var(--muted);font-family:var(--ff2);margin-top:2px;}

/* SEARCH */
.search-box{position:relative;}
.search-box input{padding:9px 14px 9px 36px;border:1.5px solid var(--border);border-radius:var(--r);font-family:var(--ff2);font-size:13px;color:var(--text);background:var(--bg);outline:none;width:200px;max-width:100%;transition:all 0.2s;}
.search-box input:focus{border-color:var(--teal);background:var(--white);box-shadow:0 0 0 3px rgba(38,181,181,0.1);}
.search-icon{position:absolute;left:11px;top:50%;transform:translateY(-50%);color:var(--muted);}

/* TABLE WRAPPER — horizontal scroll on small screens */
.table-wrap{width:100%;overflow-x:auto;-webkit-overflow-scrolling:touch;}

/* TABLE */
.airports-table{width:100%;border-collapse:collapse;min-width:480px;}
.airports-table th{font-size:10.5px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.8px;padding:11px 18px;text-align:left;border-bottom:1.5px solid var(--border);background:var(--bg2);white-space:nowrap;}
.airports-table td{padding:13px 18px;border-bottom:1px solid var(--border);vertical-align:middle;font-family:var(--ff2);}
.airports-table tr:last-child td{border-bottom:none;}
.airports-table tbody tr{transition:background 0.15s;}
.airports-table tbody tr:hover{background:var(--bg2);}

.row-num{width:28px;height:28px;border-radius:8px;background:var(--bg2);display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;color:var(--muted);}
.airport-name{font-size:13px;font-weight:700;color:var(--text);}
.location-tag{display:inline-flex;align-items:center;gap:5px;font-size:13px;color:var(--text);font-weight:600;}
.location-tag svg{width:12px;height:12px;color:var(--muted);flex-shrink:0;}
.code-badge{display:inline-block;padding:5px 11px;border-radius:8px;background:var(--dark);color:#fff;font-size:12px;font-weight:800;letter-spacing:3px;font-family:var(--ff);}

/* EMPTY */
.empty-state{text-align:center;padding:52px 20px;color:var(--muted);}
.empty-icon{font-size:44px;margin-bottom:12px;opacity:0.35;}
.empty-text{font-size:13px;font-family:var(--ff2);margin-bottom:16px;}
.no-results-row td{text-align:center;padding:32px;color:var(--muted);font-family:var(--ff2);font-size:13px;}

/* ── RESPONSIVE ── */
@media(max-width:768px){
  .main{padding:18px 14px;}
  .stat-chips{grid-template-columns:1fr 1fr;}
  .stat-chips .chip:last-child{grid-column:1/-1;}
  .search-box input{width:160px;}
}
@media(max-width:480px){
  .page-title{font-size:20px;}
  .page-header{flex-direction:column;gap:10px;}
  .btn-add{align-self:flex-start;}
  .stat-chips{grid-template-columns:1fr;}
  .stat-chips .chip:last-child{grid-column:1;}
  .card-header{flex-direction:column;align-items:flex-start;}
  .search-box input{width:100%;}
  .search-box{width:100%;}
}

@keyframes fadeUp{from{opacity:0;transform:translateY(12px);}to{opacity:1;transform:translateY(0);}}
</style>
@endpush

@section('content')
<div class="main">

  <div class="page-header">
    <div>
      <div class="page-label">Airport Management</div>
      <div class="page-title">Airports</div>
    </div>
    <a href="{{ route('airports.create') }}" class="btn-add">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
      Add Airport
    </a>
  </div>

  @if(session('success'))
  <div class="alert-success">
    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6L9 17l-5-5"/></svg>
    {{ session('success') }}
  </div>
  @endif

  <div class="stat-chips">
    <div class="chip">
      <div class="chip-icon gold">🌍</div>
      <div><div class="chip-val">{{ $airports->count() }}</div><div class="chip-lbl">Total Airports</div></div>
    </div>
    <div class="chip">
      <div class="chip-icon teal">🏙️</div>
      <div><div class="chip-val">{{ $airports->pluck('city')->unique()->count() }}</div><div class="chip-lbl">Cities</div></div>
    </div>
    <div class="chip">
      <div class="chip-icon dark">🗺️</div>
      <div><div class="chip-val">{{ $airports->pluck('country')->unique()->count() }}</div><div class="chip-lbl">Countries</div></div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <div>
        <div class="card-title">All Airports</div>
        <div class="card-sub">Complete list of registered airports</div>
      </div>
      <div class="search-box">
        <svg class="search-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
        <input type="text" id="airportSearch" placeholder="Search airports…" oninput="filterTable(this.value)">
      </div>
    </div>

    @if($airports->isEmpty())
    <div class="empty-state">
      <div class="empty-icon">🛬</div>
      <div class="empty-text">No airports registered yet.</div>
      <a href="{{ route('airports.create') }}" class="btn-add" style="display:inline-flex;">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="15" height="15"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Add First Airport
      </a>
    </div>
    @else
    <div class="table-wrap">
      <table class="airports-table" id="airportTable">
        <thead>
          <tr>
            <th>#</th>
            <th>Airport</th>
            <th>City</th>
            <th>Country</th>
            <th>IATA Code</th>
          </tr>
        </thead>
        <tbody>
          @foreach($airports as $i => $airport)
          <tr>
            <td><div class="row-num">{{ $i + 1 }}</div></td>
            <td><div class="airport-name">{{ $airport->name }}</div></td>
            <td>
              <div class="location-tag">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/><circle cx="12" cy="9" r="2.5"/></svg>
                {{ $airport->city }}
              </div>
            </td>
            <td><span style="font-size:13px;font-weight:600;">{{ $airport->country }}</span></td>
            <td><span class="code-badge">{{ $airport->code }}</span></td>
          </tr>
          @endforeach
          <tr class="no-results-row" id="noResults" style="display:none;">
            <td colspan="5">No airports match your search.</td>
          </tr>
        </tbody>
      </table>
    </div>
    @endif
  </div>

</div>
<script>
function filterTable(q){
  q = q.toLowerCase();
  let visible = 0;
  document.querySelectorAll('#airportTable tbody tr:not(#noResults)').forEach(row=>{
    const show = row.textContent.toLowerCase().includes(q);
    row.style.display = show ? '' : 'none';
    if(show) visible++;
  });
  const nr = document.getElementById('noResults');
  if(nr) nr.style.display = visible === 0 ? '' : 'none';
}
</script>
@endsection