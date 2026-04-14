@extends('layouts.app')

@section('title', 'Ticket #' . $ticket->id)

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700;800;900&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0;}
:root{
  --dark:#1E3530;--dark2:#2D4A3E;--dark3:#3A5C4E;
  --gold:#C9A227;--teal:#26B5B5;--teal2:#1A9E9E;
  --green:#2D9E5F;--green2:#27835A;
  --bg:#DFF0EA;--bg2:#E8F4F0;--white:#FFFFFF;
  --text:#1E3530;--muted:#6B8C80;--border:rgba(45,74,62,0.10);
  --card-r:20px;--r:12px;--ff:'Outfit',sans-serif;--ff2:'DM Sans',sans-serif;
}
body{font-family:var(--ff);background:var(--bg);color:var(--text);min-height:100vh;display:flex;}
.main{flex:1;padding:28px;display:flex;flex-direction:column;gap:22px;overflow:auto;}
.grid{display:grid;grid-template-columns:1fr 300px;gap:20px;align-items:start;}
.card{background:var(--white);border-radius:var(--card-r);padding:24px;box-shadow:0 2px 20px rgba(30,53,48,0.06);animation:fadeUp 0.4s both;}
.card-title{font-size:16px;font-weight:800;color:var(--text);margin-bottom:16px;}
.form-control{width:100%;padding:11px 14px;border:1.5px solid #d0e8dc;border-radius:var(--r);font-size:14px;color:var(--text);font-family:var(--ff2);outline:none;background:#fff;transition:border 0.18s;}
.form-control:focus{border-color:var(--teal);}
.form-error{font-size:12px;color:#E53E3E;font-family:var(--ff2);}
.btn{display:inline-flex;align-items:center;gap:6px;padding:10px 18px;border-radius:var(--r);font-size:13px;font-weight:700;text-decoration:none;border:none;cursor:pointer;transition:all 0.18s;font-family:var(--ff);}
.btn-teal{background:var(--teal);color:#fff;}
.btn-teal:hover{background:var(--teal2);transform:translateY(-1px);}
.btn-dark{background:var(--dark2);color:#fff;}
.btn-dark:hover{background:var(--dark3);}
.btn-green{background:var(--green);color:#fff;}
.btn-green:hover{background:var(--green2);}
@keyframes fadeUp{from{opacity:0;transform:translateY(14px);}to{opacity:1;transform:translateY(0);}}
@keyframes slideIn{from{opacity:0;transform:translateX(-8px);}to{opacity:1;transform:translateX(0);}}
@media(max-width:768px){.grid{grid-template-columns:1fr;}}
</style>
@endpush

@section('content')
<div class="main">
<div class="grid">

  {{-- LEFT --}}
  <div style="display:flex;flex-direction:column;gap:16px;">

    {{-- Ticket Detail --}}
    <div class="card">
      <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:16px;">
        <div>
          <div style="font-size:20px;font-weight:900;color:var(--text);">{{ $ticket->title }}</div>
          <div style="font-size:12px;color:var(--muted);font-family:var(--ff2);margin-top:6px;">
            Submitted by <strong>{{ $ticket->user->name }}</strong>
            on {{ $ticket->created_at->format('d M Y, h:i A') }}
          </div>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
          @php
            $pColors=['low'=>['#e6f4ed','#2D9E5F'],'medium'=>['#fef9e7','#C9A227'],'high'=>['#fde8e8','#E53E3E']];
            $sColors=['open'=>['#e6f7f7','#26B5B5'],'pending'=>['#fef9e7','#C9A227'],'in_progress'=>['#e8f0fd','#3A7BD5'],'solved'=>['#e6f4ed','#2D9E5F']];
            [$pbg,$pcl]=$pColors[$ticket->priority]??['#e6f7f7','#26B5B5'];
            [$sbg,$scl]=$sColors[$ticket->status]??['#e6f7f7','#26B5B5'];
          @endphp
          <span style="background:{{ $pbg }};color:{{ $pcl }};padding:4px 12px;border-radius:20px;font-size:12px;font-weight:700;">
            {{ ucfirst($ticket->priority) }}
          </span>
          <span style="background:{{ $sbg }};color:{{ $scl }};padding:4px 12px;border-radius:20px;font-size:12px;font-weight:700;">
            {{ ucfirst(str_replace('_',' ',$ticket->status)) }}
          </span>
        </div>
      </div>
      <div style="background:var(--bg2);border-radius:var(--r);padding:16px;font-family:var(--ff2);font-size:14px;line-height:1.7;color:var(--text);">
        {{ $ticket->description }}
      </div>
    </div>

    {{-- Conversation --}}
    <div class="card">
      <div class="card-title">💬 Conversation</div>

      @if($ticket->replies->isEmpty())
      <div style="text-align:center;padding:24px;color:var(--muted);">
        <div style="font-size:32px;opacity:0.3;margin-bottom:8px;">💬</div>
        <div style="font-size:13px;">No replies yet</div>
      </div>
      @else
      <div style="display:flex;flex-direction:column;gap:14px;margin-bottom:20px;">
        @foreach($ticket->replies as $reply)
        @php $isMe=$reply->user_id===auth()->id(); @endphp
        <div style="display:flex;gap:10px;{{ $isMe?'flex-direction:row-reverse;':'' }}animation:slideIn 0.3s both;">
          <div style="width:36px;height:36px;border-radius:50%;background:{{ $isMe?'var(--teal)':'var(--dark2)' }};display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:800;color:#fff;flex-shrink:0;">
            {{ strtoupper(substr($reply->user->name,0,1)) }}
          </div>
          <div style="max-width:75%;">
            <div style="font-size:11px;color:var(--muted);font-family:var(--ff2);margin-bottom:4px;{{ $isMe?'text-align:right;':'' }}">
              {{ $reply->user->name }} · {{ $reply->created_at->diffForHumans() }}
            </div>
            <div style="background:{{ $isMe?'var(--teal)':'var(--bg2)' }};color:{{ $isMe?'#fff':'var(--text)' }};padding:12px 16px;border-radius:16px;{{ $isMe?'border-top-right-radius:4px;':'border-top-left-radius:4px;' }}font-size:13px;font-family:var(--ff2);line-height:1.6;">
              {{ $reply->message }}
            </div>
          </div>
        </div>
        @endforeach
      </div>
      @endif

      {{-- Reply Form --}}
      @if($ticket->status !== 'solved')
      <form method="POST" action="{{ route('helpdesk.reply',$ticket->id) }}">
        @csrf
        <div style="display:flex;flex-direction:column;gap:8px;">
          <textarea name="message" rows="3" class="form-control"
                    placeholder="Type your reply..."></textarea>
          @error('message')<span class="form-error">{{ $message }}</span>@enderror
          <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
            <button type="submit" class="btn btn-teal">📨 Send Reply</button>
            {{-- Staff: resolve button --}}
            @if(auth()->user()->role==='staff' && $ticket->assigned_to===auth()->id())
            <form method="POST" action="{{ route('staff.helpdesk.resolve',$ticket->id) }}" style="display:inline;">
              @csrf
              <button type="submit" class="btn btn-green"
                      onclick="return confirm('Mark this ticket as solved?')">
                ✅ Mark as Solved
              </button>
            </form>
            @endif
          </div>
        </div>
      </form>
      @else
      <div style="background:var(--bg2);border-radius:var(--r);padding:14px 16px;text-align:center;font-size:13px;color:var(--green);font-weight:700;">
        ✅ This ticket has been resolved
      </div>
      @endif
    </div>
  </div>

  {{-- RIGHT: Meta Info --}}
  <div style="display:flex;flex-direction:column;gap:16px;">
    <div class="card">
      <div class="card-title">📋 Ticket Info</div>
      <div style="display:flex;flex-direction:column;gap:14px;font-family:var(--ff2);font-size:13px;">
        <div>
          <div style="font-size:10px;color:var(--muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:4px;">Status</div>
          <span style="background:{{ $sbg }};color:{{ $scl }};padding:3px 12px;border-radius:20px;font-size:12px;font-weight:700;">
            {{ ucfirst(str_replace('_',' ',$ticket->status)) }}
          </span>
        </div>
        <div>
          <div style="font-size:10px;color:var(--muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:4px;">Priority</div>
          <span style="background:{{ $pbg }};color:{{ $pcl }};padding:3px 12px;border-radius:20px;font-size:12px;font-weight:700;">
            {{ ucfirst($ticket->priority) }}
          </span>
        </div>
        <div>
          <div style="font-size:10px;color:var(--muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:4px;">Assigned To</div>
          <div style="font-weight:700;color:var(--text);">{{ $ticket->assignedAgent->name??'Not assigned yet' }}</div>
        </div>
        <div>
          <div style="font-size:10px;color:var(--muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:4px;">Submitted By</div>
          <div style="font-weight:700;">{{ $ticket->user->name }}</div>
        </div>
        <div>
          <div style="font-size:10px;color:var(--muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:4px;">Created</div>
          <div>{{ $ticket->created_at->format('d M Y, h:i A') }}</div>
        </div>
        <div>
          <div style="font-size:10px;color:var(--muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:4px;">Last Updated</div>
          <div>{{ $ticket->updated_at->diffForHumans() }}</div>
        </div>
        <div>
          <div style="font-size:10px;color:var(--muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:4px;">Replies</div>
          <div style="font-weight:700;">{{ $ticket->replies->count() }}</div>
        </div>
      </div>
    </div>

    {{-- Admin: Status + Assign --}}
    @role('admin')
    <div class="card">
      <div class="card-title">⚙️ Admin Controls</div>
      <div style="display:flex;flex-direction:column;gap:14px;">
        {{-- Update Status --}}
        <form method="POST" action="{{ route('admin.helpdesk.status',$ticket->id) }}">
          @csrf
          <div style="font-size:12px;font-weight:700;color:var(--text);margin-bottom:6px;">Update Status</div>
          <div style="display:flex;gap:6px;">
            <select name="status" class="form-control" style="font-size:13px;">
              <option value="open"        {{ $ticket->status=='open'?'selected':'' }}>📂 Open</option>
              <option value="pending"     {{ $ticket->status=='pending'?'selected':'' }}>⏳ Pending</option>
              <option value="in_progress" {{ $ticket->status=='in_progress'?'selected':'' }}>⚙️ In Progress</option>
              <option value="solved"      {{ $ticket->status=='solved'?'selected':'' }}>✅ Solved</option>
            </select>
            <button type="submit" class="btn btn-teal" style="padding:10px 14px;white-space:nowrap;">✓ Save</button>
          </div>
        </form>

        {{-- Assign Agent --}}
        <form method="POST" action="{{ route('admin.helpdesk.assign',$ticket->id) }}">
          @csrf
          <div style="font-size:12px;font-weight:700;color:var(--text);margin-bottom:6px;">Assign Agent</div>
          <div style="display:flex;gap:6px;">
            <select name="assigned_to" class="form-control" style="font-size:13px;">
              <option value="">Select Agent</option>
              @foreach(\App\Models\User::where('role','staff')->get() as $agent)
              <option value="{{ $agent->id }}" {{ $ticket->assigned_to==$agent->id?'selected':'' }}>
                {{ $agent->name }}
              </option>
              @endforeach
            </select>
            <button type="submit" class="btn btn-teal" style="padding:10px 14px;white-space:nowrap;">✓ Assign</button>
          </div>
        </form>
      </div>
    </div>
    @endrole

    <a href="{{ route('helpdesk.index') }}" class="btn btn-dark" style="justify-content:center;">← Back to Tickets</a>
  </div>

</div>
</div>
@endsection