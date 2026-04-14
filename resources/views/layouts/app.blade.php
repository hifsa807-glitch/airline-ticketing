<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Airline System') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/animations.css') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')

    @if(request()->routeIs('dashboard'))
    <style>
        html, body { height: 100%; margin: 0; padding: 0; }
        body { display: flex; flex-direction: column; background: #DFF0EA !important; }
        body > nav, body > header { flex-shrink: 0; }
        .dashboard-wrap { flex: 1; display: flex; overflow: hidden; }
    </style>
    @endif

    <style>
        .flash-message {
            position: fixed;
            top: 20px;
            right: 24px;
            z-index: 9999;
            min-width: 280px;
            max-width: 420px;
            padding: 14px 20px;
            border-radius: 14px;
            font-size: 13px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.15);
            animation: slideInRight 0.4s cubic-bezier(.22,1,.36,1) both;
            font-family: 'DM Sans', 'Nunito', sans-serif;
        }
        .flash-success {
            background: #e8f5f0;
            color: #1a3d2b;
            border-left: 4px solid #2D9E5F;
        }
        .flash-error {
            background: #fde8e8;
            color: #7a1e1e;
            border-left: 4px solid #e63946;
        }
        .flash-close {
            margin-left: auto;
            cursor: pointer;
            opacity: 0.5;
            font-size: 16px;
            line-height: 1;
            background: none;
            border: none;
            color: inherit;
            padding: 0 0 0 8px;
        }
        .flash-close:hover { opacity: 1; }
        .flash-progress {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 3px;
            border-radius: 0 0 0 14px;
            animation: progressBar 3s linear forwards;
        }
        .flash-success .flash-progress { background: #2D9E5F; }
        .flash-error   .flash-progress { background: #e63946; }
        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(60px); }
            to   { opacity: 1; transform: translateX(0); }
        }
        @keyframes progressBar {
            from { width: 100%; }
            to   { width: 0%; }
        }
        @keyframes fadeOut {
            from { opacity: 1; transform: translateX(0); }
            to   { opacity: 0; transform: translateX(40px); }
        }
    </style>
</head>
<body class="page-wrapper {{ request()->routeIs('dashboard') ? '' : 'bg-light' }}">

{{-- Flying planes background - sari pages par --}}
<div class="plane-scene" id="plane-scene"></div>

@include('layouts.navigation')

{{-- Flash Messages - Fixed top-right --}}
@if(session('success'))
    <div class="flash-message flash-success" id="flash-msg">
        <span>✅</span>
        <span>{{ session('success') }}</span>
        <button class="flash-close" onclick="dismissFlash()">✕</button>
        <div class="flash-progress"></div>
    </div>
@endif

@if(session('error'))
    <div class="flash-message flash-error" id="flash-msg">
        <span>❌</span>
        <span>{{ session('error') }}</span>
        <button class="flash-close" onclick="dismissFlash()">✕</button>
        <div class="flash-progress"></div>
    </div>
@endif

@if(request()->routeIs('dashboard'))
    <div class="dashboard-wrap">
        @yield('content')
    </div>
@else
    <div class="container mt-4">
        @yield('content')
    </div>
@endif

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/animations.js') }}"></script>

<script>
function dismissFlash() {
    const msg = document.getElementById('flash-msg');
    if (msg) {
        msg.style.animation = 'fadeOut 0.4s cubic-bezier(.22,1,.36,1) forwards';
        setTimeout(() => msg.remove(), 400);
    }
}
// Auto dismiss after 3 seconds
setTimeout(dismissFlash, 3000);
</script>

@stack('scripts')
</body>
</html>