const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const isTouchDevice = window.matchMedia('(pointer: coarse)').matches || window.innerWidth < 1024;

const state = {
    mouse: { x: 0, y: 0 },
    smoothMouse: { x: 0, y: 0 },
};

document.addEventListener('DOMContentLoaded', () => {
    initPreloader();
    if (!prefersReducedMotion) {
        initCustomCursor();
        initMouseTracking();
        initTiltCards();
        initMagneticElements();
        initParallax();
    }
    initParticles();
    initTypingEffect();
    initScrollReveal();
    initCounters();
    initSkillBars();
    initProjectFilter();
    initMobileNav();
    initNavSpy();
    initBackToTop();
    initNavScroll();
    initScrollProgress();
    initLiveClock();
    initChat();
});

/* ── Boot preloader ── */
function initPreloader() {
    const preloader = document.getElementById('preloader');
    const bar = document.querySelector('.preloader-bar-fill');
    const text = document.getElementById('preloader-text');
    if (!preloader) return;

    document.documentElement.classList.add('is-loading');

    const steps = [
        { pct: 20, msg: 'loading neural modules...' },
        { pct: 45, msg: 'syncing portfolio data...' },
        { pct: 70, msg: 'rendering interface...' },
        { pct: 90, msg: 'establishing connection...' },
        { pct: 100, msg: 'system ready.' },
    ];

    let i = 0;
    const advance = () => {
        if (i >= steps.length) {
            setTimeout(() => {
                preloader.classList.add('is-done');
                document.documentElement.classList.remove('is-loading');
                document.querySelectorAll('.hero-stagger').forEach((el, idx) => {
                    setTimeout(() => el.classList.add('is-visible'), idx * 120);
                });
            }, 400);
            return;
        }
        const step = steps[i++];
        if (bar) bar.style.width = `${step.pct}%`;
        if (text) text.textContent = step.msg;
        setTimeout(advance, prefersReducedMotion ? 50 : 350);
    };

    setTimeout(advance, 200);
}

/* ── Custom cursor ── */
function initCustomCursor() {
    if (isTouchDevice) return;

    const dot = document.getElementById('cursor-dot');
    const ring = document.getElementById('cursor-ring');
    if (!dot || !ring) return;

    const move = () => {
        state.smoothMouse.x += (state.mouse.x - state.smoothMouse.x) * 0.18;
        state.smoothMouse.y += (state.mouse.y - state.smoothMouse.y) * 0.18;
        dot.style.transform = `translate(${state.mouse.x}px, ${state.mouse.y}px)`;
        ring.style.transform = `translate(${state.smoothMouse.x}px, ${state.smoothMouse.y}px)`;
        requestAnimationFrame(move);
    };
    move();

    document.querySelectorAll('a, button, .tilt-card, input, textarea').forEach((el) => {
        el.addEventListener('mouseenter', () => document.body.classList.add('cursor-hover'));
        el.addEventListener('mouseleave', () => document.body.classList.remove('cursor-hover'));
    });
}

function initMouseTracking() {
    document.addEventListener('mousemove', (e) => {
        state.mouse.x = e.clientX;
        state.mouse.y = e.clientY;
    });
}

/* ── 3D tilt on cards ── */
function initTiltCards() {
    document.querySelectorAll('.tilt-card').forEach((card) => {
        const inner = card.querySelector('.tilt-card-inner') || card;
        const max = 12;

        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = (e.clientX - rect.left) / rect.width - 0.5;
            const y = (e.clientY - rect.top) / rect.height - 0.5;
            card.style.transform = `perspective(800px) rotateY(${x * max}deg) rotateX(${-y * max}deg) scale3d(1.02, 1.02, 1.02)`;
            inner.style.transform = `translateZ(30px)`;
        });

        card.addEventListener('mouseleave', () => {
            card.style.transform = '';
            inner.style.transform = '';
        });
    });
}

