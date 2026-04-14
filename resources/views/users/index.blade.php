@extends('layouts.app')

@section('content')
<style>
* { box-sizing: border-box; }

.users-page {
    padding: 28px 24px 40px;
    max-width: 1200px;
    margin: 0 auto;
    font-family: 'Nunito', sans-serif;
}

/* ── HEADER ── */
.users-header {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 14px;
    margin-bottom: 22px;
}
.users-header .title-block .label {
    font-size: 11px; font-weight: 700; color: #26b5b5;
    text-transform: uppercase; letter-spacing: 1.2px; margin-bottom: 4px;
}
.users-header .title-block h1 {
    font-size: 26px; font-weight: 900; color: #1a3d2b; margin: 0;
}
.search-input {
    padding: 10px 14px;
    border: 1.5px solid #d0e8dc;
    border-radius: 10px;
    font-size: 13px; color: #1a3d2b;
    outline: none; width: 230px;
    background: #fff;
    transition: border-color 0.2s, box-shadow 0.2s;
    font-family: 'Nunito', sans-serif;
}
.search-input:focus {
    border-color: #26b5b5;
    box-shadow: 0 0 0 3px rgba(38,181,181,0.12);
}

/* ── STATS ── */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 14px;
    margin-bottom: 24px;
}
.stat-card {
    background: #fff;
    border-radius: 16px;
    padding: 16px 18px;
    display: flex;
    align-items: center;
    gap: 12px;
    border: 1px solid #d0e8dc;
    box-shadow: 0 2px 10px rgba(26,61,43,0.06);
    transition: transform 0.18s;
}
.stat-card:hover { transform: translateY(-2px); }
.stat-icon {
    width: 42px; height: 42px;
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 18px; flex-shrink: 0;
}
.stat-num { font-size: 22px; font-weight: 900; color: #1a3d2b; line-height: 1; }
.stat-label { font-size: 11px; color: #7a9a8a; margin-top: 3px; font-weight: 600; }

/* ── TABLE CARD ── */
.table-card {
    background: #fff;
    border-radius: 16px;
    border: 1px solid #d0e8dc;
    overflow: hidden;
    box-shadow: 0 3px 14px rgba(26,61,43,0.07);
}

/* Desktop table */
.desktop-table { width: 100%; border-collapse: collapse; }
.desktop-table thead tr {
    background: #f7fdf9;
    border-bottom: 1px solid #d0e8dc;
}
.desktop-table thead th {
    padding: 13px 18px;
    font-size: 10px; font-weight: 800;
    color: #7a9a8a;
    text-transform: uppercase; letter-spacing: 1.2px;
    text-align: left; white-space: nowrap;
}
.desktop-table tbody tr {
    border-bottom: 1px solid #f0f8f4;
    transition: background 0.15s;
}
.desktop-table tbody tr:last-child { border-bottom: none; }
.desktop-table tbody tr:hover { background: #f9fefc; }
.desktop-table tbody td {
    padding: 14px 18px;
    font-size: 13px; color: #1a3d2b;
    vertical-align: middle;
}

/* Avatar */
.avatar {
    width: 36px; height: 36px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 12px; font-weight: 800; color: #fff;
    flex-shrink: 0;
}
.user-name-cell { display: flex; align-items: center; gap: 10px; }
.user-name-text { font-size: 13px; font-weight: 700; color: #1a3d2b; }

/* Role badges */
.badge-admin {
    background: #e8f5f0; color: #1a3d2b;
    border: 1.5px solid #2a5040;
    padding: 4px 10px; border-radius: 20px;
    font-size: 10.5px; font-weight: 800;
    white-space: nowrap; display: inline-block;
}
.badge-staff {
    background: #e0f2fe; color: #075985;
    border: 1.5px solid #7dd3fc;
    padding: 4px 10px; border-radius: 20px;
    font-size: 10.5px; font-weight: 800;
    white-space: nowrap; display: inline-block;
}
.badge-user {
    background: #fffbeb; color: #92400e;
    border: 1.5px solid #fcd34d;
    padding: 4px 10px; border-radius: 20px;
    font-size: 10.5px; font-weight: 800;
    white-space: nowrap; display: inline-block;
}

.bookings-count { font-size: 14px; font-weight: 800; color: #c9a227; }

/* Action controls */
.action-wrap { display: flex; gap: 6px; align-items: center; flex-wrap: wrap; }
.role-select {
    padding: 5px 8px;
    border: 1.5px solid #d0e8dc;
    border-radius: 8px;
    font-size: 11px; color: #1a3d2b;
    outline: none; background: #fff;
    font-family: 'Nunito', sans-serif;
    cursor: pointer;
}
.btn-save {
    background: #1a3d2b; color: #fff;
    border: none; padding: 6px 12px;
    border-radius: 8px; font-size: 11px;
    font-weight: 700; cursor: pointer;
    transition: background 0.15s;
    white-space: nowrap;
}
.btn-save:hover { background: #2D4A3E; }
.btn-delete {
    background: #fef2f2; color: #dc2626;
    border: 1.5px solid #fca5a5;
    padding: 6px 12px; border-radius: 8px;
    font-size: 11px; font-weight: 700;
    cursor: pointer; transition: background 0.15s;
    white-space: nowrap;
}
.btn-delete:hover { background: #fee2e2; }

/* ── MOBILE CARDS ── */
.mobile-cards { display: none; }

.m-user-card {
    padding: 16px;
    border-bottom: 1px solid #f0f8f4;
    animation: fadeUp 0.3s ease both;
}
.m-user-card:last-child { border-bottom: none; }
@keyframes fadeUp {
    from { opacity:0; transform:translateY(8px); }
    to   { opacity:1; transform:translateY(0); }
}

.m-card-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 12px;
    gap: 10px;
}
.m-user-info { display: flex; align-items: center; gap: 11px; }
.m-user-details .m-name { font-size: 14px; font-weight: 800; color: #1a3d2b; }
.m-user-details .m-email { font-size: 11.5px; color: #7a9a8a; font-weight: 600; margin-top: 2px; }
.m-meta {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 13px;
    flex-wrap: wrap;
    gap: 8px;
}
.m-bookings { font-size: 12px; font-weight: 700; color: #c9a227; }
.m-bookings span { font-size: 16px; font-weight: 900; }

.m-actions {
    display: flex;
    gap: 7px;
    align-items: center;
    flex-wrap: wrap;
}
.m-actions .role-select { flex: 1; min-width: 90px; }

/* No results */
.no-results {
    text-align: center;
    padding: 48px 20px;
    color: #7a9a8a;
    font-size: 13px;
    font-weight: 600;
}

/* ── RESPONSIVE ── */
@media (max-width: 768px) {
    .users-page { padding: 18px 14px 40px; }
    .users-header { align-items: flex-start; }
    .users-header .title-block h1 { font-size: 21px; }
    .search-input { width: 100%; }

    .stats-grid { grid-template-columns: repeat(3,1fr); gap: 10px; }
    .stat-card { padding: 12px; flex-direction: column; align-items: flex-start; gap: 8px; }
    .stat-icon { width: 34px; height: 34px; font-size: 15px; }
    .stat-num { font-size: 18px; }

    /* Hide desktop table, show mobile cards */
    .desktop-table { display: none; }
    .mobile-cards { display: block; }
}

@media (max-width: 420px) {
    .stats-grid { gap: 8px; }
    .stat-label { font-size: 10px; }
    .stat-num { font-size: 16px; }
}
</style>

<div class="users-page">

    {{-- Header --}}
    <div class="users-header">
        <div class="title-block">
            <div class="label">User Management</div>
            <h1>All Users</h1>
        </div>
        <input type="text" class="search-input"
               placeholder="Search by name or email..."
               oninput="filterUsers(this.value)">
    </div>

    {{-- Stats --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(45,74,62,0.10);">👥</div>
            <div>
                <div class="stat-num">{{ $users->count() }}</div>
                <div class="stat-label">Total Users</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(38,181,181,0.12);">⭐</div>
            <div>
                <div class="stat-num">{{ $users->where('role','admin')->count() }}</div>
                <div class="stat-label">Admins</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(201,162,39,0.15);">✈️</div>
            <div>
                <div class="stat-num">{{ $users->sum('bookings_count') ?: '0' }}</div>
                <div class="stat-label">Total Bookings</div>
            </div>
        </div>
    </div>

    {{-- Table Card --}}
    <div class="table-card">

        @php
            $colors = ['#2a5040','#1a9e9e','#7B5EA7','#c9a227','#C05A5A','#3A7CA5'];
        @endphp

        {{-- ══ DESKTOP TABLE ══ --}}
        <table class="desktop-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Bookings</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="userGrid">
                @forelse($users as $i => $user)
                @php
                    $initials = strtoupper(implode('', array_map(fn($w) => $w[0], array_slice(explode(' ', $user->name ?? 'U'), 0, 2))));
                    $color = $colors[$i % count($colors)];
                    $userRole = $user->role ?? 'user';
                @endphp
                <tr class="user-row" data-search="{{ strtolower(($user->name ?? '') . ' ' . ($user->email ?? '')) }}">
                    <td style="font-size:12px; font-weight:700; color:#7a9a8a;">#{{ $i + 1 }}</td>
                    <td>
                        <div class="user-name-cell">
                            <div class="avatar" style="background:{{ $color }};">{{ $initials }}</div>
                            <span class="user-name-text">{{ $user->name ?? 'Unknown' }}</span>
                        </div>
                    </td>
                    <td style="color:#5a7a6a;">{{ $user->email ?? '—' }}</td>
                    <td>
                        @if($userRole === 'admin')
                            <span class="badge-admin">⭐ Admin</span>
                        @elseif($userRole === 'staff')
                            <span class="badge-staff">🛠 Staff</span>
                        @else
                            <span class="badge-user">✈ User</span>
                        @endif
                    </td>
                    <td class="bookings-count">{{ $user->bookings_count }}</td>
                    <td>
                        <div class="action-wrap">
                            <form method="POST" action="{{ route('users.updateRole', $user) }}" style="display:flex; gap:5px; margin:0;">
                                @csrf @method('PATCH')
                                <select name="role" class="role-select">
                                    @foreach($roles as $role)
                                        <option value="{{ $role }}" {{ $userRole === $role ? 'selected' : '' }}>{{ ucfirst($role) }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn-save">Save</button>
                            </form>
                            @if($user->id !== auth()->id())
                            <form method="POST" action="{{ route('users.destroy', $user) }}"
                                  onsubmit="return confirm('Delete {{ addslashes($user->name) }}?')" style="margin:0;">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-delete">Delete</button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6"><div class="no-results">No users found.</div></td></tr>
                @endforelse
            </tbody>
        </table>

        {{-- ══ MOBILE CARDS ══ --}}
        <div class="mobile-cards" id="mobileGrid">
            @forelse($users as $i => $user)
            @php
                $initials = strtoupper(implode('', array_map(fn($w) => $w[0], array_slice(explode(' ', $user->name ?? 'U'), 0, 2))));
                $color = $colors[$i % count($colors)];
                $userRole = $user->role ?? 'user';
            @endphp
            <div class="m-user-card user-row" data-search="{{ strtolower(($user->name ?? '') . ' ' . ($user->email ?? '')) }}">

                <div class="m-card-top">
                    <div class="m-user-info">
                        <div class="avatar" style="background:{{ $color }}; width:42px; height:42px; font-size:14px;">{{ $initials }}</div>
                        <div class="m-user-details">
                            <div class="m-name">{{ $user->name ?? 'Unknown' }}</div>
                            <div class="m-email">{{ $user->email ?? '—' }}</div>
                        </div>
                    </div>
                    @if($userRole === 'admin')
                        <span class="badge-admin">⭐ Admin</span>
                    @elseif($userRole === 'staff')
                        <span class="badge-staff">🛠 Staff</span>
                    @else
                        <span class="badge-user">✈ User</span>
                    @endif
                </div>

                <div class="m-meta">
                    <div class="m-bookings">✈ <span>{{ $user->bookings_count }}</span> bookings</div>
                    <div style="font-size:11px; color:#aabcb5; font-weight:600;">#{{ $i + 1 }}</div>
                </div>

                <div class="m-actions">
                    <form method="POST" action="{{ route('users.updateRole', $user) }}"
                          style="display:flex; gap:6px; flex:1; margin:0;">
                        @csrf @method('PATCH')
                        <select name="role" class="role-select" style="flex:1;">
                            @foreach($roles as $role)
                                <option value="{{ $role }}" {{ $userRole === $role ? 'selected' : '' }}>{{ ucfirst($role) }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn-save">Save</button>
                    </form>
                    @if($user->id !== auth()->id())
                    <form method="POST" action="{{ route('users.destroy', $user) }}"
                          onsubmit="return confirm('Delete {{ addslashes($user->name) }}?')" style="margin:0;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-delete">Delete</button>
                    </form>
                    @endif
                </div>

            </div>
            @empty
            <div class="no-results">No users found.</div>
            @endforelse
        </div>

        <div id="noResults" style="display:none;" class="no-results">No users match your search.</div>
    </div>

</div>

<script>
function filterUsers(q) {
    q = q.toLowerCase().trim();
    let visible = 0;
    document.querySelectorAll('.user-row').forEach(row => {
        const show = row.dataset.search.includes(q);
        row.style.display = show ? '' : 'none';
        if (show) visible++;
    });
    document.getElementById('noResults').style.display = visible === 0 ? 'block' : 'none';
}
</script>
@endsection