@extends('layouts.app')

@section('title', 'Submit Ticket')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700;800;900&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0;}
:root{
  --dark:#1E3530;--dark2:#2D4A3E;--dark3:#3A5C4E;
  --gold:#C9A227;--teal:#26B5B5;--teal2:#1A9E9E;
  --bg:#DFF0EA;--bg2:#E8F4F0;--white:#FFFFFF;
  --text:#1E3530;--muted:#6B8C80;--border:rgba(45,74,62,0.10);
  --card-r:20px;--r:12px;--ff:'Outfit',sans-serif;--ff2:'DM Sans',sans-serif;
}
body{font-family:var(--ff);background:var(--bg);color:var(--text);min-height:100vh;display:flex;}
.main{flex:1;padding:28px;display:flex;flex-direction:column;gap:22px;overflow:auto;}
.card{background:var(--white);border-radius:var(--card-r);padding:32px;box-shadow:0 2px 20px rgba(30,53,48,0.06);animation:fadeUp 0.4s both;max-width:700px;}
.card-title{font-size:20px;font-weight:900;color:var(--text);margin-bottom:4px;}
.card-sub{font-size:13px;color:var(--muted);font-family:var(--ff2);margin-bottom:28px;}
.form-group{display:flex;flex-direction:column;gap:7px;margin-bottom:20px;}
.form-label{font-size:13px;font-weight:700;color:var(--text);}
.form-control{width:100%;padding:12px 14px;border:1.5px solid #d0e8dc;border-radius:var(--r);font-size:14px;color:var(--text);font-family:var(--ff2);outline:none;background:#fff;transition:border 0.18s;}
.form-control:focus{border-color:var(--teal);box-shadow:0 0 0 3px rgba(38,181,181,0.1);}
.form-error{font-size:12px;color:#E53E3E;font-family:var(--ff2);}
.btn{display:inline-flex;align-items:center;gap:6px;padding:12px 22px;border-radius:var(--r);font-size:14px;font-weight:700;text-decoration:none;border:none;cursor:pointer;transition:all 0.18s;font-family:var(--ff);}
.btn-teal{background:var(--teal);color:#fff;}
.btn-teal:hover{background:var(--teal2);transform:translateY(-1px);box-shadow:0 4px 12px rgba(38,181,181,0.3);}
.btn-dark{background:var(--dark2);color:#fff;}
.btn-dark:hover{background:var(--dark3);}
@keyframes fadeUp{from{opacity:0;transform:translateY(14px);}to{opacity:1;transform:translateY(0);}}
</style>
@endpush

@section('content')
<div class="main">
<div class="card">
  <div class="card-title">🎫 Submit Support Ticket</div>
  <div class="card-sub">Describe your issue and our team will get back to you</div>

  <form method="POST" action="{{ route('helpdesk.store') }}">
    @csrf

    <div class="form-group">
      <label class="form-label">Title / Subject *</label>
      <input type="text" name="title" class="form-control"
             placeholder="Brief description of your issue"
             value="{{ old('title') }}">
      @error('title')<span class="form-error">{{ $message }}</span>@enderror
    </div>

    <div class="form-group">
      <label class="form-label">Priority *</label>
      <select name="priority" class="form-control">
        <option value="low"    {{ old('priority')=='low'    ?'selected':'' }}>🟢 Low — Minor issue</option>
        <option value="medium" {{ old('priority','medium')=='medium'?'selected':'' }}>🟡 Medium — Moderate issue</option>
        <option value="high"   {{ old('priority')=='high'   ?'selected':'' }}>🔴 High — Urgent issue</option>
      </select>
      @error('priority')<span class="form-error">{{ $message }}</span>@enderror
    </div>

    <div class="form-group">
      <label class="form-label">Description *</label>
      <textarea name="description" rows="6" class="form-control"
                placeholder="Explain your issue in detail...">{{ old('description') }}</textarea>
      @error('description')<span class="form-error">{{ $message }}</span>@enderror
    </div>

    <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:8px;">
      <button type="submit" class="btn btn-teal">🚀 Submit Ticket</button>
      <a href="{{ route('helpdesk.index') }}" class="btn btn-dark">← Back</a>
    </div>
  </form>
</div>
</div>
@endsection