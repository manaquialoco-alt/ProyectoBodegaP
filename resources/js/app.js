import './bootstrap';
import 'bootstrap/dist/css/bootstrap.min.css';
import 'bootstrap';

import { createApp } from 'vue';
import App from './App.vue';
import router from './router';

// Crea la aplicación Vue, le agrega el router y la monta en <div id="app">
createApp(App).use(router).mount('#app');