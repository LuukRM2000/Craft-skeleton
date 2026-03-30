import components from './components.js';
import { createApp } from 'vue';

import '../css/main.css';

const app = createApp({});

components(app);

app.mount('#app');

document.querySelectorAll('[data-slider-root]').forEach((root) => {
    const track = root.querySelector('[data-slider-track]');
    const prev = root.querySelector('[data-slider-prev]');
    const next = root.querySelector('[data-slider-next]');

    if (!track) {
        return;
    }

    const getScrollAmount = () => {
        const firstSlide = track.querySelector('.snap-start');
        if (!firstSlide) {
            return track.clientWidth;
        }

        const styles = window.getComputedStyle(track.firstElementChild ?? firstSlide);
        const gap = parseFloat(styles.columnGap || styles.gap || '0');

        return firstSlide.getBoundingClientRect().width + gap;
    };

    prev?.addEventListener('click', () => {
        track.scrollBy({ left: -getScrollAmount(), behavior: 'smooth' });
    });

    next?.addEventListener('click', () => {
        track.scrollBy({ left: getScrollAmount(), behavior: 'smooth' });
    });
});

setTimeout(() => document.documentElement.classList.add('transitions'), 250);
document.documentElement.className = document.documentElement.className.replace(
    'no-js',
    'js',
);
