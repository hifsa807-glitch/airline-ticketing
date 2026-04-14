{{-- resources/views/airports/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Add Airport — Airline System')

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

.page-header{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;flex-wrap:wrap;animation:fadeUp 0.4s both;}
.page-label{font-size:11px;font-weight:700;color:var(--teal);text-transform:uppercase;letter-spacing:1.2px;font-family:var(--ff2);margin-bottom:4px;}
.page-title{font-size:24px;font-weight:900;color:var(--text);letter-spacing:-0.5px;}
.back-btn{display:inline-flex;align-items:center;gap:7px;padding:10px 18px;border-radius:var(--r);background:var(--white);color:var(--dark2);font-family:var(--ff);font-weight:700;font-size:13px;text-decoration:none;border:1.5px solid var(--border);transition:all 0.2s;box-shadow:0 2px 8px rgba(30,53,48,0.06);white-space:nowrap;flex-shrink:0;}
.back-btn:hover{background:var(--dark2);color:#fff;border-color:var(--dark2);}
.back-btn svg{width:15px;height:15px;}

.alert-success{background:rgba(38,181,181,0.10);border:1.5px solid rgba(38,181,181,0.3);border-radius:var(--r);padding:13px 16px;font-family:var(--ff2);font-size:13px;color:var(--teal2);font-weight:600;display:flex;align-items:center;gap:10px;}

.form-card{background:var(--white);border-radius:var(--card-r);box-shadow:0 2px 24px rgba(30,53,48,0.07);overflow:hidden;animation:fadeUp 0.5s 0.08s both;}
.form-card-header{background:var(--dark);padding:20px 24px;display:flex;align-items:center;gap:14px;}
.form-icon{width:44px;height:44px;border-radius:12px;background:rgba(201,162,39,0.2);display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0;}
.form-card-title{font-size:16px;font-weight:800;color:#fff;}
.form-card-sub{font-size:12px;color:rgba(255,255,255,0.5);font-family:var(--ff2);margin-top:2px;}
.form-body{padding:24px;}

.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
.form-group{display:flex;flex-direction:column;gap:7px;}
.form-group.full{grid-column:1/-1;}
.form-label{font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.9px;font-family:var(--ff2);}
.form-input{width:100%;padding:12px 14px;border:1.5px solid var(--border);border-radius:var(--r);font-family:var(--ff2);font-size:14px;color:var(--text);background:var(--bg);outline:none;transition:all 0.2s;-webkit-appearance:none;appearance:none;}
.form-input::placeholder{color:var(--muted);opacity:0.7;}
.form-input:focus{border-color:var(--teal);background:var(--white);box-shadow:0 0 0 3px rgba(38,181,181,0.12);}
.code-input{text-transform:uppercase;letter-spacing:4px;font-weight:800;font-size:16px;font-family:var(--ff);text-align:center;}
.field-error{font-size:11px;color:#e05252;font-family:var(--ff2);}

.form-footer{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-top:22px;padding-top:18px;border-top:1.5px solid var(--border);}
.form-hint{font-size:12px;color:var(--muted);font-family:var(--ff2);}
.btn-primary{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:13px 28px;border-radius:var(--r);background:var(--gold);color:var(--dark);font-family:var(--ff);font-weight:800;font-size:14px;border:none;cursor:pointer;transition:all 0.2s;box-shadow:0 4px 14px rgba(201,162,39,0.3);}
.btn-primary:hover{background:var(--gold2);transform:translateY(-1px);}
.btn-primary svg{width:16px;height:16px;}

/* ── RESPONSIVE ── */
@media(max-width:768px){
  .main{padding:20px 16px;}
  .form-grid{grid-template-columns:1fr;}
  .form-group.full{grid-column:1;}
}
@media(max-width:480px){
  .page-title{font-size:20px;}
  .page-header{flex-direction:column;gap:10px;}
  .back-btn{align-self:flex-start;}
  .form-body{padding:16px;}
  .form-footer{flex-direction:column-reverse;align-items:stretch;}
  .btn-primary{width:100%;}
}

@keyframes fadeUp{from{opacity:0;transform:translateY(12px);}to{opacity:1;transform:translateY(0);}}
</style>
@endpush

@section('content')
<div class="main">

  <div class="page-header">
    <div>
      <div class="page-label">Airport Management</div>
      <div class="page-title">Add New Airport</div>
    </div>
    <a href="{{ route('airports.index') }}" class="back-btn">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 12H5M12 5l-7 7 7 7"/></svg>
      Back to Airports
    </a>
  </div>

  @if(session('success'))
  <div class="alert-success">
    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6L9 17l-5-5"/></svg>
    {{ session('success') }}
  </div>
  @endif

  <div class="form-card">
    <div class="form-card-header">
      <div class="form-icon">🛬</div>
      <div>
        <div class="form-card-title">Airport Details</div>
        <div class="form-card-sub">Fill in all fields to register a new airport</div>
      </div>
    </div>
    <div class="form-body">
      <form method="POST" action="{{ route('airports.store') }}">
        @csrf
        <div class="form-grid">
          <div class="form-group full">
            <label class="form-label">Airport Name</label>
            <input class="form-input" type="text" name="name" placeholder="e.g. Jinnah International Airport" value="{{ old('name') }}" required>
            @error('name')<span class="field-error">{{ $message }}</span>@enderror
          </div>
          <div class="form-group">
            <label class="form-label">City</label>
            <input class="form-input" type="text" name="city" placeholder="e.g. Karachi" value="{{ old('city') }}" required>
            @error('city')<span class="field-error">{{ $message }}</span>@enderror
          </div>
          <div class="form-group">
            <label class="form-label">Country</label>
            <input class="form-input" type="text" name="country" placeholder="e.g. Pakistan" value="{{ old('country') }}" required>
            @error('country')<span class="field-error">{{ $message }}</span>@enderror
          </div>
          <div class="form-group">
            <label class="form-label">IATA Code</label>
            <input class="form-input code-input" type="text" name="code" placeholder="KHI" maxlength="4" value="{{ old('code') }}" required>
            @error('code')<span class="field-error">{{ $message }}</span>@enderror
          </div>
        </div>
        <div class="form-footer">
          <span class="form-hint">* All fields are required</span>
          <button type="submit" class="btn-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12l7 7 7-7"/></svg>
            Add Airport
          </button>
        </div>
      </form>
    </div>
  </div>

</div>
@endsection