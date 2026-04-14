@extends('layouts.app')

@section('title', 'Support Tickets')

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
.main{flex:1;padding:28px;display:flex;flex-direction:column;gap:22px;overflow:auto;}

.stats-strip{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;}
.stat-card{border-radius:var(--card-r);padding:22px 24px;display:flex;align-items:center;justify-content:space-between;position:relative;overflow:hidden;min-height:90px;animation:fadeUp 0.4s both;}
.stat-card:nth-child(1){background:var(--teal);}
.stat-card:nth-child(2){background:var(--gold);}
.stat-card:nth-child(3){background:var(--dark2);}
.stat-label{font-size:12px;font-weight:600;color:rgba(255,255,255,0.7);margin-bottom:6px;font-family:var(--ff2);}
.stat-val{font-size:30px;font-weight:900;color:#fff;line-height:1;}
.stat-icon{font-size:38px;opacity:0.25;position:absolute;right:20px;bottom:10px;}

.card{background:var(--white);border-radius:var(--card-r);padding:24px;box-shadow:0 2px 20px rgba(30,53,48,0.06);animation:fadeUp 0.4s both;}
.card-title{font-size:17px;font-weight:800;color:var(--text);margin-bottom:3px;}
.card-sub{font-size:12px;color:var(--muted);font-family:var(--ff2);}

.tbl{width:100%;border-collapse:collapse;}
.tbl th{font-size:10.5px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.8px;padding:0 12px 12px 0;text-align:left;border-bottom:1.5px solid var(--border);}
.tbl td{padding:13px 12px 13px 0;border-bottom:1px solid var(--border);vertical-align:middle;font-family:var(--ff2);font-size:13px;}
.tbl tr:last-child td{border-bottom:none;}
.tbl tbody tr:hover{background:var(--bg2);}

.btn{display:inline-flex;align-items:center;gap:6px;padding:9px 18px;border-radius:var(--r);font-size:13px;font-weight:700;text-decoration:none;border:none;cursor:pointer;transition:all 0.18s;font-family:var(--ff);}
.btn-teal{background:var(--teal);color:#fff;}
.btn-teal:hover{background:var(--teal2);transform:translateY(-1px);box-shadow:0 4px 12px rgba(38,181,181,0.3);}
.btn-dark{background:var(--dark2);color:#fff;}
.btn-dark:hover{background:var(--dark3);transform:translateY(-1px);}
.btn-sm{padding:5px 12px;font-size:12px;}

@keyframes fadeUp{from{opacity:0;transform:translateY(14px);}to{opacity:1;transform:translateY(0);}}
@media(max-width:768px){
  .main{padding:16px;gap:16px;}
  .stats-strip{grid-template-columns:1fr 1fr;}
  .stats-strip .stat-card:last-child{grid-column:1/-1;}
}
@media(max-width:480px){
  .stats-strip{grid-template-columns:1fr;}
  .stats-strip .stat-card:last-child{grid-column:auto;}
}
</style>
@endpush

@section('content')
<div class="main">

{{-- STATS --}}
<div class="stats-strip">
  @role('admin')
  <div class="stat-card">
    <div><div class="stat-label">Total Tickets</div>
    <div class="stat-val">{{ $tickets->count() }}</div></div>
    <span class="stat-icon">🎫</span>
  </div>
  <div class="stat-card">
    <div><div class="stat-label">In Progress</div>
    <div class="stat-val">{{ $tickets->where('status','in_progress')->count() }}</div></div>
    <span class="stat-icon">⚙️</span>
  </div>
  <div class="stat-card">
    <div><div class="stat-label">Solved</div>
    <div class="stat-val">{{ $tickets->where('status','solved')->count() }}</div></div>
    <span class="stat-icon">✅</span>
  </div>
  @else
    @if(auth()->user()->role==='staff')
    <div class="stat-card">
      <div><div class="stat-label">Assigned</div>
      <div class="stat-val">{{ $tickets->count() }}</div></div>
      <span class="stat-icon">🎫</span>
    </div>
    <div class="stat-card">
      <div><div class="stat-label">In Progress</div>
      <div class="stat-val">{{ $tickets->where('status','in_progress')->count() }}</div></div>
      <span class="stat-icon">⚙️</span>
    </div>
    <div class="stat-card">
      <div><div class="stat-label">Solved</div>
      <div class="stat-val">{{ $tickets->where('status','solved')->count() }}</div></div>
      <span class="stat-icon">✅</span>
    </div>
    @else
    <div class="stat-card">
      <div><div class="stat-label">My Tickets</div>
      <div class="stat-val">{{ $tickets->count() }}</div></div>
      <span class="stat-icon">🎫</span>
    </div>
    <div class="stat-card">
      <div><div class="stat-label">Pending</div>
      <div class="stat-val">{{ $tickets->whereIn('status',['open','pending'])->count() }}</div></div>
      <span class="stat-icon">⏳</span>
    </div>
    <div class="stat-card">
      <div><div class="stat-label">Solved</div>
      <div class="stat-val">{{ $tickets->where('status','solved')->count() }}</div></div>
      <span class="stat-icon">✅</span>
    </div>
    @endif
  @endrole
</div>

{{-- TICKETS TABLE --}}
<div class="card">
  <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:20px;">
    <div>
      <div class="card-title">
        @role('admin') All Support Tickets
        @else
          @if(auth()->user()->role==='staff') My Assigned Tickets
          @else My Support Tickets
          @endif
        @endrole
      </div>
      <div class="card-sub">
        @role('passenger') Submit and track your issues @endrole
        @role('admin') Manage and assign tickets @endrole
        @if(auth()->user()->role==='staff') Resolve your assigned tickets @endif
      </div>
    </div>
    @role('passenger')
    <a href="{{ route('helpdesk.create') }}" class="btn btn-teal">➕ New Ticket</a>
    @endrole
  </div>

  @if($tickets->isEmpty())
  <div style="text-align:center;padding:48px 20px;color:var(--muted);">
    <div style="font-size:48px;opacity:0.3;margin-bottom:12px;">🎫</div>
    <div style="font-size:14px;font-weight:700;">No tickets yet</div>
    @role('passenger')
    <div style="margin-top:16px;">
      <a href="{{ route('helpdesk.create') }}" class="btn btn-teal">➕ Submit First Ticket</a>
    </div>
    @endrole
  </div>
  @else
  <div style="overflow-x:auto;">
    <table class="tbl">
      <thead>
        <tr>
          <th>#</th>
          <th>Title</th>
          @role('admin')<th>User</th>@endrole
          <th>Priority</th>
          <th>Status</th>
          <th>Assigned To</th>
          <th>Date</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        @foreach($tickets as $ticket)
        @php
          $pColors=['low'=>['#e6f4ed','#2D9E5F'],'medium'=>['#fef9e7','#C9A227'],'high'=>['#fde8e8','#E53E3E']];
          $sColors=['open'=>['#e6f7f7','#26B5B5'],'pending'=>['#fef9e7','#C9A227'],'in_progress'=>['#e8f0fd','#3A7BD5'],'solved'=>['#e6f4ed','#2D9E5F']];
          [$pbg,$pcl]=$pColors[$ticket->priority]??['#e6f7f7','#26B5B5'];
          [$sbg,$scl]=$sColors[$ticket->status]??['#e6f7f7','#26B5B5'];
        @endphp
        <tr>
          <td style="font-weight:700;color:var(--muted);">#{{ $ticket->id }}</td>
          <td>
            <div style="font-weight:700;color:var(--text);">{{ Str::limit($ticket->title,35) }}</div>
            <div style="font-size:11px;color:var(--muted);margin-top:2px;">{{ Str::limit($ticket->description,45) }}</div>
          </td>
          @role('admin')
          <td style="font-weight:600;">{{ $ticket->user->name??'—' }}</td>
          @endrole
          <td>
            <span style="background:{{ $pbg }};color:{{ $pcl }};padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;">
              {{ ucfirst($ticket->priority) }}
            </span>
          </td>
          <td>
            <span style="background:{{ $sbg }};color:{{ $scl }};padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;">
              {{ ucfirst(str_replace('_',' ',$ticket->status)) }}
            </span>
          </td>
          <td style="color:var(--muted);">{{ $ticket->assignedAgent->name??'Not assigned' }}</td>
          <td style="color:var(--muted);font-size:12px;">{{ $ticket->created_at->format('d M Y') }}</td>
          <td>
            <a href="{{ route('helpdesk.show',$ticket->id) }}" class="btn btn-dark btn-sm">👁 View</a>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  @endif
</div>

</div>
@endsection