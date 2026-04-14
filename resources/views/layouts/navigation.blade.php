{{-- resources/views/layouts/navigation.blade.php --}}

<style>
@import url('https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap');
:root{
  --dark:#2D4A3E;
  --dark2:#3A5C4E;
  --dark3:#243D33;
  --gold:#C9A227;
  --gold2:#E8BC35;
  --teal:#26B5B5;
  --ff:'Nunito',sans-serif;
}

.sidebar{
  width:210px;flex-shrink:0;
  background:var(--dark);
  border-radius:0 28px 28px 0;
  padding:32px 0 28px;
  display:flex;flex-direction:column;align-items:center;
  position:fixed;top:0;left:0;
  height:100vh;
  overflow:hidden;
  z-index:1000;
  transition:transform 0.3s ease-in-out;
}
.sidebar-blob{position:absolute;top:-40px;left:-35px;width:120px;height:120px;background:var(--gold);border-radius:50%;opacity:0.85;z-index:0;}
.sidebar-blob2{position:absolute;bottom:-30px;left:-20px;width:90px;height:90px;background:rgba(38,181,181,0.18);border-radius:50%;z-index:0;}

.avatar-section{position:relative;z-index:1;text-align:center;padding:0 16px 20px;width:100%;}
.avatar-ring{width:82px;height:82px;border-radius:50%;border:2.5px solid var(--gold2);margin:0 auto 12px;display:flex;align-items:center;justify-content:center;background:var(--dark2);overflow:hidden;}
.avatar-face{width:74px;height:74px;border-radius:50%;background:linear-gradient(160deg,#5a8070 0%,#2D4A3E 100%);display:flex;align-items:center;justify-content:center;font-size:28px;color:rgba(255,255,255,0.6);}
.sidebar .user-name{color:#fff;font-weight:800;font-size:12.5px;letter-spacing:0.3px;margin-bottom:3px;font-family:var(--ff);text-transform:uppercase;}
.sidebar .user-email{color:rgba(255,255,255,0.45);font-size:11px;font-family:var(--ff);}

.role-badge{display:inline-block;padding:3px 10px;border-radius:20px;font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:0.6px;margin-top:6px;}
.admin-badge{background:var(--gold);color:var(--dark);}
.passenger-badge{background:rgba(38,181,181,0.2);color:#26B5B5;border:1px solid rgba(38,181,181,0.35);}
.staff-badge{background:rgba(201,162,39,0.2);color:#C9A227;border:1px solid rgba(201,162,39,0.35);}

.sidebar-nav{width:100%;padding:0 14px;display:flex;flex-direction:column;gap:3px;flex:1;overflow-y:auto;}
.sidebar-nav a{display:flex;align-items:center;gap:11px;padding:10px 15px;border-radius:10px;color:rgba(255,255,255,0.5);font-size:12px;font-weight:700;cursor:pointer;letter-spacing:0.6px;text-transform:uppercase;transition:all 0.18s;position:relative;z-index:1;text-decoration:none;font-family:var(--ff);}
.sidebar-nav a:hover{background:rgba(255,255,255,0.08);color:rgba(255,255,255,0.85);}
.sidebar-nav a.active{background:rgba(255,255,255,0.13);color:#fff;}
.sidebar-nav .nav-icon{font-size:15px;width:20px;text-align:center;flex-shrink:0;}
.nav-divider{width:calc(100% - 28px);margin:8px 14px;height:1px;background:rgba(255,255,255,0.07);}
.nav-section-label{font-size:9px;font-weight:800;color:rgba(255,255,255,0.2);text-transform:uppercase;letter-spacing:1.2px;padding:4px 15px 2px;font-family:var(--ff);}

.sidebar-logout{width:100%;padding:12px 14px 0;position:relative;z-index:1;}
.sidebar-logout button{display:flex;align-items:center;gap:11px;width:100%;padding:10px 15px;border-radius:10px;border:none;background:rgba(255,255,255,0.05);color:rgba(255,255,255,0.45);font-size:12px;font-weight:700;cursor:pointer;letter-spacing:0.6px;text-transform:uppercase;transition:all 0.18s;font-family:var(--ff);}
.sidebar-logout button:hover{background:rgba(230,57,70,0.18);color:#ff8a8a;}

.world-map-mini{width:calc(100% - 36px);margin:14px 18px 0;background:rgba(255,255,255,0.05);border-radius:10px;padding:10px;position:relative;z-index:1;}
.world-map-mini svg{width:100%;opacity:0.65;}

body{font-family:var(--ff);margin-left:210px;transition:margin-left 0.3s ease-in-out;}

.hamburger-btn{display:none;position:fixed;top:16px;left:16px;z-index:1100;width:36px;height:36px;background:var(--dark2);border-radius:6px;cursor:pointer;align-items:center;justify-content:center;font-size:22px;color:#fff;}

/* ── TRANSPARENT SCROLLBAR ── */
.sidebar-nav::-webkit-scrollbar{width:3px;}
.sidebar-nav::-webkit-scrollbar-track{background:transparent;}
.sidebar-nav::-webkit-scrollbar-thumb{background:rgba(255,255,255,0.10);border-radius:10px;}
.sidebar-nav::-webkit-scrollbar-thumb:hover{background:rgba(255,255,255,0.22);}
.sidebar-nav{scrollbar-width:thin;scrollbar-color:rgba(255,255,255,0.10) transparent;}

@media(max-width:992px){
  .sidebar{transform:translateX(-100%);}
  .sidebar.show{transform:translateX(0);}
  body{margin-left:0;}
  .hamburger-btn{display:flex;}
}
</style>

<div class="hamburger-btn" id="hamburgerBtn">&#9776;</div>

<aside class="sidebar" id="sidebar">
    <div class="sidebar-blob"></div>
    <div class="sidebar-blob2"></div>

    <div class="avatar-section">
        <div class="avatar-ring">
            <div class="avatar-face">&#128100;</div>
        </div>
        @auth
            <div class="user-name">{{ auth()->user()->name }}</div>
            <div class="user-email">{{ auth()->user()->email }}</div>
            @php $role = auth()->user()->role; @endphp
            @if($role === 'admin')
                <span class="role-badge admin-badge">⭐ Admin</span>
            @elseif($role === 'staff')
                <span class="role-badge staff-badge">🛠 Staff</span>
            @elseif($role === 'user' || $role === 'passenger')
                <span class="role-badge passenger-badge">✈ Passenger</span>
            @endif
        @endauth
    </div>

    @auth
    <nav class="sidebar-nav">

        {{-- DASHBOARD --}}
        <a href="{{ route('dashboard') }}"
           class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span class="nav-icon">🏠</span> Dashboard
        </a>

        {{-- ══ ADMIN LINKS ══ --}}
        @if(auth()->user()->role === 'admin')
            <div class="nav-divider"></div>
            <span class="nav-section-label">Management</span>

            <a href="{{ route('flights.index') }}"
               class="{{ request()->routeIs('flights.index') ? 'active' : '' }}">
                <span class="nav-icon">✈</span> Flights
            </a>

            <a href="{{ route('flights.create') }}"
               class="{{ request()->routeIs('flights.create') ? 'active' : '' }}">
                <span class="nav-icon">➕</span> Add Flight
            </a>

            <a href="{{ route('airports.index') }}"
               class="{{ request()->routeIs('airports.*') ? 'active' : '' }}">
                <span class="nav-icon">📍</span> Airports
            </a>

            <a href="{{ route('users.index') }}"
               class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
                <span class="nav-icon">👥</span> Manage Users
            </a>

            <a href="{{ route('bookings.index') }}"
               class="{{ request()->routeIs('bookings.*') ? 'active' : '' }}">
                <span class="nav-icon">🎯</span> Bookings
            </a>

            <div class="nav-divider"></div>
            <span class="nav-section-label">Support</span>

            <a href="{{ route('helpdesk.index') }}"
               class="{{ request()->routeIs('helpdesk.*') ? 'active' : '' }}">
                <span class="nav-icon">🎟️</span> Helpdesk
            </a>
        @endif

        {{-- ══ STAFF LINKS ══ --}}
        @if(auth()->user()->role === 'staff')
            <div class="nav-divider"></div>
            <span class="nav-section-label">My Tasks</span>

            <a href="{{ route('helpdesk.index') }}"
               class="{{ request()->routeIs('helpdesk.*') ? 'active' : '' }}">
                <span class="nav-icon">🎟️</span> My Tickets
            </a>
        @endif

        {{-- ══ PASSENGER / USER LINKS ══ --}}
        @if(auth()->user()->role === 'user' || auth()->user()->role === 'passenger')
            <div class="nav-divider"></div>
            <span class="nav-section-label">My Travel</span>

            <a href="{{ route('flights.index') }}"
               class="{{ request()->routeIs('flights.index') ? 'active' : '' }}">
                <span class="nav-icon">✈</span> View Flights
            </a>

            <a href="{{ route('bookings.index') }}"
               class="{{ request()->routeIs('bookings.*') ? 'active' : '' }}">
                <span class="nav-icon">📋</span> My Bookings
            </a>

            <a href="{{ route('tickets.index') }}"
               class="{{ request()->routeIs('tickets.index') ? 'active' : '' }}">
                <span class="nav-icon">🎫</span> My Tickets
            </a>

            <div class="nav-divider"></div>
            <span class="nav-section-label">Support</span>

            <a href="{{ route('helpdesk.index') }}"
               class="{{ request()->routeIs('helpdesk.*') ? 'active' : '' }}">
                <span class="nav-icon">🎟️</span> Support
            </a>

            <a href="{{ route('helpdesk.create') }}"
               class="{{ request()->routeIs('helpdesk.create') ? 'active' : '' }}">
                <span class="nav-icon">➕</span> New Ticket
            </a>
        @endif

    </nav>

    <div class="sidebar-logout">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">
                <span class="nav-icon">🚪</span> Logout
            </button>
        </form>
    </div>
    @endauth

    <div class="world-map-mini">
        <svg viewBox="0 0 160 90" xmlns="http://www.w3.org/2000/svg">
            <circle cx="30" cy="35" r="3" fill="#C9A227" opacity="0.9"/>
            <circle cx="95" cy="30" r="3" fill="#C9A227" opacity="0.9"/>
            <circle cx="125" cy="35" r="3" fill="#26B5B5" opacity="0.9"/>
            <path d="M30,35 Q60,10 95,30" fill="none" stroke="#C9A227" stroke-width="1" stroke-dasharray="3 2" opacity="0.7"/>
            <path d="M95,30 Q110,18 125,35" fill="none" stroke="#26B5B5" stroke-width="1" stroke-dasharray="3 2" opacity="0.7"/>
        </svg>
    </div>
</aside>

<script>
const hamburgerBtn = document.getElementById('hamburgerBtn');
const sidebar      = document.getElementById('sidebar');
hamburgerBtn.addEventListener('click', () => sidebar.classList.toggle('show'));
</script>