/* ── Magnetic buttons ── */
function initMagneticElements() {
    document.querySelectorAll('.magnetic').forEach((el) => {
        el.addEventListener('mousemove', (e) => {
            const rect = el.getBoundingClientRect();
            const x = e.clientX - rect.left - rect.width / 2;
            const y = e.clientY - rect.top - rect.height / 2;
            el.style.transform = `translate(${x * 0.25}px, ${y * 0.25}px)`;
        });
        el.addEventListener('mouseleave', () => {
            el.style.transform = '';
        });
    });
}

/* ── Parallax layers ── */
function initParallax() {
    const layers = document.querySelectorAll('[data-parallax]');
    if (!layers.length) return;

    window.addEventListener('scroll', () => {
        const scrollY = window.scrollY;
        layers.forEach((el) => {
            const depth = parseFloat(el.dataset.parallax) || 0.1;
            el.style.transform = `translateY(${scrollY * depth}px)`;
        });
    }, { passive: true });
}

/* ── Enhanced particles (mouse-reactive) ── */
function initParticles() {
    const canvas = document.getElementById('particle-canvas');
    if (!canvas) return;

    const ctx = canvas.getContext('2d');
    let particles = [];
    let animationId;

    const resize = () => {
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;
    };

    const createParticles = () => {
        const count = Math.min(100, Math.floor(window.innerWidth / 16));
        particles = Array.from({ length: count }, () => ({
            x: Math.random() * canvas.width,
            y: Math.random() * canvas.height,
            vx: (Math.random() - 0.5) * 0.4,
            vy: (Math.random() - 0.5) * 0.4,
            size: Math.random() * 2 + 0.5,
            opacity: Math.random() * 0.6 + 0.15,
        }));
    };

    const draw = () => {
        ctx.clearRect(0, 0, canvas.width, canvas.height);

        particles.forEach((p, i) => {
            if (!isTouchDevice && !prefersReducedMotion) {
                const dx = state.mouse.x - p.x;
                const dy = state.mouse.y - p.y;
                const dist = Math.sqrt(dx * dx + dy * dy);
                if (dist < 150) {
                    p.vx += dx * 0.00005;
                    p.vy += dy * 0.00005;
                }
            }

            p.x += p.vx;
            p.y += p.vy;
            p.vx *= 0.99;
            p.vy *= 0.99;

            if (p.x < 0) p.x = canvas.width;
            if (p.x > canvas.width) p.x = 0;
            if (p.y < 0) p.y = canvas.height;
            if (p.y > canvas.height) p.y = 0;

            ctx.beginPath();
            ctx.arc(p.x, p.y, p.size, 0, Math.PI * 2);
            const hue = 180 + (p.x / canvas.width) * 60;
            ctx.fillStyle = `hsla(${hue}, 100%, 70%, ${p.opacity})`;
            ctx.fill();

            for (let j = i + 1; j < particles.length; j++) {
                const p2 = particles[j];
                const ddx = p.x - p2.x;
                const ddy = p.y - p2.y;
                const dist = Math.sqrt(ddx * ddx + ddy * ddy);
                if (dist < 130) {
                    ctx.beginPath();
                    ctx.moveTo(p.x, p.y);
                    ctx.lineTo(p2.x, p2.y);
                    ctx.strokeStyle = `rgba(0, 240, 255, ${0.1 * (1 - dist / 130)})`;
                    ctx.stroke();
                }
            }
        });

        animationId = requestAnimationFrame(draw);
    };

    resize();
    createParticles();
    draw();

    window.addEventListener('resize', () => { resize(); createParticles(); });
    document.addEventListener('visibilitychange', () => {
        if (document.hidden) cancelAnimationFrame(animationId);
        else draw();
    });
}

