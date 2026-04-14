{{-- resources/views/dashboard.blade.php --}}
@extends('layouts.app')

@section('title', 'Dashboard — Airline System')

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
.main{flex:1;padding:28px;display:flex;flex-direction:column;gap:22px;overflow:auto;min-width:0;}

.top-cards{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;}
.top-cards.two-cols{grid-template-columns:repeat(2,1fr);}
.flight-card{border-radius:var(--card-r);padding:22px 24px;display:flex;align-items:center;justify-content:space-between;overflow:hidden;position:relative;min-height:96px;animation:fadeUp 0.5s both;}
.flight-card:nth-child(1){background:var(--gold);animation-delay:0.05s;}
.flight-card:nth-child(2){background:var(--dark2);animation-delay:0.1s;}
.flight-card:nth-child(3){background:var(--dark);animation-delay:0.15s;}
.fc-label{font-size:12px;font-weight:600;color:rgba(255,255,255,0.7);margin-bottom:6px;font-family:var(--ff2);}
.fc-value{font-size:30px;font-weight:900;color:#fff;line-height:1;letter-spacing:-0.5px;}
.fc-sub{font-size:11px;color:rgba(255,255,255,0.55);margin-top:4px;font-family:var(--ff2);}
.fc-icon{font-size:38px;opacity:0.3;position:absolute;right:20px;bottom:12px;}

.mid-row{display:grid;grid-template-columns:1fr 340px;gap:20px;}

.card{background:var(--white);border-radius:var(--card-r);padding:24px;box-shadow:0 2px 20px rgba(30,53,48,0.06);animation:fadeUp 0.5s both;}
.card-title{font-size:17px;font-weight:800;color:var(--text);margin-bottom:3px;}
.card-sub{font-size:12px;color:var(--muted);font-family:var(--ff2);margin-bottom:18px;}

.table-scroll{overflow-x:auto;-webkit-overflow-scrolling:touch;}
.trips-table{width:100%;border-collapse:collapse;min-width:480px;}
.trips-table th{font-size:10.5px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.8px;padding:0 14px 10px 0;text-align:left;border-bottom:1.5px solid var(--border);white-space:nowrap;}
.trips-table td{padding:13px 14px 13px 0;border-bottom:1px solid var(--border);vertical-align:middle;font-family:var(--ff2);}
.trips-table tr:last-child td{border-bottom:none;}
.trip-member{display:flex;align-items:center;gap:10px;}
.trip-av{width:38px;height:38px;border-radius:50%;background:var(--bg2);border:1.5px solid var(--border);flex-shrink:0;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;color:var(--dark2);}
.trip-name{font-size:13px;font-weight:700;color:var(--text);}
.trip-email{font-size:11px;color:var(--muted);margin-top:1px;}
.member-badge{width:32px;height:32px;border-radius:50%;background:var(--gold);color:var(--dark);font-size:12px;font-weight:800;display:flex;align-items:center;justify-content:center;}
.member-badge.dark-badge{background:var(--dark2);color:#fff;}
.trip-price{font-size:14px;font-weight:800;color:var(--text);}

.stats-card{display:flex;flex-direction:column;}
.bar-chart-area{display:flex;align-items:flex-end;gap:0;margin-top:8px;}
.y-labels{display:flex;flex-direction:column;justify-content:space-between;height:88px;padding-right:8px;flex-shrink:0;}
.y-label{font-size:10px;color:var(--muted);font-family:var(--ff2);}
.bar-groups{display:flex;align-items:flex-end;gap:6px;flex:1;height:88px;overflow-x:auto;}
.bar-group{display:flex;flex-direction:column;align-items:center;gap:4px;flex:1;min-width:22px;}
.bars{display:flex;gap:3px;align-items:flex-end;height:80px;}
.bar{width:10px;border-radius:4px 4px 0 0;cursor:pointer;}
.bar.b-dark{background:var(--dark2);}
.bar.b-gold{background:var(--gold2);}
.bar:hover{filter:brightness(1.2);}
.bar-label{font-size:10px;color:var(--muted);font-family:var(--ff2);text-align:center;}

.bottom-row{display:grid;grid-template-columns:1fr 1.8fr;gap:20px;}
.bottom-row.full-width{grid-template-columns:1fr;}

.donut-wrap{position:relative;display:flex;align-items:center;justify-content:center;width:160px;height:160px;margin:16px auto 0;}
.donut-center{position:absolute;text-align:center;font-size:12px;color:var(--muted);font-family:var(--ff2);line-height:1.4;}
.donut-legend{display:flex;flex-direction:column;gap:8px;margin-top:14px;}
.legend-item{display:flex;align-items:center;justify-content:space-between;font-size:12px;color:var(--muted);font-family:var(--ff2);}
.legend-left{display:flex;align-items:center;gap:8px;}
.legend-dot{width:10px;height:10px;border-radius:50%;flex-shrink:0;}
.legend-pct{font-weight:700;color:var(--text);font-size:12px;}

.area-chart-wrap{width:100%;position:relative;margin-top:16px;}
.chart-tooltip{position:absolute;background:var(--dark2);color:#fff;padding:8px 12px;border-radius:10px;font-size:12px;font-weight:700;pointer-events:none;white-space:nowrap;z-index:10;box-shadow:0 4px 16px rgba(0,0,0,0.2);}
.chart-tooltip small{display:block;font-size:10px;font-weight:400;color:rgba(255,255,255,0.65);font-family:var(--ff2);}
.x-labels{display:flex;justify-content:space-between;padding:6px 0 0;font-size:10px;color:var(--muted);font-family:var(--ff2);}

.summary-strip{display:flex;gap:28px;margin-top:16px;padding-top:16px;border-top:1px solid var(--border);flex-wrap:wrap;}
.summary-item{min-width:80px;}
.summary-label{font-size:10px;color:var(--muted);text-transform:uppercase;letter-spacing:0.8px;font-family:var(--ff2);margin-bottom:4px;}
.summary-value{font-size:20px;font-weight:900;color:var(--text);}
.summary-sub{font-size:11px;color:var(--muted);font-family:var(--ff2);}

.quick-actions{display:grid;grid-template-columns:repeat(2,1fr);gap:12px;margin-top:4px;}
.qa-btn{display:flex;align-items:center;gap:12px;padding:16px 18px;border-radius:14px;background:var(--bg2);border:1.5px solid var(--border);text-decoration:none;color:var(--text);transition:all 0.18s;font-family:var(--ff);}
.qa-btn:hover{background:var(--dark2);color:#fff;border-color:var(--dark2);transform:translateY(-2px);box-shadow:0 6px 20px rgba(45,74,62,0.2);}
.qa-icon{font-size:22px;flex-shrink:0;}
.qa-label{font-size:12px;font-weight:800;text-transform:uppercase;letter-spacing:0.5px;}
.qa-sub{font-size:11px;color:var(--muted);font-family:var(--ff2);margin-top:2px;}
.qa-btn:hover .qa-sub{color:rgba(255,255,255,0.6);}

@keyframes fadeUp{from{opacity:0;transform:translateY(16px);}to{opacity:1;transform:translateY(0);}}

@media(max-width:1024px){.mid-row{grid-template-columns:1fr;}.bottom-row{grid-template-columns:1fr 1fr;}}
@media(max-width:768px){
  .main{padding:16px;gap:16px;}
  .top-cards{grid-template-columns:repeat(2,1fr);}
  .top-cards .flight-card:last-child{grid-column:1/-1;}
  .top-cards.two-cols .flight-card:last-child{grid-column:auto;}
  .mid-row,.bottom-row{grid-template-columns:1fr;}
  .card{padding:18px;}
  .fc-value{font-size:24px;}
  .summary-strip{gap:16px;}
  .quick-actions{grid-template-columns:1fr;}
}
@media(max-width:480px){
  .main{padding:12px;gap:12px;}
  .top-cards{grid-template-columns:1fr;}
  .flight-card{min-height:80px;padding:16px 18px;}
  .fc-value{font-size:26px;}
  .card{border-radius:16px;padding:16px;}
}
</style>
@endpush

@section('content')
@php
  use Carbon\Carbon;
  $isAdmin     = auth()->user()->hasRole('admin');
  $isPassenger = auth()->user()->hasRole('passenger');
  $isStaff     = auth()->user()->role === 'staff';

  $barMax = max(array_merge((array)$bookingData, [1]));
  $revMax = max(array_merge((array)$revenueData,  [1]));

  $donutColors   = ['#26B5B5','#2D4A3E','#E8BC35','#3A5C4E','#C9A227','#1A9E9E'];
  $circumference = 2 * M_PI * 54;
  $flightTotal   = $flightShare->sum('total') ?: 1;
  $donutOffset   = 0;
  $segments      = [];
  foreach ($flightShare as $k => $fs) {
      $pct = $fs->total / $flightTotal;
      $segments[] = [
          'pct'    => $pct,
          'dash'   => round($pct * $circumference, 2),
          'offset' => -round($donutOffset, 2),
          'color'  => $donutColors[$k % count($donutColors)],
          'id'     => $fs->id,
          'total'  => $fs->total,
      ];
      $donutOffset += $pct * $circumference;
  }

  $svgW=600;$svgH=130;
  $pts=count($bookingData);
  $areaMax=max(array_merge((array)$bookingData,[1]));
  $revAMax=max(array_merge((array)$revenueData,[1]));
  $goldPts=[];$darkPts=[];
  foreach($bookingData as $k=>$v){
      $x=$pts>1?round(($k/($pts-1))*$svgW):$svgW/2;
      $y=$svgH-round(($v/$areaMax)*($svgH*0.82))-8;
      $goldPts[]="$x,$y";
  }
  foreach($revenueData as $k=>$v){
      $x=$pts>1?round(($k/($pts-1))*$svgW):$svgW/2;
      $y=$svgH-round(($v/$revAMax)*($svgH*0.60))-18;
      $darkPts[]="$x,$y";
  }
  $goldPath=implode(' L',$goldPts);
  $darkPath=implode(' L',$darkPts);
  $fgx=explode(',',$goldPts[0]??"0,$svgH")[0];
  $lgx=explode(',',end($goldPts)?:"0,$svgH")[0];
  $fdx=explode(',',$darkPts[0]??"0,$svgH")[0];
  $ldx=explode(',',end($darkPts)?:"0,$svgH")[0];
  $goldArea="M{$fgx},{$svgH} L{$goldPath} L{$lgx},{$svgH} Z";
  $darkArea="M{$fdx},{$svgH} L{$darkPath} L{$ldx},{$svgH} Z";
  $maxBVal=max((array)$bookingData?:[0]);
  $peakIdx=array_search($maxBVal,(array)$bookingData);
  $peakPt=$goldPts[$peakIdx]??(($svgW/2).',50');
  [$peakX,$peakY]=explode(',',$peakPt);
  $peakPctX=round(($peakX/$svgW)*100);
  $peakPctY=max(0,round(($peakY/$svgH)*100)-18);
@endphp

<div class="main">

{{-- ══ STAFF DASHBOARD ══ --}}
@if(auth()->user()->role === 'staff')

<div class="top-cards">
  <div class="flight-card">
    <div>
      <div class="fc-label">Assigned Tickets</div>
      <div class="fc-value">{{ $supportStats['total'] }}</div>
      <div class="fc-sub">Total assigned</div>
    </div>
    <span class="fc-icon">🎫</span>
  </div>
  <div class="flight-card">
    <div>
      <div class="fc-label">In Progress</div>
      <div class="fc-value">{{ $supportStats['in_progress'] }}</div>
      <div class="fc-sub">Being worked on</div>
    </div>
    <span class="fc-icon">⚙️</span>
  </div>
  <div class="flight-card">
    <div>
      <div class="fc-label">Solved</div>
      <div class="fc-value">{{ $supportStats['solved'] }}</div>
      <div class="fc-sub">Completed</div>
    </div>
    <span class="fc-icon">✅</span>
  </div>
</div>

<div class="card">
  <div style="margin-bottom:20px;">
    <div class="card-title">🛠 My Assigned Tickets</div>
    <div class="card-sub" style="margin-bottom:0;">Tickets assigned to you — view and resolve them</div>
  </div>

  @if($supportTickets->isEmpty())
  <div style="text-align:center;padding:48px;color:var(--muted);">
    <div style="font-size:48px;opacity:0.3;margin-bottom:12px;">🎉</div>
    <div style="font-size:14px;font-weight:700;color:var(--text);">No tickets assigned yet</div>
    <div style="font-size:12px;color:var(--muted);margin-top:6px;">Admin will assign tickets to you soon</div>
  </div>
  @else
  <div style="display:flex;flex-direction:column;gap:12px;">
    @foreach($supportTickets as $ticket)
    @php
      $pColors=['low'=>['#e6f4ed','#2D9E5F'],'medium'=>['#fef9e7','#C9A227'],'high'=>['#fde8e8','#E53E3E']];
      $sColors=['open'=>['#e6f7f7','#26B5B5'],'pending'=>['#fef9e7','#C9A227'],'in_progress'=>['#e8f0fd','#3A7BD5'],'solved'=>['#e6f4ed','#2D9E5F']];
      [$pbg,$pcl]=$pColors[$ticket->priority]??['#e6f7f7','#26B5B5'];
      [$sbg,$scl]=$sColors[$ticket->status]??['#e6f7f7','#26B5B5'];
    @endphp
    <div style="background:var(--bg2);border-radius:var(--r);padding:16px 20px;
                display:flex;align-items:center;justify-content:space-between;
                flex-wrap:wrap;gap:12px;transition:all 0.2s;"
         onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 6px 20px rgba(0,0,0,0.08)'"
         onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='none'">
      <div style="display:flex;align-items:center;gap:14px;flex:1;min-width:200px;">
        <div style="width:44px;height:44px;border-radius:12px;background:#fff;
                    display:flex;align-items:center;justify-content:center;
                    font-size:20px;box-shadow:0 2px 8px rgba(0,0,0,0.06);flex-shrink:0;">🎫</div>
        <div>
          <div style="font-weight:800;font-size:14px;color:var(--text);">{{ $ticket->title }}</div>
          <div style="font-size:12px;color:var(--muted);font-family:var(--ff2);margin-top:3px;">
            From: <strong>{{ $ticket->user->name ?? 'Unknown' }}</strong> ·
            {{ $ticket->created_at->diffForHumans() }}
          </div>
        </div>
      </div>
      <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
        <span style="background:{{ $pbg }};color:{{ $pcl }};padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;">
          {{ ucfirst($ticket->priority) }}
        </span>
        <span style="background:{{ $sbg }};color:{{ $scl }};padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;">
          {{ ucfirst(str_replace('_',' ',$ticket->status)) }}
        </span>
        <a href="{{ route('helpdesk.show',$ticket->id) }}"
           style="background:var(--dark2);color:#fff;padding:6px 14px;border-radius:8px;font-size:12px;font-weight:700;text-decoration:none;">
          👁 View
        </a>
        @if($ticket->status !== 'solved')
        <form method="POST" action="{{ route('staff.helpdesk.resolve',$ticket->id) }}">
          @csrf
          <button type="submit"
                  style="background:#2D9E5F;color:#fff;border:none;padding:6px 14px;
                         border-radius:8px;font-size:12px;cursor:pointer;font-weight:700;"
                  onclick="return confirm('Mark this ticket as solved?')">
            ✅ Resolve
          </button>
        </form>
        @else
        <span style="color:#2D9E5F;font-size:12px;font-weight:700;background:#e6f4ed;padding:6px 12px;border-radius:8px;">
          ✅ Solved
        </span>
        @endif
      </div>
    </div>
    @endforeach
  </div>
  <div style="text-align:right;margin-top:14px;padding-top:14px;border-top:1px solid var(--border);">
    <a href="{{ route('helpdesk.index') }}" style="font-size:12px;color:var(--teal);font-weight:700;text-decoration:none;">
      View All My Tickets →
    </a>
  </div>
  @endif
</div>

@else
{{-- ══ ADMIN / PASSENGER DASHBOARD ══ --}}

{{-- TOP STAT CARDS --}}
@role('admin')
<div class="top-cards">
  <div class="flight-card">
    <div><div class="fc-label">Total Bookings</div>
    <div class="fc-value">{{ number_format($totalBookings) }}</div>
    <div class="fc-sub">All time</div></div>
    <span class="fc-icon">✈</span>
  </div>
  <div class="flight-card">
    <div><div class="fc-label">Total Flights</div>
    <div class="fc-value">{{ number_format($totalFlights) }}</div>
    <div class="fc-sub">In database</div></div>
    <span class="fc-icon">🛫</span>
  </div>
  <div class="flight-card">
    <div><div class="fc-label">Total Revenue</div>
    <div class="fc-value">
      @if($totalRevenue>=1000000) ${{ number_format($totalRevenue/1000000,1) }}M
      @elseif($totalRevenue>=1000) ${{ number_format($totalRevenue/1000,1) }}K
      @else ${{ number_format($totalRevenue) }} @endif
    </div>
    <div class="fc-sub">Confirmed bookings</div></div>
    <span class="fc-icon">💰</span>
  </div>
</div>
@endrole

@role('passenger')
<div class="top-cards two-cols">
  <div class="flight-card">
    <div><div class="fc-label">My Bookings</div>
    <div class="fc-value">{{ number_format($totalBookings) }}</div>
    <div class="fc-sub">All time</div></div>
    <span class="fc-icon">🎫</span>
  </div>
  <div class="flight-card">
    <div><div class="fc-label">Available Flights</div>
    <div class="fc-value">{{ number_format($totalFlights) }}</div>
    <div class="fc-sub">Ready to book</div></div>
    <span class="fc-icon">🛫</span>
  </div>
</div>
@endrole

{{-- MID ROW --}}
<div class="mid-row">
  {{-- TRIPS TABLE --}}
  <div class="card">
    <div class="card-title">
      @role('admin') Last Trips @endrole
      @role('passenger') My Trips @endrole
    </div>
    <div class="card-sub">Overview of latest {{ $bookings->count() }} bookings</div>
    <div class="table-scroll">
      <table class="trips-table">
        <thead>
          <tr>
            @role('admin')<th>Members</th>@endrole
            @role('passenger')<th>My Booking</th>@endrole
            <th>Flight</th><th>Seats</th><th>Ticket Price</th>
          </tr>
        </thead>
        <tbody>
          @forelse($bookings as $booking)
          <tr>
            @role('admin')
            <td>
              <div class="trip-member">
                <div class="trip-av">{{ strtoupper(substr($booking->user->name??'U',0,2)) }}</div>
                <div>
                  <div class="trip-name">{{ $booking->user->name??'Unknown' }}</div>
                  <div class="trip-email">{{ $booking->user->email??'' }}</div>
                </div>
              </div>
            </td>
            @endrole
            @role('passenger')
            <td>
              <div class="trip-member">
                <div class="trip-av" style="background:var(--gold);color:var(--dark);font-size:11px;font-weight:900;">#{{ $booking->id }}</div>
                <div>
                  <div class="trip-name">Booking #{{ $booking->id }}</div>
                  <div class="trip-email">{{ $booking->created_at?->format('d M Y')??'' }}</div>
                </div>
              </div>
            </td>
            @endrole
            <td>
              @php $fl=$booking->flight; @endphp
              @if($fl)
              <span style="font-weight:700;font-size:13px;color:var(--text);">
                @if(!empty($fl->airline)) {{ $fl->airline }}
                @elseif(!empty($fl->flight_number)) {{ $fl->flight_number }}
                @else Flight #{{ $fl->id }} @endif
              </span>
              @else <span style="color:var(--muted);font-size:13px;">—</span> @endif
            </td>
            <td>
              <div class="member-badge {{ ($booking->seats??1)>3?'dark-badge':'' }}">
                {{ $booking->seats??1 }}
              </div>
            </td>
            <td>
              @php $tp=$booking->total_price??0; @endphp
              <span class="trip-price">
                ${{ $tp>=1000?number_format($tp/1000,0).'k':number_format($tp) }}
              </span>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="4" style="color:var(--muted);font-size:13px;text-align:center;padding:28px 0;">
              @role('admin') No bookings yet. @endrole
              @role('passenger') Aap ne abhi koi booking nahi ki. @endrole
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @role('passenger')
    @if($bookings->isEmpty())
    <div style="text-align:center;margin-top:16px;">
      <a href="{{ route('flights.search') }}" style="display:inline-flex;align-items:center;gap:8px;background:var(--gold);color:var(--dark);padding:10px 22px;border-radius:10px;font-weight:800;font-size:13px;text-decoration:none;">
        ✈ Search Flights
      </a>
    </div>
    @endif
    @endrole
  </div>

  {{-- BAR CHART --}}
  <div class="card stats-card">
    <div class="card-title">Statistics</div>
    <div class="card-sub" style="margin-bottom:4px;">
      @role('admin') Monthly bookings &amp; revenue @endrole
      @role('passenger') My monthly bookings @endrole
    </div>
    <div class="bar-chart-area">
      <div class="y-labels">
        @for($yi=4;$yi>=0;$yi--)
        <span class="y-label">{{ $yi>0?number_format($barMax*$yi/4):'0' }}</span>
        @endfor
      </div>
      <div class="bar-groups">
        @foreach($months as $i=>$month)
        @php
          $bVal=$bookingData[$i]??0;$rVal=$revenueData[$i]??0;
          $bH=$barMax>0?max(3,round(($bVal/$barMax)*80)):3;
          $rH=$revMax>0?max(3,round(($rVal/$revMax)*80)):3;
          $mLbl=Carbon::parse('01 '.$month)->format('M');
        @endphp
        <div class="bar-group">
          <div class="bars">
            <div class="bar b-dark" style="height:{{ $bH }}px;" title="{{ $month }}: {{ $bVal }} bookings"></div>
            @role('admin')
            <div class="bar b-gold" style="height:{{ $rH }}px;" title="{{ $month }}: ${{ number_format($rVal) }}"></div>
            @endrole
          </div>
          <span class="bar-label">{{ $mLbl }}</span>
        </div>
        @endforeach
      </div>
    </div>
    <div style="display:flex;gap:14px;margin-top:14px;padding-top:10px;border-top:1px solid var(--border);flex-wrap:wrap;">
      <div style="display:flex;align-items:center;gap:6px;font-size:11px;color:var(--muted);font-family:var(--ff2);">
        <div style="width:10px;height:10px;border-radius:2px;background:var(--dark2);"></div> Bookings
      </div>
      @role('admin')
      <div style="display:flex;align-items:center;gap:6px;font-size:11px;color:var(--muted);font-family:var(--ff2);">
        <div style="width:10px;height:10px;border-radius:2px;background:var(--gold2);"></div> Revenue
      </div>
      @endrole
    </div>
    @role('passenger')
    <div style="margin-top:16px;padding-top:14px;border-top:1px solid var(--border);">
      <div style="font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.8px;margin-bottom:10px;">Quick Actions</div>
      <div class="quick-actions">
        <a href="{{ route('flights.search') }}" class="qa-btn">
          <span class="qa-icon">🔍</span>
          <div><div class="qa-label">Search Flights</div><div class="qa-sub">Find your next trip</div></div>
        </a>
        <a href="{{ route('bookings.index') }}" class="qa-btn">
          <span class="qa-icon">🎫</span>
          <div><div class="qa-label">My Bookings</div><div class="qa-sub">View all bookings</div></div>
        </a>
      </div>
    </div>
    @endrole
  </div>
</div>

{{-- BOTTOM ROW --}}
@role('admin')
<div class="bottom-row">
  {{-- DONUT --}}
  <div class="card">
    <div class="card-title">Flights Share</div>
    <div class="card-sub" style="margin-bottom:0;">Bookings per flight</div>
    <div class="donut-wrap">
      <svg viewBox="0 0 160 160" width="160" height="160">
        <circle cx="80" cy="80" r="54" fill="none" stroke="var(--bg2)" stroke-width="20"/>
        @foreach($segments as $seg)
        <circle cx="80" cy="80" r="54" fill="none"
          stroke="{{ $seg['color'] }}" stroke-width="20"
          stroke-dasharray="{{ $seg['dash'] }} {{ round($circumference-$seg['dash'],2) }}"
          stroke-dashoffset="{{ $seg['offset'] }}"
          transform="rotate(-90 80 80)"
          style="transition:stroke-dasharray 1s ease;"/>
        @endforeach
        <circle cx="80" cy="80" r="38" fill="white"/>
      </svg>
      <div class="donut-center">
        <strong style="font-size:20px;font-weight:900;color:var(--text);display:block;">
          {{ $flightShare->sum('total') }}
        </strong>
        <span>Bookings</span>
      </div>
    </div>
    <div class="donut-legend">
      @forelse($segments as $seg)
      @php
        $flModel=\App\Models\Flight::find($seg['id']);
        $flLabel=$flModel?($flModel->airline??$flModel->flight_number??'Flight #'.$seg['id']):'Flight #'.$seg['id'];
        $flPct=round($seg['pct']*100);
      @endphp
      <div class="legend-item">
        <div class="legend-left">
          <div class="legend-dot" style="background:{{ $seg['color'] }};"></div>
          <span>{{ $flLabel }}</span>
        </div>
        <span class="legend-pct">{{ $flPct }}%</span>
      </div>
      @empty
      <p style="font-size:12px;color:var(--muted);font-family:var(--ff2);text-align:center;padding:12px 0;">No data yet.</p>
      @endforelse
    </div>
  </div>

  {{-- AREA CHART --}}
  <div class="card" style="position:relative;">
    <div class="card-title">Flights Schedule</div>
    <div class="card-sub" style="margin-bottom:0;">Booking traffic over time</div>
    <div class="area-chart-wrap">
      <svg viewBox="0 0 {{ $svgW }} {{ $svgH }}" preserveAspectRatio="none" width="100%" height="{{ $svgH }}" style="display:block;overflow:visible;">
        <defs>
          <linearGradient id="goldGrad" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0%" stop-color="#E8BC35" stop-opacity="0.4"/>
            <stop offset="100%" stop-color="#E8BC35" stop-opacity="0.02"/>
          </linearGradient>
          <linearGradient id="darkGrad" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0%" stop-color="#2D4A3E" stop-opacity="0.2"/>
            <stop offset="100%" stop-color="#2D4A3E" stop-opacity="0.02"/>
          </linearGradient>
        </defs>
        @for($gi=0;$gi<=4;$gi++)
        <line x1="0" y1="{{ round($gi*$svgH/4) }}" x2="{{ $svgW }}" y2="{{ round($gi*$svgH/4) }}" stroke="rgba(45,74,62,0.08)" stroke-width="1"/>
        @endfor
        @if(count($goldPts)>1)
        <path d="{{ $goldArea }}" fill="url(#goldGrad)"/>
        <path d="M{{ $goldPath }}" fill="none" stroke="#E8BC35" stroke-width="2.5" stroke-linejoin="round" stroke-linecap="round"/>
        @endif
        @if(count($darkPts)>1)
        <path d="{{ $darkArea }}" fill="url(#darkGrad)"/>
        <path d="M{{ $darkPath }}" fill="none" stroke="#2D4A3E" stroke-width="2" stroke-linejoin="round" stroke-linecap="round"/>
        @endif
        @if($maxBVal>0)
        <circle cx="{{ $peakX }}" cy="{{ $peakY }}" r="6" fill="#E8BC35" stroke="white" stroke-width="2.5"/>
        @endif
      </svg>
      @if($maxBVal>0)
      <div class="chart-tooltip" style="left:{{ max(2,$peakPctX-8) }}%;top:{{ $peakPctY }}%;">
        {{ $maxBVal }} ✈
        <small>{{ Carbon::parse('01 '.($months[$peakIdx]??'Jan'))->format('M Y') }} — peak</small>
      </div>
      @endif
      <div class="x-labels">
        @foreach($months as $month)
        <span>{{ Carbon::parse('01 '.$month)->format('M') }}</span>
        @endforeach
      </div>
    </div>
    <div class="summary-strip">
      <div class="summary-item">
        <div class="summary-label">Revenue</div>
        <div class="summary-value">
          @if($totalRevenue>=1000000) ${{ number_format($totalRevenue/1000000,1) }}M
          @elseif($totalRevenue>=1000) ${{ number_format($totalRevenue/1000,1) }}K
          @else ${{ number_format($totalRevenue) }} @endif
        </div>
        <div class="summary-sub">Total earned</div>
      </div>
      <div class="summary-item">
        <div class="summary-label">Bookings</div>
        <div class="summary-value">{{ number_format($totalBookings) }}</div>
        <div class="summary-sub">All time</div>
      </div>
      <div class="summary-item">
        <div class="summary-label">Peak Month</div>
        <div class="summary-value">{{ isset($months[$peakIdx])?Carbon::parse('01 '.$months[$peakIdx])->format('M Y'):'—' }}</div>
        <div class="summary-sub">Highest bookings</div>
      </div>
      <div class="summary-item">
        <div class="summary-label">Flights</div>
        <div class="summary-value">{{ number_format($totalFlights) }}</div>
        <div class="summary-sub">Active routes</div>
      </div>
    </div>
  </div>
</div>
@endrole

@role('passenger')
<div class="bottom-row full-width">
  <div class="card" style="position:relative;">
    <div class="card-title">My Booking History</div>
    <div class="card-sub" style="margin-bottom:0;">Your booking activity over time</div>
    <div class="area-chart-wrap">
      <svg viewBox="0 0 {{ $svgW }} {{ $svgH }}" preserveAspectRatio="none" width="100%" height="{{ $svgH }}" style="display:block;overflow:visible;">
        <defs>
          <linearGradient id="goldGradP" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0%" stop-color="#E8BC35" stop-opacity="0.4"/>
            <stop offset="100%" stop-color="#E8BC35" stop-opacity="0.02"/>
          </linearGradient>
        </defs>
        @for($gi=0;$gi<=4;$gi++)
        <line x1="0" y1="{{ round($gi*$svgH/4) }}" x2="{{ $svgW }}" y2="{{ round($gi*$svgH/4) }}" stroke="rgba(45,74,62,0.08)" stroke-width="1"/>
        @endfor
        @if(count($goldPts)>1)
        <path d="{{ $goldArea }}" fill="url(#goldGradP)"/>
        <path d="M{{ $goldPath }}" fill="none" stroke="#E8BC35" stroke-width="2.5" stroke-linejoin="round" stroke-linecap="round"/>
        @endif
        @if($maxBVal>0)
        <circle cx="{{ $peakX }}" cy="{{ $peakY }}" r="6" fill="#E8BC35" stroke="white" stroke-width="2.5"/>
        @endif
      </svg>
      @if($maxBVal>0)
      <div class="chart-tooltip" style="left:{{ max(2,$peakPctX-8) }}%;top:{{ $peakPctY }}%;">
        {{ $maxBVal }} ✈
        <small>{{ Carbon::parse('01 '.($months[$peakIdx]??'Jan'))->format('M Y') }} — peak</small>
      </div>
      @endif
      <div class="x-labels">
        @foreach($months as $month)
        <span>{{ Carbon::parse('01 '.$month)->format('M') }}</span>
        @endforeach
      </div>
    </div>
    <div class="summary-strip">
      <div class="summary-item">
        <div class="summary-label">My Bookings</div>
        <div class="summary-value">{{ number_format($totalBookings) }}</div>
        <div class="summary-sub">All time</div>
      </div>
      <div class="summary-item">
        <div class="summary-label">Peak Month</div>
        <div class="summary-value">{{ isset($months[$peakIdx])?Carbon::parse('01 '.$months[$peakIdx])->format('M Y'):'—' }}</div>
        <div class="summary-sub">Most active</div>
      </div>
      <div class="summary-item">
        <div class="summary-label">Flights</div>
        <div class="summary-value">{{ number_format($totalFlights) }}</div>
        <div class="summary-sub">Available</div>
      </div>
    </div>
  </div>
</div>
@endrole

@endif {{-- end staff/else --}}

{{-- ══ HELPDESK SECTION — sab ke liye ══ --}}
<div class="card">
  <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:16px;">
    <div>
      <div class="card-title">🎫 Support Tickets</div>
      <div class="card-sub" style="margin-bottom:0;">
        @if(auth()->user()->hasRole('admin')) All support tickets
        @elseif(auth()->user()->role==='staff') Your assigned tickets
        @else Your support requests
        @endif
      </div>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
      @if(auth()->user()->hasRole('admin'))
      <span style="background:#e6f7f7;color:#26B5B5;padding:4px 12px;border-radius:20px;font-size:11px;font-weight:700;">
        📂 Open: {{ $supportStats['open'] }}
      </span>
      <span style="background:#e8f0fd;color:#3A7BD5;padding:4px 12px;border-radius:20px;font-size:11px;font-weight:700;">
        ⚙️ In Progress: {{ $supportStats['in_progress'] }}
      </span>
      <span style="background:#e6f4ed;color:#2D9E5F;padding:4px 12px;border-radius:20px;font-size:11px;font-weight:700;">
        ✅ Solved: {{ $supportStats['solved'] }}
      </span>
      @else
      <span style="background:#e6f7f7;color:#26B5B5;padding:4px 12px;border-radius:20px;font-size:11px;font-weight:700;">
        Total: {{ $supportStats['total'] }}
      </span>
      <span style="background:#e6f4ed;color:#2D9E5F;padding:4px 12px;border-radius:20px;font-size:11px;font-weight:700;">
        ✅ Solved: {{ $supportStats['solved']??0 }}
      </span>
      @endif

      @if(!auth()->user()->hasRole('admin') && auth()->user()->role !== 'staff')
      <a href="{{ route('helpdesk.create') }}"
         style="background:#26B5B5;color:#fff;padding:7px 16px;border-radius:10px;font-size:12px;font-weight:700;text-decoration:none;">
        ➕ New Ticket
      </a>
      @endif
    </div>
  </div>

  @if($supportTickets->isEmpty())
  <div style="text-align:center;padding:32px;color:var(--muted);">
    <div style="font-size:36px;opacity:0.4;margin-bottom:8px;">🎫</div>
    <div style="font-size:13px;font-weight:600;">No tickets yet</div>
    @if(!auth()->user()->hasRole('admin') && auth()->user()->role !== 'staff')
    <a href="{{ route('helpdesk.create') }}"
       style="display:inline-block;margin-top:12px;background:#26B5B5;color:#fff;padding:8px 18px;border-radius:10px;font-size:12px;font-weight:700;text-decoration:none;">
      ➕ Submit Your First Ticket
    </a>
    @endif
  </div>
  @else
  <div style="overflow-x:auto;">
    <table class="trips-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Title</th>
          @if(auth()->user()->hasRole('admin'))
          <th>User</th>
          <th>Assign Agent</th>
          @endif
          <th>Priority</th>
          <th>Status</th>
          @if(auth()->user()->role==='staff')
          <th>Action</th>
          @endif
          <th>View</th>
        </tr>
      </thead>
      <tbody>
        @foreach($supportTickets as $ticket)
        @php
          $pColors=['low'=>['#e6f4ed','#2D9E5F'],'medium'=>['#fef9e7','#C9A227'],'high'=>['#fde8e8','#E53E3E']];
          $sColors=['open'=>['#e6f7f7','#26B5B5'],'pending'=>['#fef9e7','#C9A227'],'in_progress'=>['#e8f0fd','#3A7BD5'],'solved'=>['#e6f4ed','#2D9E5F']];
          [$pbg,$pcl]=$pColors[$ticket->priority]??['#e6f7f7','#26B5B5'];
          [$sbg,$scl]=$sColors[$ticket->status]??['#e6f7f7','#26B5B5'];
        @endphp
        <tr>
          <td style="font-weight:700;color:var(--muted);">#{{ $ticket->id }}</td>
          <td>
            <div style="font-weight:700;font-size:13px;">{{ Str::limit($ticket->title,30) }}</div>
            <div style="font-size:11px;color:var(--muted);">{{ $ticket->created_at->format('d M Y') }}</div>
          </td>
          @if(auth()->user()->hasRole('admin'))
          <td style="font-size:13px;font-weight:600;">{{ $ticket->user->name??'—' }}</td>
          <td>
            <form method="POST" action="{{ route('admin.helpdesk.assign',$ticket->id) }}">
              @csrf
              <div style="display:flex;gap:6px;align-items:center;">
                <select name="assigned_to"
                        style="padding:5px 8px;font-size:12px;border:1.5px solid #d0e8dc;border-radius:8px;width:120px;">
                  <option value="">Select</option>
                  @foreach($staffUsers as $agent)
                  <option value="{{ $agent->id }}" {{ $ticket->assigned_to==$agent->id?'selected':'' }}>
                    {{ $agent->name }}
                  </option>
                  @endforeach
                </select>
                <button type="submit"
                        style="background:#26B5B5;color:#fff;border:none;padding:5px 10px;border-radius:8px;font-size:12px;cursor:pointer;font-weight:700;">
                  ✓
                </button>
              </div>
            </form>
          </td>
          @endif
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
          @if(auth()->user()->role==='staff')
          <td>
            @if($ticket->status!=='solved')
            <form method="POST" action="{{ route('staff.helpdesk.resolve',$ticket->id) }}">
              @csrf
              <button type="submit"
                      style="background:#2D9E5F;color:#fff;border:none;padding:5px 12px;border-radius:8px;font-size:12px;cursor:pointer;font-weight:700;"
                      onclick="return confirm('Mark as solved?')">
                ✅ Resolve
              </button>
            </form>
            @else
            <span style="color:#2D9E5F;font-size:12px;font-weight:700;">✅ Done</span>
            @endif
          </td>
          @endif
          <td>
            <a href="{{ route('helpdesk.show',$ticket->id) }}"
               style="background:var(--dark2);color:#fff;padding:5px 12px;border-radius:8px;font-size:12px;font-weight:700;text-decoration:none;">
              👁 View
            </a>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  <div style="text-align:right;margin-top:12px;padding-top:12px;border-top:1px solid var(--border);">
    <a href="{{ route('helpdesk.index') }}"
       style="font-size:12px;color:#26B5B5;font-weight:700;text-decoration:none;">
      View All Tickets →
    </a>
  </div>
  @endif
</div>

</div>{{-- end .main --}}
@endsection