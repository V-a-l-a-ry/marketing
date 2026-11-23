import "./bootstrap";

import Alpine from "alpinejs";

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
Alpine.start();


