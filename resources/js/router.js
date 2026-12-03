import { createRouter, createWebHistory } from 'vue-router';
import { sesion } from './sesion';

import Login from './pages/Login.vue';
import Inventario from './pages/Inventario.vue';
import Productos from './pages/Productos.vue';
import ProductoForm from './pages/ProductoForm.vue';
import Movimientos from './pages/Movimientos.vue';

const routes = [
    { path: '/', redirect: '/inventario' },
    { path: '/login', component: Login, meta: { publica: true } },
    { path: '/inventario', component: Inventario },
    { path: '/productos', component: Productos },
    { path: '/productos/nuevo', component: ProductoForm },
    { path: '/productos/:id/editar', component: ProductoForm },
    { path: '/movimientos', component: Movimientos },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

// Guardia: si no hay sesión, solo se puede ver el login
router.beforeEach((to) => {
    if (!to.meta.publica && !sesion.token) {
        return '/login';
    }
    if (to.path === '/login' && sesion.token) {
        return '/inventario';
    }
});

export default router;