function initTypingEffect() {
    const el = document.getElementById('typing-role');
    if (!el) return;
    const roles = JSON.parse(el.dataset.roles || '[]');
    if (!roles.length) return;

    let roleIndex = 0, charIndex = 0, deleting = false;

    const tick = () => {
        const current = roles[roleIndex];
        if (!deleting) {
            el.textContent = current.slice(0, ++charIndex);
            if (charIndex === current.length) { deleting = true; setTimeout(tick, 2200); return; }
            setTimeout(tick, 70 + Math.random() * 40);
        } else {
            el.textContent = current.slice(0, --charIndex);
            if (charIndex === 0) { deleting = false; roleIndex = (roleIndex + 1) % roles.length; }
            setTimeout(tick, 35);
        }
    };

    setTimeout(tick, 1200);
}

function initScrollReveal() {
    const elements = document.querySelectorAll('.reveal, .reveal-left, .reveal-scale, .hero-stagger');
    if (!elements.length) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                const delay = parseInt(entry.target.dataset.revealDelay || '0', 10);
                setTimeout(() => entry.target.classList.add('is-visible'), delay);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1, rootMargin: '0px 0px -30px 0px' });

    elements.forEach((el) => observer.observe(el));
}

function initCounters() {
    document.querySelectorAll('[data-counter]').forEach((el) => {
        const observer = new IntersectionObserver((entries) => {
            if (!entries[0].isIntersecting) return;
            const target = parseInt(el.dataset.counter, 10);
            const suffix = el.dataset.suffix || '';
            const start = performance.now();
            const step = (now) => {
                const p = Math.min((now - start) / 1800, 1);
                el.textContent = Math.floor(target * (1 - Math.pow(1 - p, 4))) + suffix;
                if (p < 1) requestAnimationFrame(step);
            };
            requestAnimationFrame(step);
            observer.unobserve(el);
        }, { threshold: 0.5 });
        observer.observe(el);
    });
}

function initSkillBars() {
    document.querySelectorAll('.skill-bar-fill').forEach((bar) => {
        const observer = new IntersectionObserver((entries) => {
            if (entries[0].isIntersecting) { bar.classList.add('is-visible'); observer.unobserve(bar); }
        }, { threshold: 0.3 });
        observer.observe(bar);
    });
}

function initProjectFilter() {
    const buttons = document.querySelectorAll('[data-project-filter]');
    const cards = document.querySelectorAll('[data-project-card]');
    if (!buttons.length) return;

    buttons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const filter = btn.dataset.projectFilter;
            buttons.forEach((b) => {
                b.classList.toggle('bg-cyan-500/20', b === btn);
                b.classList.toggle('border-cyan-400/50', b === btn);
                b.classList.toggle('text-cyan-300', b === btn);
                b.classList.toggle('border-white/10', b !== btn);
                b.classList.toggle('text-slate-400', b !== btn);
            });

            cards.forEach((card, i) => {
                const show = filter === 'all' || (filter === 'featured' && card.dataset.featured === '1');
                if (show) {
                    card.classList.remove('project-card-hidden', 'is-hiding');
                    card.style.transitionDelay = `${i * 80}ms`;
                    requestAnimationFrame(() => card.classList.add('is-visible'));
                } else {
                    card.classList.add('is-hiding');
                    setTimeout(() => card.classList.add('project-card-hidden'), 500);
                }
            });
        });
    });
}

function initMobileNav() {
    const toggle = document.getElementById('mobile-menu-toggle');
    const menu = document.getElementById('mobile-menu');
    if (!toggle || !menu) return;

    toggle.addEventListener('click', () => {
        const hidden = menu.classList.toggle('hidden');
        toggle.setAttribute('aria-expanded', String(!hidden));
    });
    menu.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
            menu.classList.add('hidden');
            toggle.setAttribute('aria-expanded', 'false');
        });
    });
}

function initNavSpy() {
    const sections = document.querySelectorAll('section[id]');
    const links = document.querySelectorAll('[data-nav-link]');
    if (!sections.length) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                links.forEach((link) => {
                    link.classList.toggle('nav-link-active', link.getAttribute('href') === `#${entry.target.id}`);
                });
            }
        });
    }, { threshold: 0.3, rootMargin: '-15% 0px -65% 0px' });

    sections.forEach((s) => observer.observe(s));
}

