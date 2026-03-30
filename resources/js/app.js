import components from './components.js';
import { createApp } from 'vue';

import '../css/main.css';

const app = createApp({});

components(app);

app.mount('#app');

setTimeout(() => document.documentElement.classList.add('transitions'), 250);
document.documentElement.className = document.documentElement.className.replace(
    'no-js',
    'js',
);
