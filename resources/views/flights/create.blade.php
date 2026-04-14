{{-- resources/views/flights/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Add Flight — Airline System')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700;800;900&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0;}
:root{
  --dark:#1E3530;--dark2:#2D4A3E;--dark3:#3A5C4E;
  --gold:#C9A227;--gold2:#E8BC35;
  --teal:#26B5B5;--teal2:#1A9E9E;
  --bg:#DFF0EA;--bg2:#E8F4F0;--white:#FFFFFF;
  --text:#1E3530;--muted:#6B8C80;
  --border:rgba(45,74,62,0.10);
  --card-r:20px;--r:12px;
  --ff:'Outfit',sans-serif;--ff2:'DM Sans',sans-serif;
}
body{font-family:var(--ff);background:var(--bg);color:var(--text);min-height:100vh;display:flex;}
.main{flex:1;padding:24px 20px;display:flex;flex-direction:column;gap:20px;overflow:auto;}

/* PAGE HEADER */
.page-header{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;flex-wrap:wrap;animation:fadeUp 0.4s both;}
.page-title{font-size:24px;font-weight:900;color:var(--text);letter-spacing:-0.3px;}
.page-title span{color:var(--teal);}
.page-sub{font-size:13px;color:var(--muted);font-family:var(--ff2);margin-top:3px;}
.btn-back{display:inline-flex;align-items:center;gap:7px;background:var(--bg2);color:var(--dark2);padding:10px 16px;border-radius:var(--r);font-size:13px;font-weight:700;text-decoration:none;transition:all 0.18s;border:1.5px solid var(--border);white-space:nowrap;flex-shrink:0;}
.btn-back:hover{background:var(--border);}

/* ERROR ALERT */
.alert-error{background:rgba(231,76,60,0.08);border:1.5px solid rgba(231,76,60,0.2);border-radius:var(--r);padding:14px 16px;animation:fadeUp 0.4s both;}
.alert-error ul{padding-left:16px;font-size:13px;color:#c0392b;font-family:var(--ff2);}

/* FORM LAYOUT — 2-col on desktop, 1-col on mobile */
.form-grid{display:grid;grid-template-columns:1.4fr 1fr;gap:20px;animation:fadeUp 0.4s 0.05s both;}

/* CARD */
.card{background:var(--white);border-radius:var(--card-r);padding:24px;box-shadow:0 2px 20px rgba(30,53,48,0.06);}
.card-title{font-size:16px;font-weight:800;color:var(--text);margin-bottom:4px;}
.card-sub{font-size:12px;color:var(--muted);font-family:var(--ff2);margin-bottom:22px;}

/* FIELDS */
.field{display:flex;flex-direction:column;gap:6px;margin-bottom:18px;}
.field:last-of-type{margin-bottom:0;}
.field label{font-size:11px;font-weight:700;color:var(--dark2);text-transform:uppercase;letter-spacing:0.7px;}
.field input,.field select{
  width:100%;padding:12px 14px;
  border:1.5px solid var(--border);
  border-radius:var(--r);
  font-size:14px;font-family:var(--ff2);color:var(--text);
  background:var(--bg2);
  outline:none;transition:border-color 0.18s,box-shadow 0.18s,background 0.18s;
  appearance:none;-webkit-appearance:none;
}
.field input:focus,.field select:focus{
  border-color:var(--teal);
  box-shadow:0 0 0 3px rgba(38,181,181,0.12);
  background:var(--white);
}
.field input::placeholder{color:var(--muted);}
.input-icon-wrap{position:relative;}
.input-icon-wrap input,.input-icon-wrap select{padding-left:38px;}
.input-icon{position:absolute;left:12px;top:50%;transform:translateY(-50%);font-size:14px;pointer-events:none;color:var(--muted);}
.field-error{font-size:11px;color:#e74c3c;font-family:var(--ff2);margin-top:2px;}

/* 2-col row inside form */
.row-2{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:18px;}
.row-2 .field{margin-bottom:0;}

/* Route visual */
.route-visual{display:flex;align-items:center;gap:8px;padding:12px 14px;background:var(--bg2);border-radius:var(--r);margin-bottom:18px;border:1.5px solid var(--border);}
.route-dot{width:9px;height:9px;border-radius:50%;background:var(--teal);flex-shrink:0;}
.route-dot.dest{background:var(--gold2);}
.route-line-v{flex:1;height:2px;background:linear-gradient(90deg,var(--teal),var(--gold2));border-radius:2px;}
.route-plane{font-size:16px;}

/* Submit button */
.btn-submit{
  width:100%;padding:13px;
  background:var(--dark2);color:#fff;
  border:none;border-radius:var(--r);
  font-size:15px;font-weight:800;font-family:var(--ff);
  cursor:pointer;transition:all 0.18s;
  display:flex;align-items:center;justify-content:center;gap:8px;
  margin-top:6px;
}
.btn-submit:hover{background:var(--dark3);transform:translateY(-2px);box-shadow:0 6px 20px rgba(45,74,62,0.3);}
.btn-submit:active{transform:translateY(0);}

/* SIDEBAR / INFO CARD */
.info-card{background:var(--dark2);border-radius:var(--card-r);padding:24px;color:#fff;}
.info-card .card-title{color:#fff;margin-bottom:4px;}
.info-card .card-sub{color:rgba(255,255,255,0.5);margin-bottom:20px;}
.info-tip{display:flex;align-items:flex-start;gap:11px;padding:12px;background:rgba(255,255,255,0.06);border-radius:var(--r);margin-bottom:10px;}
.info-tip:last-of-type{margin-bottom:0;}
.tip-icon{font-size:17px;flex-shrink:0;margin-top:1px;}
.tip-text{font-size:13px;color:rgba(255,255,255,0.7);font-family:var(--ff2);line-height:1.5;}
.tip-title{font-size:13px;font-weight:700;color:#fff;margin-bottom:3px;}

/* Live preview */
.preview-card{background:rgba(255,255,255,0.07);border-radius:var(--r);padding:14px;margin-top:18px;}
.preview-label{font-size:10px;font-weight:700;color:rgba(255,255,255,0.4);text-transform:uppercase;letter-spacing:0.8px;margin-bottom:8px;}
.preview-route{display:flex;align-items:center;gap:7px;font-size:14px;font-weight:800;color:#fff;flex-wrap:wrap;}
.preview-arrow{color:var(--gold2);}
.preview-price{font-size:22px;font-weight:900;color:var(--gold2);margin-top:5px;}
.preview-price-sub{font-size:11px;color:rgba(255,255,255,0.45);font-family:var(--ff2);}

/* ── RESPONSIVE ── */
@media(max-width:900px){
  .form-grid{grid-template-columns:1fr;}
  /* Sidebar goes below form on tablet */
}
@media(max-width:600px){
  .main{padding:16px 14px;}
  .row-2{grid-template-columns:1fr;}
  .card{padding:18px;}
  .info-card{padding:18px;}
}
@media(max-width:480px){
  .page-title{font-size:20px;}
  .page-header{flex-direction:column;gap:10px;}
  .btn-back{align-self:flex-start;}
}

@keyframes fadeUp{from{opacity:0;transform:translateY(14px);}to{opacity:1;transform:translateY(0);}}
</style>
@endpush

@section('content')
<div class="main">

  {{-- PAGE HEADER --}}
  <div class="page-header">
    <div>
      <div class="page-title">Add <span>Flight</span></div>
      <div class="page-sub">Create a new flight route in the system</div>
    </div>
    <a href="{{ route('flights.index') }}" class="btn-back">← Back to Flights</a>
  </div>

  {{-- VALIDATION ERRORS --}}
  @if($errors->any())
  <div class="alert-error">
    <ul>
      @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
  @endif

  {{-- FORM + SIDEBAR GRID --}}
  <div class="form-grid">

    {{-- MAIN FORM CARD --}}
    <div class="card">
      <div class="card-title">Flight Details</div>
      <div class="card-sub">Fill in the route and schedule information</div>

      <form action="{{ route('flights.store') }}" method="POST" id="flightForm">
        @csrf

        {{-- Flight Number --}}
        <div class="field">
          <label>Flight Number</label>
          <div class="input-icon-wrap">
            <span class="input-icon">✈</span>
            <input type="text" name="flight_number"
                   value="{{ old('flight_number') }}"
                   placeholder="e.g. PK-456"
                   id="inp_flight_number">
          </div>
          @error('flight_number')<span class="field-error">{{ $message }}</span>@enderror
        </div>

        {{-- Route visual --}}
        <div class="route-visual">
          <div class="route-dot"></div>
          <div class="route-line-v"></div>
          <span class="route-plane">✈</span>
          <div class="route-line-v"></div>
          <div class="route-dot dest"></div>
        </div>

        {{-- From / To --}}
        <div class="row-2">
          <div class="field">
            <label>From Airport</label>
            <div class="input-icon-wrap">
              <span class="input-icon">🛫</span>
              <select name="from_airport_id" id="inp_from">
                <option value="">Select airport</option>
                @foreach($airports as $airport)
                <option value="{{ $airport->id }}" {{ old('from_airport_id') == $airport->id ? 'selected' : '' }}>
                  {{ $airport->name }}
                </option>
                @endforeach
              </select>
            </div>
            @error('from_airport_id')<span class="field-error">{{ $message }}</span>@enderror
          </div>

          <div class="field">
            <label>To Airport</label>
            <div class="input-icon-wrap">
              <span class="input-icon">🛬</span>
              <select name="to_airport_id" id="inp_to">
                <option value="">Select airport</option>
                @foreach($airports as $airport)
                <option value="{{ $airport->id }}" {{ old('to_airport_id') == $airport->id ? 'selected' : '' }}>
                  {{ $airport->name }}
                </option>
                @endforeach
              </select>
            </div>
            @error('to_airport_id')<span class="field-error">{{ $message }}</span>@enderror
          </div>
        </div>

        {{-- From Airport --}}
<select name="source_airport_id" required
  style="width:100%; padding:11px 14px; border:1.5px solid #d0e8dc; border-radius:10px; font-size:14px; color:#1a3d2b; outline:none; background:#fff;">
  <option value="">Select Origin Airport</option>
  @foreach($airports as $airport)
    <option value="{{ $airport->id }}">{{ $airport->name }} ({{ $airport->code }}) - {{ $airport->city }}</option>
  @endforeach
</select>

{{-- To Airport --}}
<select name="destination_airport_id" required
  style="width:100%; padding:11px 14px; border:1.5px solid #d0e8dc; border-radius:10px; font-size:14px; color:#1a3d2b; outline:none; background:#fff;">
  <option value="">Select Destination Airport</option>
  @foreach($airports as $airport)
    <option value="{{ $airport->id }}">{{ $airport->name }} ({{ $airport->code }}) - {{ $airport->city }}</option>
  @endforeach
</select>

        {{-- Departure / Arrival --}}
        <div class="row-2">
          <div class="field">
            <label>Departure Time</label>
            <div class="input-icon-wrap">
              <span class="input-icon">🕐</span>
              <input type="datetime-local" name="departure_time" value="{{ old('departure_time') }}">
            </div>
            @error('departure_time')<span class="field-error">{{ $message }}</span>@enderror
          </div>

          <div class="field">
            <label>Arrival Time</label>
            <div class="input-icon-wrap">
              <span class="input-icon">🕔</span>
              <input type="datetime-local" name="arrival_time" value="{{ old('arrival_time') }}">
            </div>
            @error('arrival_time')<span class="field-error">{{ $message }}</span>@enderror
          </div>
        </div>

        {{-- Price --}}
        <div class="field">
          <label>Price per Seat (USD)</label>
          <div class="input-icon-wrap">
            <span class="input-icon" style="font-size:13px;font-weight:800;color:var(--dark2);">$</span>
            <input type="number" name="price" step="0.01" min="0"
                   value="{{ old('price') }}"
                   placeholder="0.00"
                   id="inp_price">
          </div>
          @error('price')<span class="field-error">{{ $message }}</span>@enderror
        </div>

        <button type="submit" class="btn-submit">✈ Add Flight</button>

      </form>
    </div>

    {{-- SIDEBAR --}}
    <div>
      <div class="info-card">
        <div class="card-title">Quick Tips</div>
        <div class="card-sub">Things to keep in mind</div>

        <div class="info-tip">
          <span class="tip-icon">✈</span>
          <div>
            <div class="tip-title">Flight Number</div>
            <div class="tip-text">Use standard IATA format like PK-301 or EK-601 for easy identification.</div>
          </div>
        </div>
        <div class="info-tip">
          <span class="tip-icon">🕐</span>
          <div>
            <div class="tip-title">Schedule</div>
            <div class="tip-text">Make sure arrival time is always after departure time.</div>
          </div>
        </div>
        <div class="info-tip">
          <span class="tip-icon">💰</span>
          <div>
            <div class="tip-title">Pricing</div>
            <div class="tip-text">Price is per seat. Passengers will pay based on seats booked.</div>
          </div>
        </div>

        {{-- Live Preview --}}
        <div class="preview-card">
          <div class="preview-label">Live Preview</div>
          <div class="preview-route">
            <span id="prev_from">—</span>
            <span class="preview-arrow">✈</span>
            <span id="prev_to">—</span>
          </div>
          <div class="preview-price" id="prev_price">$0</div>
          <div class="preview-price-sub" id="prev_fn">Flight —</div>
        </div>
      </div>
    </div>

  </div>

</div>

<script>
function updatePreview(){
  const from  = document.getElementById('inp_from');
  const to    = document.getElementById('inp_to');
  const price = document.getElementById('inp_price');
  const fn    = document.getElementById('inp_flight_number');
  const fromText = from.options[from.selectedIndex]?.text ?? '—';
  const toText   = to.options[to.selectedIndex]?.text ?? '—';
  const priceVal = parseFloat(price?.value) || 0;
  const fnVal    = fn?.value || '—';
  document.getElementById('prev_from').textContent  = fromText === 'Select airport' ? '—' : fromText.split(' ')[0];
  document.getElementById('prev_to').textContent    = toText   === 'Select airport' ? '—' : toText.split(' ')[0];
  document.getElementById('prev_price').textContent = '$' + priceVal.toLocaleString();
  document.getElementById('prev_fn').textContent    = 'Flight ' + fnVal;
}
['inp_from','inp_to','inp_price','inp_flight_number'].forEach(id=>{
  const el = document.getElementById(id);
  el?.addEventListener('input',  updatePreview);
  el?.addEventListener('change', updatePreview);
});
</script>
@endsection