// Animations du site, sans dépendance. Relancé à chaque page par Swup (voir app.js).
const calm = window.matchMedia('(prefers-reduced-motion: reduce)');
const clamp = (v, a, b) => Math.min(b, Math.max(a, v));
let stop = () => {};

function splitWords(el) {
    if (el.dataset.split) return;
    el.dataset.split = '1';
    let i = 0;
    const walk = (node) => {
        [...node.childNodes].forEach((n) => {
            if (n.nodeType === 3) {
                const out = document.createDocumentFragment();
                // espaces ordinaires seulement : l'insécable avant « ? » reste collée au mot
                n.textContent.split(/([ \n\t]+)/).forEach((part) => {
                    if (!part) return;
                    if (/^[ \n\t]+$/.test(part)) { out.append(' '); return; }
                    const w = document.createElement('span');
                    const s = document.createElement('span');
                    w.className = 'm-word';
                    w.style.setProperty('--i', i++);
                    s.textContent = part;
                    w.append(s);
                    out.append(w);
                });
                n.replaceWith(out);
            } else if (n.nodeType === 1 && n.tagName !== 'BR' && n.textContent.trim()) {
                walk(n);
            }
        });
    };
    walk(el);
}

// La suspension : un pendule amorti, poussé par l'air, le curseur ou le défilement.
function pendulum(hero, lamp, frames) {
    let angle = 2.6, speed = 0, last = 0, px = null;
    const push = (f) => { speed = clamp(speed + f, -9, 9); };
    const onMove = (e) => {
        const r = lamp.getBoundingClientRect();
        const near = e.clientX > r.left - 60 && e.clientX < r.right + 60 && e.clientY < r.bottom + 60;
        if (near && px !== null) push(clamp((px - e.clientX) * 0.06, -1.2, 1.2));
        px = e.clientX;
    };
    hero.addEventListener('pointermove', onMove);
    frames.push((t) => {
        const dt = Math.min((t - last) / 1000, 0.04); last = t;
        if (window.scrollY > hero.offsetHeight) return;
        const air = Math.sin(t / 1900) * 0.55 + Math.sin(t / 3100) * 0.35;
        speed += (-4.2 * (angle - air) - 0.42 * speed) * dt;
        angle = clamp(angle + speed * dt, -4, 4);
        lamp.style.transform = `rotate(${angle.toFixed(3)}deg)`;
    });
    return () => hero.removeEventListener('pointermove', onMove);
}

