import './bootstrap';
import { initMotion } from './motion';

// Les modules sont différés : le DOM est prêt ici.
initMotion();
// Nouvelle page injectée par Swup
document.addEventListener('swup-navigation', () => initMotion());
