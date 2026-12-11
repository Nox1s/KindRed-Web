/**
 * KindRed — Blood Abyss Frontend Engine (ES6+)
 */
(() => {
    'use strict';

    const toast = document.getElementById('copyToast');
    const toastText = document.getElementById('copyToastText');
    let toastTimer = null;

    const showToast = (msg) => {
        if (!toast) return;
        if (toastText && msg) toastText.textContent = msg;
        toast.classList.add('is-shown');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.remove('is-shown'), 2200);
    };

    const writeClipboard = async (value) => {
        if (navigator.clipboard && window.isSecureContext) {
            try { await navigator.clipboard.writeText(value); return true; } catch (_) {}
        }
        const ta = document.createElement('textarea');
        ta.value = value; ta.style.position = 'fixed'; ta.style.opacity = '0';
        document.body.appendChild(ta); ta.select();
        try { document.execCommand('copy'); return true; } finally { document.body.removeChild(ta); }
    };

    const initSpotlight = () => {
        if (window.matchMedia('(pointer: coarse)').matches) return;
        const sel = '.spotlight-card, .rank-card, .vote-card, .bento-link';
        document.addEventListener('pointermove', (e) => {
            const card = e.target.closest(sel);
            if (!card) return;
            const r = card.getBoundingClientRect();
            card.style.setProperty('--mx', `${e.clientX - r.left}px`);
            card.style.setProperty('--my', `${e.clientY - r.top}px`);
        }, { passive: true });
    };

    const initReveal = () => {
        const items = document.querySelectorAll('[data-reveal]');
        if (!items.length) return;
        if (!('IntersectionObserver' in window)) { items.forEach((el) => el.classList.add('is-revealed')); return; }
        const io = new IntersectionObserver((entries) => {
            entries.forEach((en) => {
                if (en.isIntersecting) { en.target.classList.add('is-revealed'); io.unobserve(en.target); }
            });
        }, { threshold: 0.12 });
        items.forEach((el) => io.observe(el));
    };

    const initDrawer = () => {
        const btn = document.querySelector('[data-nav-toggle]');
        const drawer = document.getElementById('mobileDrawer');
        if (!btn || !drawer) return;
        const close = () => { drawer.classList.remove('is-open'); btn.setAttribute('aria-expanded', 'false'); };
        btn.addEventListener('click', (e) => { e.stopPropagation(); btn.setAttribute('aria-expanded', String(drawer.classList.toggle('is-open'))); });
        document.addEventListener('click', (e) => { if (!drawer.contains(e.target) && !btn.contains(e.target)) close(); });
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape') close(); });
    };

    const initCopy = () => {
        document.addEventListener('click', async (e) => {
            const btn = e.target.closest('[data-copy]');
            if (!btn) return;
            const val = btn.getAttribute('data-copy');
            const label = btn.getAttribute('data-copied-label') || 'Copied!';
            if (!val) return;
            await writeClipboard(val);
            showToast(`${label} (${val})`);
        });
    };

    const initTelemetry = () => {
        const navDots = document.querySelectorAll('[data-nav-dot]');
        const navCounts = document.querySelectorAll('[data-nav-online]');
        const grid = document.getElementById('telemetryGrid');

        const poll = async () => {
            const ctrl = new AbortController();
            const t = setTimeout(() => ctrl.abort(), 5000);
            try {
                const res = await fetch('/api/status', { signal: ctrl.signal });
                if (!res.ok) throw new Error('HTTP');
                const data = await res.json();
                const isOnline = Boolean(data.online);
                const cur = Number(data.players?.online ?? 0);
                const max = Number(data.players?.max ?? 0);

                navDots.forEach((d) => { d.classList.toggle('online', isOnline); d.classList.toggle('offline', !isOnline); });
                navCounts.forEach((c) => { c.textContent = isOnline ? String(cur) : '0'; });

                if (grid) {
                    const stEl = document.getElementById('statStatus');
                    const plEl = document.getElementById('statPlayers');
                    const pgEl = document.getElementById('statPing');
                    const vrEl = document.getElementById('statVersion');
                    const bar  = document.getElementById('statFillBar');

                    if (stEl) {
                        stEl.textContent = isOnline ? (grid.dataset.onlineLabel || 'Online') : (grid.dataset.offlineLabel || 'Offline');
                        stEl.style.color = isOnline ? 'var(--emerald)' : '#fda4af';
                    }
                    if (plEl) plEl.textContent = `${cur} / ${max}`;
                    if (pgEl) pgEl.textContent = data.latency_ms ? `${data.latency_ms} ms` : (isOnline ? '< 45 ms' : '—');
                    if (vrEl && data.version) vrEl.textContent = data.version;
                    if (bar) {
                        const pct = max > 0 ? Math.max(8, Math.min(100, Math.round((cur / max) * 100))) : (isOnline ? 15 : 0);
                        bar.style.width = `${pct}%`;
                    }
                }
            } catch (_) {
                navDots.forEach((d) => d.classList.add('offline'));
            } finally {
                clearTimeout(t);
            }
        };
        poll();
        setInterval(poll, 45000);
    };

    const initEmbers = () => {
        const canvas = document.getElementById('emberCanvas');
        if (!canvas || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        const ctx = canvas.getContext('2d');
        if (!ctx) return;

        let w = 0, h = 0, raf = null;
        const resize = () => { w = canvas.width = window.innerWidth; h = canvas.height = window.innerHeight; };
        resize();
        window.addEventListener('resize', resize, { passive: true });

        const embers = Array.from({ length: Math.min(52, Math.floor(w / 28)) }, () => ({
            x: Math.random() * w, y: Math.random() * h,
            r: Math.random() * 2.1 + 0.6,
            vx: (Math.random() - 0.5) * 0.35, vy: -Math.random() * 0.55 - 0.15,
            a: Math.random() * 0.55 + 0.15,
        }));

        const draw = () => {
            ctx.clearRect(0, 0, w, h);
            for (const p of embers) {
                p.x += p.vx; p.y += p.vy;
                if (p.y < -10) { p.y = h + 10; p.x = Math.random() * w; }
                if (p.x < -10) p.x = w + 10;
                if (p.x > w + 10) p.x = -10;
                // Fade embers deeper into the black abyss at the bottom
                const fade = Math.max(0.05, 1 - (p.y / h) * 0.85);
                ctx.beginPath();
                ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
                ctx.fillStyle = `rgba(255, 42, 75, ${p.a * fade})`;
                ctx.fill();
            }
            raf = requestAnimationFrame(draw);
        };

        document.addEventListener('visibilitychange', () => {
            if (document.hidden && raf) { cancelAnimationFrame(raf); raf = null; }
            else if (!document.hidden && !raf) { draw(); }
        });
        draw();
    };

    const initTabs = () => {
        const tabs = document.querySelectorAll('[data-tab-target]');
        if (!tabs.length) return;
        const activate = (id) => {
            tabs.forEach((b) => b.classList.toggle('is-active', b.dataset.tabTarget === id));
            document.querySelectorAll('[data-tab-panel]').forEach((p) => p.classList.toggle('is-active', p.dataset.tabPanel === id));
        };
        tabs.forEach((b) => b.addEventListener('click', () => { activate(b.dataset.tabTarget); history.replaceState(null, '', '#' + b.dataset.tabTarget); }));
        const hash = window.location.hash.replace('#', '');
        if (hash && document.querySelector(`[data-tab-panel="${CSS.escape(hash)}"]`)) activate(hash);
    };

    const initFaq = () => {
        const root = document.getElementById('faqRoot');
        if (!root) return;
        let currentCat = 'all';
        const input = document.getElementById('faqSearch');
        const clear = document.getElementById('faqClear');
        const empty = document.getElementById('faqEmpty');

        root.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-faq-toggle]');
            if (!btn) return;
            const card = btn.closest('.faq-card');
            btn.setAttribute('aria-expanded', String(card.classList.toggle('is-open')));
        });

        const filter = () => {
            const q = (input?.value || '').trim().toLowerCase();
            clear?.classList.toggle('is-visible', q.length > 0);
            let total = 0;
            root.querySelectorAll('.faq-group').forEach((grp) => {
                const catOk = currentCat === 'all' || grp.dataset.category === currentCat;
                let count = 0;
                grp.querySelectorAll('.faq-card').forEach((card) => {
                    const ok = catOk && (!q || card.textContent.toLowerCase().includes(q));
                    card.hidden = !ok;
                    if (ok) count++;
                });
                grp.hidden = count === 0;
                total += count;
            });
            if (empty) empty.hidden = total > 0;
        };

        document.querySelectorAll('[data-faq-cat]').forEach((chip) => {
            chip.addEventListener('click', () => {
                currentCat = chip.dataset.faqCat || 'all';
                document.querySelectorAll('[data-faq-cat]').forEach((c) => c.classList.toggle('is-active', c === chip));
                filter();
            });
        });
        input?.addEventListener('input', filter);
        clear?.addEventListener('click', () => { if (input) input.value = ''; filter(); input?.focus(); });
    };

    const initCookies = () => {
        const bar = document.getElementById('cookieBanner');
        const modal = document.getElementById('cookieModal');
        if (!bar) return;
        const key = 'kindred_abyss_cookies';
        if (!localStorage.getItem(key)) bar.classList.add('is-visible');
        const commit = (analytics) => {
            localStorage.setItem(key, JSON.stringify({ necessary: true, analytics, ts: Date.now() }));
            bar.classList.remove('is-visible');
            modal?.classList.remove('is-visible');
        };
        document.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-cookie-action]');
            if (!btn) return;
            const act = btn.dataset.cookieAction;
            if (act === 'accept') commit(true);
            if (act === 'open') modal?.classList.add('is-visible');
            if (act === 'close') modal?.classList.remove('is-visible');
            if (act === 'save') commit(Boolean(document.getElementById('cookieAnalytics')?.checked));
        });
    };

    const init404 = () => {
        const el = document.getElementById('timer404');
        if (!el) return;
        let s = parseInt(el.textContent, 10) || 5;
        const id = setInterval(() => { s -= 1; el.textContent = String(Math.max(0, s)); if (s <= 0) { clearInterval(id); window.location.href = '/'; } }, 1000);
    };

    document.addEventListener('DOMContentLoaded', () => {
        initSpotlight(); initReveal(); initDrawer(); initCopy();
        initTelemetry(); initEmbers(); initTabs(); initFaq(); initCookies(); init404();
    });
})();
