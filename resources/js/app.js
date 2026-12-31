import Alpine from 'alpinejs';
import { initHeroSlider, initTypewriter } from './hero-slider';

window.Alpine = Alpine;

Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    initHeroSlider();
    initTypewriter();
});