function initBackToTop() {
    const btn = document.getElementById('back-to-top');
    if (!btn) return;

    window.addEventListener('scroll', () => {
        const show = window.scrollY > 400;
        btn.classList.toggle('opacity-0', !show);
        btn.classList.toggle('pointer-events-none', !show);
        btn.classList.toggle('translate-y-4', !show);
    }, { passive: true });

    btn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
}

function initNavScroll() {
    const header = document.getElementById('site-header');
    if (!header) return;

    window.addEventListener('scroll', () => {
        header.classList.toggle('nav-scrolled', window.scrollY > 60);
    }, { passive: true });
}

function initScrollProgress() {
    const bar = document.getElementById('scroll-progress');
    if (!bar) return;

    window.addEventListener('scroll', () => {
        const doc = document.documentElement;
        const pct = (window.scrollY / (doc.scrollHeight - doc.clientHeight)) * 100;
        bar.style.width = `${pct}%`;
    }, { passive: true });
}

function initLiveClock() {
    const el = document.getElementById('live-clock');
    if (!el) return;

    const tick = () => {
        const now = new Date();
        el.textContent = now.toLocaleTimeString('en-PH', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        requestAnimationFrame(() => setTimeout(tick, 1000));
    };
    tick();
}

/* ── AI Chat widget ── */
function initChat() {
    const widget = document.getElementById('chat-widget');
    if (!widget) return;

    const toggle = document.getElementById('chat-toggle');
    const panel = document.getElementById('chat-panel');
    const form = document.getElementById('chat-form');
    const input = document.getElementById('chat-input');
    const messages = document.getElementById('chat-messages');
    const typing = document.getElementById('chat-typing');
    const clearBtn = document.getElementById('chat-clear');
    const sendBtn = document.getElementById('chat-send');
    const chatUrl = widget.dataset.chatUrl;
    const clearUrl = widget.dataset.clearUrl;
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content
        || form?.querySelector('input[name="_token"]')?.value;

    const iconOpen = toggle?.querySelector('.chat-toggle-icon-open');
    const iconClose = toggle?.querySelector('.chat-toggle-icon-close');

    toggle?.addEventListener('click', () => {
        const open = panel.classList.toggle('hidden');
        widget.classList.toggle('is-open', !open);
        toggle.setAttribute('aria-expanded', String(!open));
        iconOpen?.classList.toggle('hidden', !open);
        iconClose?.classList.toggle('hidden', open);
        if (!open) input?.focus();
    });

    clearBtn?.addEventListener('click', async () => {
        try {
            await fetch(clearUrl, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrf, Accept: 'application/json' },
            });
            messages.innerHTML = '';
            appendBot("Chat cleared! Ask me anything about Paul's portfolio.");
        } catch { /* silent */ }
    });

    form?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const text = input.value.trim();
        if (!text) return;

        appendUser(text);
        input.value = '';
        sendBtn.disabled = true;
        typing?.classList.remove('hidden');

        try {
            const res = await fetch(chatUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    Accept: 'application/json',
                },
                body: JSON.stringify({ message: text }),
            });

            const data = await res.json();

            if (!res.ok) {
                throw new Error(data.message || 'Request failed');
            }

            appendBot(data.reply);
        } catch (err) {
            appendBot("Sorry, I couldn't connect right now. Try again or use the contact form!");
        } finally {
            typing?.classList.add('hidden');
            sendBtn.disabled = false;
            input.focus();
        }
    });

    function appendUser(text) {
        const div = document.createElement('div');
        div.className = 'chat-bubble chat-bubble-user';
        div.textContent = text;
        messages.appendChild(div);
        scrollChat();
    }

    function appendBot(text) {
        const div = document.createElement('div');
        div.className = 'chat-bubble chat-bubble-bot';
        div.innerHTML = formatChatReply(text);
        messages.appendChild(div);
        scrollChat();
    }

    function scrollChat() {
        messages.scrollTop = messages.scrollHeight;
    }

    function formatChatReply(text) {
        return text
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
            .replace(/\n/g, '<br>');
    }
}
