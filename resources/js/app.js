import "./bootstrap";

import Alpine from "alpinejs";
window.Alpine = Alpine;

import intersect from '@alpinejs/intersect';

Alpine.plugin(intersect);

window.Alpine = Alpine;

document.addEventListener('alpine:init', () => {
    Alpine.data('scrollReveal', () => ({
        visible: false,

        init() {
            const observer = new IntersectionObserver(([entry]) => {
                if (entry.isIntersecting) {
                    // Scrolling down: slide in
                    this.visible = true;
                } else if (entry.boundingClientRect.top > 0) {
                    // Section is below the screen (scrolled back up): slide out
                    this.visible = false;
                }
            }, { threshold: 0.2 });

            observer.observe(this.$el);
        },
    }));
});


Alpine.data('horizontalPage', () => {
    const clamp = (v, a = 0, b = 1) => Math.min(b, Math.max(a, v));
    const easeInOut = (t) => -(Math.cos(Math.PI * t) - 1) / 2; // gentle sine ease

    
    let root, sticky, track, inners = [], observer;
    let segments = [];
    let total = 0, vw = 0, vh = 0, pinTop = 0;
    let target = 0, current = 0, running = false, queued = false, lastTime = 0;

   
    const layout = () => {
        vw = sticky.clientWidth;
        vh = sticky.clientHeight;
        pinTop = parseFloat(getComputedStyle(sticky).top) || 0;
        const slide = vh * 0.9; // scroll distance for one sideways move: lower = faster

        segments = [];
        total = 0;
        inners.forEach((inner, i) => {
            let overflow = Math.max(0, inner.offsetHeight - vh);
            if (overflow < 4) overflow = 0;
            if (overflow) {
                segments.push({ type: 'y', panel: i, start: total, len: overflow });
                total += overflow;
            }
            if (i < inners.length - 1) {
                segments.push({ type: 'x', from: i, start: total, len: slide });
                total += slide;
            }
        });
        root.style.height = `${total + vh}px`;
    };

    // 0 at the start of the pinned area, `total` at the end (in pixels)
    const measure = () => {
        target = clamp(pinTop - root.getBoundingClientRect().top, 0, total);
    };

    const render = (s) => {
        const ys = inners.map(() => 0);
        let x = 0;

        segments.forEach((seg) => {
            const t = clamp((s - seg.start) / seg.len);
            if (seg.type === 'y') ys[seg.panel] = t * seg.len;
            else if (s >= seg.start) x = Math.max(x, seg.from + easeInOut(t));
        });

        track.style.transform = `translate3d(${-x * vw}px, 0, 0)`;
        inners.forEach((el, i) => {
            el.style.transform = `translate3d(0, ${-ys[i]}px, 0)`;
        });
    };

    const loop = (now) => {
        
        const SMOOTH = 6;
        const dt = Math.min((now - (lastTime || now)) / 1000, 0.05);
        lastTime = now;
        current += (target - current) * (1 - Math.exp(-SMOOTH * dt));
        if (Math.abs(target - current) < 0.3) current = target;
        render(current);
        if (current !== target) requestAnimationFrame(loop);
        else {
            running = false;
            lastTime = 0;
        }
    };

    const onScroll = () => {
        measure();
        if (!running) {
            running = true;
            requestAnimationFrame(loop);
        }
    };

    const refresh = () => {
        if (queued) return;
        queued = true;
        requestAnimationFrame(() => {
            queued = false;
            layout();
            measure();
            current = clamp(current, 0, total);
            render(current);
        });
    };

    return {
        init() {
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

            root = this.$el;
            sticky = this.$refs.sticky;
            track = this.$refs.track;
            inners = [...root.querySelectorAll('.hpage__inner')];

            root.classList.add('hpage--on');

            layout();
            measure();
            current = target;
            render(current);

            window.addEventListener('scroll', onScroll, { passive: true });
            window.addEventListener('resize', refresh);
            window.addEventListener('load', refresh);

            observer = new ResizeObserver(refresh); // re-measure when images/fonts change heights
            inners.forEach((el) => observer.observe(el));
        },

        destroy() {
            window.removeEventListener('scroll', onScroll);
            window.removeEventListener('resize', refresh);
            window.removeEventListener('load', refresh);
            if (observer) observer.disconnect();
            if (root) {
                root.classList.remove('hpage--on');
                root.style.height = '';
            }
        },
    };
});

document.addEventListener('alpine:init', () => {
    Alpine.data('scrollSlide', (direction = 'left') => ({
        progress: 0,
        ticking: false,

        init() {
            this.update();
            window.addEventListener('scroll', () => this.onScroll(), { passive: true });
            window.addEventListener('resize', () => this.onScroll());
            window.addEventListener('load', () => this.onScroll());
        },

        onScroll() {
            if (this.ticking) return;
            this.ticking = true;
            requestAnimationFrame(() => {
                this.update();
                this.ticking = false;
            });
        },

        update() {
            const rect = this.$el.getBoundingClientRect();
            const vh = window.innerHeight;

            
            const maxScroll = document.documentElement.scrollHeight - vh;
            const remaining = Math.max(0, maxScroll - window.scrollY);
            const lowestReachableTop = rect.top - remaining;

            
            const end = Math.max(vh * 0.3, lowestReachableTop);

            
            const start = Math.max(vh, end + vh * 0.5);

            const p = (start - rect.top) / (start - end);
            this.progress = Math.min(1, Math.max(0, p));
        },

        slideStyle() {
            const distance = 250; // how far off to the side it starts (px)
            const x = (1 - this.progress) * distance * (direction === 'left' ? -1 : 1);

            return `opacity: ${this.progress}; transform: translateX(${x}px); transition: transform 0.5s ease-out, opacity 0.5s ease-out;`;
        },
    }));
});

const csBgs = document.querySelectorAll('.cs-bg');
const csObserver = new IntersectionObserver((entries) => {
    entries.forEach(e => e.target.classList.toggle('is-paused', !e.isIntersecting));
});
csBgs.forEach(el => csObserver.observe(el));


document.addEventListener('DOMContentLoaded', () => {
    const items = document.querySelectorAll('.reveal');

    // Old browsers: just show everything
    if (!('IntersectionObserver' in window)) {
        items.forEach((el) => el.classList.add('is-visible'));
        return;
    }

    const groups = new Map();
    items.forEach((el) => {
        const group = el.closest('section') || el.parentElement;
        if (!groups.has(group)) groups.set(group, []);
        groups.get(group).push(el);
    });

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                const els = groups.get(entry.target) || [];
                els.forEach((el) =>
                    el.classList.toggle('is-visible', entry.isIntersecting)
                );
            });
        },
        { threshold: 0.25 } // animate when 25% of the section is visible
    );

    groups.forEach((_, group) => observer.observe(group));
});


Alpine.start();