export function initMotion() {
    stop();
    if (calm.matches) { stop = () => {}; return; }

    const root = document.getElementById('swup') ?? document;
    const $ = (s) => [...root.querySelectorAll(s)];
    const frames = [];
    const offs = [];
    const vh = () => window.innerHeight;

    // — Apparitions : on n'arme que ce qui est encore sous l'écran —
    const seen = new IntersectionObserver((entries) => entries.forEach((e) => {
        if (!e.isIntersecting) return;
        e.target.classList.remove('m-wait');
        seen.unobserve(e.target);
        if (e.target.dataset.count) countUp(e.target);
    }), { threshold: 0.25, rootMargin: '0px 0px -8% 0px' });
    offs.push(() => seen.disconnect());
    const arm = (el) => {
        if (el.getBoundingClientRect().top < vh() * 0.9) return;
        el.classList.add('m-wait');
        seen.observe(el);
    };

    $('h2').forEach((h) => {
        if (h.closest('[x-show], template') || h.querySelector('[x-text]')) return;
        splitWords(h);
        arm(h);
    });
    $('[data-chips]').forEach((c) => { [...c.children].forEach((n, i) => n.style.setProperty('--i', i)); arm(c); });
    $('[data-doors]').forEach((d) => {
        if (!d.querySelector('.m-door')) {
            ['l', 'r'].forEach((s) => {
                const p = document.createElement('span');
                p.className = `m-door m-door--${s}`;
                p.setAttribute('aria-hidden', 'true');
                d.append(p);
            });
        }
        d.style.setProperty('--i', d.dataset.doors || 0);
        arm(d);
    });
    $('[data-count]').forEach((n) => { if (n.getBoundingClientRect().top > vh()) seen.observe(n); });

    function countUp(n) {
        const end = parseFloat(n.dataset.count), dec = (n.dataset.count.split('.')[1] || '').length, t0 = performance.now();
        const tick = (t) => {
            const k = clamp((t - t0) / 1400, 0, 1);
            n.textContent = (end * (1 - (1 - k) ** 4)).toFixed(dec);
            if (k < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
    }

    // — Hero —
    const hero = root.querySelector('.hero');
    if (hero) {
        offs.push(pendulum(hero, hero.querySelector('.hero-lamp--b'), frames));
        const name = hero.querySelector('.hero-name > span');
        frames.push(() => {
            const y = window.scrollY;
            if (y < hero.offsetHeight) name.style.transform = `translateY(${(y * 0.16).toFixed(1)}px)`;
        });
    }

    // — Photos qui glissent dans leur cadre —
    $('[data-slide]').forEach((img) => {
        img.classList.add('m-slide');
        const box = img.parentElement;
        frames.push(() => {
            const r = box.getBoundingClientRect();
            if (r.bottom < 0 || r.top > vh()) return;
            const p = (r.top + r.height / 2 - vh() / 2) / (vh() / 2 + r.height / 2);
            img.style.setProperty('--p', `${(p * -6).toFixed(2)}%`);
        });
    });

    // — Mètre ruban —
    $('[data-tape]').forEach((wrap) => {
        const tape = wrap.querySelector('.m-tape'), steps = [...wrap.querySelectorAll('.m-step')];
        wrap.classList.add('m-tape-on');
        let max = 0;
        frames.push(() => {
            const r = wrap.getBoundingClientRect();
            max = Math.max(max, clamp((vh() * 0.85 - r.top) / (vh() * 0.45), 0, 1));   // le ruban ne se rembobine pas
            tape.style.setProperty('--t', max);
            steps.forEach((s, i) => {
                const on = tape.offsetParent
                    ? max >= [0.04, 0.5, 0.97][i]
                    : s.getBoundingClientRect().top < vh() * 0.8 || s.classList.contains('is-on');
                s.classList.toggle('is-on', on);
            });
        });
    });

    // — Bandeau : accélère avec le défilement —
    $('.animate-marquee').forEach((m) => {
        let y = window.scrollY, rate = 1;
        frames.push(() => {
            const v = Math.abs(window.scrollY - y); y = window.scrollY;
            const goal = 1 + Math.min(v / 14, 3.5);
            if (Math.abs(goal - rate) < 0.01) return;
            rate += (goal - rate) * 0.08;
            m.getAnimations()[0]?.updatePlaybackRate(rate);
        });
    });

    // — Lumière qui suit le curseur —
    $('[data-light]').forEach((sec) => {
        const l = sec.querySelector('.m-light');
        let x = 50, y = 40, tx = 50, ty = 40;
        sec.addEventListener('pointermove', (e) => {
            const r = sec.getBoundingClientRect();
            tx = ((e.clientX - r.left) / r.width) * 100; ty = ((e.clientY - r.top) / r.height) * 100;
        });
        frames.push(() => {
            if (Math.abs(tx - x) + Math.abs(ty - y) < 0.05) return;
            x += (tx - x) * 0.07; y += (ty - y) * 0.07;
            l.style.setProperty('--x', `${x}%`); l.style.setProperty('--y', `${y}%`);
        });
    });

    let id = requestAnimationFrame(function loop(t) {
        frames.forEach((f) => f(t));
        id = requestAnimationFrame(loop);
    });
    stop = () => { cancelAnimationFrame(id); offs.forEach((o) => o()); };
}
