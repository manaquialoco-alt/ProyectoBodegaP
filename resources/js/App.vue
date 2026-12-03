<script setup>
import axios from 'axios';
import { useRouter } from 'vue-router';
import { sesion, cerrarSesion } from './sesion';

const router = useRouter();

async function salir() {
    try {
        await axios.post('/logout');
    } finally {
        cerrarSesion();
        router.push('/login');
    }
}
</script>

<template>
    <!-- Menú: solo se muestra si hay sesión -->
    <nav v-if="sesion.token" class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <router-link class="navbar-brand" to="/inventario">Bodega Hospital</router-link>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><router-link class="nav-link" active-class="active" to="/inventario">Inventario</router-link></li>
                    <li class="nav-item"><router-link class="nav-link" active-class="active" to="/productos">Productos</router-link></li>
                    <li class="nav-item"><router-link class="nav-link" active-class="active" to="/movimientos">Movimientos</router-link></li>
                </ul>
                <span class="navbar-text text-white me-3">{{ sesion.usuario?.name }}</span>
                <button class="btn btn-outline-light btn-sm" @click="salir">Salir</button>
            </div>
        </div>
    </nav>

    <main :class="sesion.token ? 'container py-4' : ''">
        <!-- Aquí se muestra la página según la ruta -->
        <router-view />
    </main>
</template>