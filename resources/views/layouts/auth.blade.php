<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Airline System')</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
    *{box-sizing:border-box;margin:0;padding:0;}
    :root{
        --dk:#1a2e28;--dk2:#243d35;--dk3:#2f5044;
        --gold:#C9A227;--gold2:#e8c046;
        --teal:#26B5B5;--teal2:#1dd9d9;
        --ff:'Outfit',sans-serif;
    }
    html,body{height:100%;font-family:var(--ff);}
    body{
        background:var(--dk);
        display:flex;align-items:center;justify-content:center;
        min-height:100vh;padding:20px;
        position:relative;overflow:hidden;
    }
    .scene{position:fixed;inset:0;overflow:hidden;pointer-events:none;z-index:0;}
    .star{position:absolute;border-radius:50%;background:#fff;animation:twinkle linear infinite;}
    @keyframes twinkle{0%,100%{opacity:0.1;}50%{opacity:0.5;}}
    .trail{position:absolute;height:1px;background:linear-gradient(90deg,transparent,rgba(201,162,39,0.4),transparent);animation:trailFly linear infinite;pointer-events:none;}
    @keyframes trailFly{from{left:-30%;opacity:0;}10%{opacity:1;}90%{opacity:1;}to{left:120%;opacity:0;}}
    .plane-wrap{position:absolute;animation:planeGlide linear infinite;pointer-events:none;}
    @keyframes planeGlide{from{left:-80px;}to{left:calc(100% + 80px);}}
    .plane-svg{animation:planeRock ease-in-out infinite alternate;}
    @keyframes planeRock{from{transform:translateY(-4px) rotate(-3deg);}to{transform:translateY(4px) rotate(1deg);}}
    .auth-panel{
        display:grid;grid-template-columns:1fr 1fr;
        width:min(860px,96vw);border-radius:24px;overflow:hidden;
        position:relative;z-index:2;
        animation:panelIn 0.8s cubic-bezier(.22,.8,.44,1) both;
    }
    @keyframes panelIn{from{opacity:0;transform:translateY(40px) scale(0.96);}to{opacity:1;transform:none;}}
    @media(max-width:640px){.auth-panel{grid-template-columns:1fr;}.auth-left{display:none;}}
    .auth-left{background:var(--dk2);padding:44px 36px;position:relative;overflow:hidden;display:flex;flex-direction:column;justify-content:center;}
    .lb{position:absolute;border-radius:50%;pointer-events:none;}
    .lb1{width:200px;height:200px;background:var(--gold);opacity:0.07;top:-70px;left:-60px;animation:blobPulse 5s ease-in-out infinite;}
    .lb2{width:120px;height:120px;background:var(--teal);opacity:0.09;bottom:-30px;right:-30px;animation:blobPulse 5s ease-in-out infinite 2.5s;}
    @keyframes blobPulse{0%,100%{transform:scale(1);}50%{transform:scale(1.2);}}
    .pulse-ring{position:absolute;inset:-4px;border-radius:28px;border:2px solid var(--gold);opacity:0;animation:pulseRing 3s ease-in-out 1.5s infinite;pointer-events:none;}
    @keyframes pulseRing{0%{opacity:0;transform:scale(0.97);}30%{opacity:0.3;}100%{opacity:0;transform:scale(1.03);}}
    .brand-icon{width:56px;height:56px;border-radius:16px;background:var(--gold);display:flex;align-items:center;justify-content:center;margin-bottom:22px;position:relative;z-index:1;animation:logoBob 3s ease-in-out infinite;}
    @keyframes logoBob{0%,100%{transform:translateY(0) rotate(0);}40%{transform:translateY(-6px) rotate(-4deg);}60%{transform:translateY(-4px) rotate(2deg);}}
    .auth-left h2{color:#fff;font-size:28px;font-weight:900;line-height:1.2;margin-bottom:10px;position:relative;z-index:1;}
    .auth-left p{color:rgba(255,255,255,0.45);font-size:13px;line-height:1.7;margin-bottom:24px;position:relative;z-index:1;}
    .feature{display:flex;align-items:center;gap:10px;margin-bottom:11px;position:relative;z-index:1;opacity:0;animation:featIn 0.5s ease both;}
    @keyframes featIn{from{opacity:0;transform:translateX(-16px);}to{opacity:1;transform:none;}}
    .feature:nth-child(1){animation-delay:0.7s;}
    .feature:nth-child(2){animation-delay:0.85s;}
    .feature:nth-child(3){animation-delay:1s;}
    .feature:nth-child(4){animation-delay:1.15s;}
    .f-dot{width:7px;height:7px;border-radius:50%;background:var(--gold);flex-shrink:0;}
    .feature span{color:rgba(255,255,255,0.7);font-size:13px;font-weight:600;}
    .auth-right{background:#fff;padding:44px 40px;display:flex;flex-direction:column;justify-content:center;}
    .tab-row{display:flex;border-radius:12px;overflow:hidden;border:1.5px solid #d5eee5;margin-bottom:26px;}
    .tab-btn{flex:1;padding:11px;font-size:13px;font-weight:800;font-family:var(--ff);border:none;cursor:pointer;transition:all 0.3s;}
    .tab-btn.active{background:var(--dk2);color:#fff;}
    .tab-btn:not(.active){background:#fff;color:#7a9e90;}
    .auth-title{font-size:22px;font-weight:900;color:var(--dk);margin-bottom:3px;}
    .auth-sub{font-size:12px;color:#7a9e90;margin-bottom:22px;font-weight:500;}
    .field-group{margin-bottom:15px;}
    .field-label{display:block;font-size:11px;font-weight:800;color:var(--dk3);text-transform:uppercase;letter-spacing:0.8px;margin-bottom:5px;}
    .field-input{width:100%;padding:11px 14px;border:1.5px solid #d0e8dc;border-radius:10px;font-size:13px;font-family:var(--ff);color:var(--dk);outline:none;background:#f6fbf8;transition:border-color 0.2s,box-shadow 0.2s,transform 0.15s;}
    .field-input:focus{border-color:var(--teal);box-shadow:0 0 0 3px rgba(38,181,181,0.13);transform:scale(1.01);}
    .field-input::placeholder{color:#b5cfc6;}
    .field-input.input-error{border-color:#E53E3E;}
    .field-error{font-size:11px;color:#E53E3E;margin-top:4px;font-weight:600;}
    .remember-row{display:flex;align-items:center;justify-content:space-between;margin-bottom:15px;font-size:12px;}
    .remember-label{display:flex;align-items:center;gap:6px;color:#7a9e90;cursor:pointer;}
    .forgot-link{color:var(--teal);font-weight:700;text-decoration:none;font-size:12px;}
    .forgot-link:hover{text-decoration:underline;}
    .submit-btn{width:100%;padding:13px;border:none;border-radius:12px;font-size:14px;font-weight:800;font-family:var(--ff);cursor:pointer;letter-spacing:0.3px;transition:transform 0.2s,box-shadow 0.2s;}
    .submit-btn:hover{transform:translateY(-2px);box-shadow:0 8px 24px rgba(30,53,48,0.22);}
    .submit-btn:active{transform:translateY(0);}
    .submit-btn.green-btn{background:var(--dk2);color:#fff;}
    .submit-btn.gold-btn{background:var(--gold);color:var(--dk);}
    .submit-btn.gold-btn:hover{box-shadow:0 8px 24px rgba(201,162,39,0.32);}
    .divider{display:flex;align-items:center;gap:12px;margin:16px 0;}
    .div-line{flex:1;height:1px;background:#e0eee8;}
    .div-txt{font-size:11px;color:#b0c8c0;font-weight:600;}
    .social-row{display:flex;gap:10px;}
    .social-btn{flex:1;padding:10px;border-radius:10px;border:1.5px solid #d0e8dc;background:#fff;font-size:12px;font-weight:700;font-family:var(--ff);cursor:pointer;color:#5a8070;display:flex;align-items:center;justify-content:center;gap:6px;transition:all 0.2s;}
    .social-btn:hover{background:#f0f9f4;border-color:var(--teal);}
    .switch-link{text-align:center;font-size:12px;color:#7a9e90;margin-top:16px;}
    .switch-link a{color:var(--teal);font-weight:800;text-decoration:none;}
    .switch-link a:hover{text-decoration:underline;}
    .alert-success{background:#e6f4ed;color:#1E6B3E;border-radius:10px;padding:10px 16px;font-size:13px;font-weight:600;margin-bottom:16px;}
    .alert-error{background:#fde8e8;color:#9B1C1C;border-radius:10px;padding:10px 16px;font-size:13px;font-weight:600;margin-bottom:16px;}
    .grid-2{display:grid;grid-template-columns:1fr 1fr;gap:12px;}
    @media(max-width:400px){.grid-2{grid-template-columns:1fr;}}
    </style>
</head>
<body>

<div class="scene" id="scene"></div>

<div class="auth-panel">
    <div class="auth-left">
        <div class="lb lb1"></div>
        <div class="lb lb2"></div>
        <div class="pulse-ring"></div>
        <div class="brand-icon">
            <svg width="28" height="28" viewBox="0 0 28 28" fill="none">
                <path d="M3 14L14 4L22 10L25 8V14L14 20L6 17L3 14Z" fill="#1a2e28" opacity="0.9"/>
                <path d="M14 4L25 8L22 10L14 4Z" fill="#1a2e28" opacity="0.5"/>
                <circle cx="14" cy="14" r="2.5" fill="#1a2e28"/>
            </svg>
        </div>
        <h2>Airline<br>Ticketing<br>System</h2>
        <p>Book flights, manage your journeys, and get real-time updates — all in one place.</p>
        <div class="feature"><div class="f-dot"></div><span>Easy flight booking</span></div>
        <div class="feature"><div class="f-dot"></div><span>Real-time ticket updates</span></div>
        <div class="feature"><div class="f-dot"></div><span>24/7 helpdesk support</span></div>
        <div class="feature"><div class="f-dot"></div><span>Secure payments</span></div>
    </div>

    <div class="auth-right">
        <div class="tab-row">
            <button class="tab-btn {{ request()->routeIs('login') ? 'active' : '' }}"
                    onclick="window.location='{{ route('login') }}'">Login</button>
            <button class="tab-btn {{ request()->routeIs('register') ? 'active' : '' }}"
                    onclick="window.location='{{ route('register') }}'">Register</button>
        </div>

        @if(session('status'))
            <div class="alert-success">{{ session('status') }}</div>
        @endif

        @if($errors->any() && !$errors->has('email') && !$errors->has('password') && !$errors->has('name'))
            <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        @yield('content')
    </div>
</div>

<script>
const scene = document.getElementById('scene');
for(let i = 0; i < 50; i++){
    const s = document.createElement('div');
    s.className = 'star';
    const sz = Math.random() * 2 + 1;
    s.style.cssText = `width:${sz}px;height:${sz}px;top:${Math.random()*100}%;left:${Math.random()*100}%;animation-duration:${2+Math.random()*4}s;animation-delay:${Math.random()*4}s;`;
    scene.appendChild(s);
}
const planes = [
    {top:'10%', dur:13, delay:0,  size:18, op:0.12},
    {top:'32%', dur:19, delay:4,  size:14, op:0.09},
    {top:'58%', dur:15, delay:8,  size:22, op:0.11},
    {top:'80%', dur:22, delay:2,  size:12, op:0.08},
];
planes.forEach(p => {
    const wrap = document.createElement('div');
    wrap.className = 'plane-wrap';
    wrap.style.cssText = `top:${p.top};animation-duration:${p.dur}s;animation-delay:-${p.delay}s;z-index:0;`;
    const svg = document.createElement('div');
    svg.className = 'plane-svg';
    svg.style.cssText = `animation-duration:${2+Math.random()*2}s;`;
    svg.innerHTML = `<svg width="${p.size*2.5}" height="${p.size}" viewBox="0 0 40 20" fill="none" opacity="${p.op}"><path d="M2 10L20 2L36 8L40 6V12L20 18L8 15L2 10Z" fill="#C9A227"/><path d="M20 2L40 6L36 8L20 2Z" fill="#C9A227" opacity="0.5"/></svg>`;
    wrap.appendChild(svg);
    const trail = document.createElement('div');
    trail.className = 'trail';
    trail.style.cssText = `top:calc(${p.top} + 6px);width:${60+Math.random()*80}px;animation-duration:${p.dur}s;animation-delay:-${p.delay}s;`;
    scene.appendChild(trail);
    scene.appendChild(wrap);
});
</script>
</body>
</html>