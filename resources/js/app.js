import './bootstrap';
import * as Turbo from './turbo.js';
import Alpine from 'alpinejs';
import persist from '@alpinejs/persist';

Alpine.plugin(persist);
window.Alpine = Alpine;
window.Turbo = Turbo;

// Turbo Drive + Alpine.js 3 Lifecycle Integration
let alpineStarted = false;

document.addEventListener('turbo:before-render', () => {
    if (window.Alpine) {
        window.Alpine.destroyTree(document.body);
    }
});

document.addEventListener('turbo:render', () => {
    if (window.Alpine) {
        window.Alpine.initTree(document.body);
    }
});

document.addEventListener('turbo:load', () => {
    if (!alpineStarted) {
        window.Alpine.start();
        alpineStarted = true;
    } else if (window.Alpine) {
        window.Alpine.initTree(document.body);
    }
});

// Camera and Location Watcher Cleanup on Page Transition
document.addEventListener('turbo:before-visit', () => {
    // Stop any active camera streams so camera LED turns off cleanly
    const videos = document.querySelectorAll('video');
    videos.forEach(v => {
        if (v.srcObject && typeof v.srcObject.getTracks === 'function') {
            v.srcObject.getTracks().forEach(t => t.stop());
            v.srcObject = null;
        }
    });

    // Clear any global geolocation watchers if active
    if (window.siapelGeoWatchId) {
        navigator.geolocation.clearWatch(window.siapelGeoWatchId);
        window.siapelGeoWatchId = null;
    }
});
