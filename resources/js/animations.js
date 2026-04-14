// ===== LOADING SCREEN =====
document.addEventListener('DOMContentLoaded', function () {

    // Page loader - hide after load
    const loader = document.getElementById('page-loader');
    if (loader) {
        setTimeout(() => {
            loader.classList.add('hide');
            setTimeout(() => loader.remove(), 400);
        }, 900);
    }

    // ===== CARD SLIDE-IN (Intersection Observer) =====
    const cards = document.querySelectorAll('.card-animate');
    if (cards.length) {
        const obs = new IntersectionObserver((entries) => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    e.target.classList.add('visible');
                    obs.unobserve(e.target);
                }
            });
        }, { threshold: 0.1 });
        cards.forEach(c => obs.observe(c));
    }

    // ===== NAVBAR SCROLL =====
    const navbar = document.querySelector('.navbar-scroll');
    if (navbar) {
        window.addEventListener('scroll', () => {
            navbar.classList.toggle('scrolled', window.scrollY > 40);
        });
    }

    // ===== FLYING PLANES =====
    const scene = document.getElementById('plane-scene');
    if (scene) {
        const config = [
            { top:'8%',  dur:14, delay:0,  size:18, op:0.10 },
            { top:'28%', dur:20, delay:5,  size:13, op:0.08 },
            { top:'55%', dur:16, delay:9,  size:20, op:0.10 },
            { top:'78%', dur:23, delay:3,  size:11, op:0.07 },
        ];
        config.forEach(p => {
            const wrap = document.createElement('div');
            wrap.className = 'plane-wrap';
            wrap.style.cssText = `top:${p.top};animation-duration:${p.dur}s;animation-delay:-${p.delay}s;`;
            const rock = document.createElement('div');
            rock.className = 'plane-rock';
            rock.style.animationDuration = (2 + Math.random() * 2) + 's';
            rock.innerHTML = `<svg width="${p.size*2.5}" height="${p.size}" viewBox="0 0 40 20" fill="none" opacity="${p.op}">
                <path d="M2 10L20 2L36 8L40 6V12L20 18L8 15L2 10Z" fill="#C9A227"/>
                <path d="M20 2L40 6L36 8L20 2Z" fill="#C9A227" opacity="0.5"/>
            </svg>`;
            wrap.appendChild(rock);

            const trail = document.createElement('div');
            trail.className = 'plane-trail';
            trail.style.cssText = `top:calc(${p.top} + 5px);width:${60+Math.random()*80}px;animation-duration:${p.dur}s;animation-delay:-${p.delay}s;`;

            scene.appendChild(trail);
            scene.appendChild(wrap);
        });
    }

    // ===== COUNTER ANIMATION =====
    document.querySelectorAll('[data-count]').forEach(el => {
        const target = parseInt(el.dataset.count);
        let current = 0;
        const step = Math.ceil(target / 40);
        const timer = setInterval(() => {
            current = Math.min(current + step, target);
            el.textContent = current.toLocaleString();
            if (current >= target) clearInterval(timer);
        }, 30);
    });

    // ===== TOAST HELPER (global) =====
    window.showToast = function(msg, type = 'default') {
        let wrap = document.querySelector('.toast-wrap');
        if (!wrap) {
            wrap = document.createElement('div');
            wrap.className = 'toast-wrap';
            document.body.appendChild(wrap);
        }
        const t = document.createElement('div');
        t.className = `toast ${type}`;
        t.textContent = msg;
        wrap.appendChild(t);
        setTimeout(() => {
            t.style.animation = 'toastOut 0.3s ease forwards';
            setTimeout(() => t.remove(), 300);
        }, 3000);
    };
});