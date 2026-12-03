<script setup>
import { ref } from 'vue';
import axios from 'axios';
import { useRouter } from 'vue-router';
import { iniciarSesion } from '../sesion';

const router = useRouter();
const email = ref('');
const password = ref('');
const error = ref('');
const cargando = ref(false);

async function ingresar() {
    error.value = '';
    cargando.value = true;
    try {
        const { data } = await axios.post('/login', {
            email: email.value,
            password: password.value,
        });
        iniciarSesion(data.token, data.usuario);
        router.push('/inventario');
    } catch (e) {
        error.value = e.response?.data?.mensaje || e.response?.data?.message || 'No se pudo iniciar sesión.';
    } finally {
        cargando.value = false;
    }
}
</script>

<template>
    <div class="bg-dark d-flex align-items-center min-vh-100">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-11 col-sm-8 col-md-5 col-lg-4">
                    <div class="card shadow">
                        <div class="card-body p-4">
                            <h4 class="text-center mb-1">Bodega Hospital</h4>
                            <p class="text-center text-muted mb-4">Control de inventario de materiales</p>

                            <div v-if="error" class="alert alert-danger py-2">{{ error }}</div>

                            <form @submit.prevent="ingresar">
                                <div class="mb-3">
                                    <label class="form-label">Correo electrónico</label>
                                    <input v-model="email" type="email" class="form-control" required autofocus>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Contraseña</label>
                                    <input v-model="password" type="password" class="form-control" required>
                                </div>
                                <button class="btn btn-primary w-100" :disabled="cargando">
                                    {{ cargando ? 'Ingresando...' : 'Ingresar' }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>