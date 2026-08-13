import './bootstrap'
import { createApp } from 'vue'
import welcome from './pages/welcome.vue'
import protect from './pages/protect.vue'
import navbar from './components/navbar.vue'
import AuthModal from './components/AuthModal.vue';

const app = createApp({});
app.component('auth-modal', AuthModal);
app.mount('#app');


createApp(welcome).mount('#app')
createApp(protect).mount('#apps')
createApp(navbar).mount('#nav')

