<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import { sesion } from '../sesion';

const productos = ref([]);
const movimientos = ref([]);
const filtroTipo = ref('');
const mensaje = ref('');
const error = ref('');
const guardando = ref(false);

const hoy = new Date().toLocaleDateString('en-CA'); 

const nuevo = ref({
    producto_id: '',
    tipo: 'entrada',
    cantidad: '',
    fecha: hoy,
    detalle: '',
});

async function cargarProductos() {
    const { data } = await axios.get('/productos');
    productos.value = data;
}

async function cargarMovimientos() {
    const { data } = await axios.get('/movimientos', {
        params: filtroTipo.value ? { tipo: filtroTipo.value } : {},
    });
    movimientos.value = data;
}

async function registrar() {
    mensaje.value = '';
    error.value = '';
    guardando.value = true;
    try {
        const { data } = await axios.post('/movimientos', {
            ...nuevo.value,
            user_id: sesion.usuario.id,
        });
        mensaje.value = `${data.mensaje}. Existencia actual: ${data.stock_actual}`;
        nuevo.value.cantidad = '';
        nuevo.value.detalle = '';
        await Promise.all([cargarProductos(), cargarMovimientos()]);
    } catch (e) {
       
        const errores = e.response?.data?.errors;
        error.value = errores ? Object.values(errores)[0][0] : (e.response?.data?.mensaje || 'No se pudo registrar.');
    } finally {
        guardando.value = false;
    }
}

const fecha = (f) => f.substring(0, 10).split('-').reverse().join('/');

onMounted(() => {
    cargarProductos();
    cargarMovimientos();
});
</script>

<template>
    <h3 class="mb-3">Entradas y salidas</h3>

    <div v-if="mensaje" class="alert alert-success">{{ mensaje }}</div>
    <div v-if="error" class="alert alert-danger">{{ error }}</div>

    <div class="card mb-4">
        <div class="card-body">
            <form @submit.prevent="registrar">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Producto *</label>
                        <select v-model="nuevo.producto_id" class="form-select" required>
                            <option value="">-- Seleccione --</option>
                            <option v-for="p in productos" :key="p.id" :value="p.id">
                                {{ p.codigo }} - {{ p.nombre }} (hay {{ p.stock }} {{ p.unidad_medida }})
                            </option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Tipo *</label>
                        <select v-model="nuevo.tipo" class="form-select">
                            <option value="entrada">Entrada</option>
                            <option value="salida">Salida</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Cantidad *</label>
                        <input v-model="nuevo.cantidad" type="number" step="0.01" min="0.01" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Fecha *</label>
                        <input v-model="nuevo.fecha" type="date" :max="hoy" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">{{ nuevo.tipo === 'entrada' ? 'Proveedor' : 'Destino (área de la obra)' }}</label>
                        <input v-model="nuevo.detalle" class="form-control" :placeholder="nuevo.tipo === 'entrada' ? 'Ej. Cementos del Norte' : 'Ej. Área de quirófanos'">
                    </div>
                </div>
                <button class="btn mt-3" :class="nuevo.tipo === 'entrada' ? 'btn-success' : 'btn-warning'" :disabled="guardando">
                    {{ guardando ? 'Guardando...' : (nuevo.tipo === 'entrada' ? 'Registrar entrada' : 'Registrar salida') }}
                </button>
            </form>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-2">
        <h5 class="mb-0">Historial</h5>
        <select v-model="filtroTipo" class="form-select w-auto" @change="cargarMovimientos">
            <option value="">Entradas y salidas</option>
            <option value="entrada">Solo entradas</option>
            <option value="salida">Solo salidas</option>
        </select>
    </div>
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr><th>Fecha</th><th>Producto</th><th>Tipo</th><th class="text-end">Cantidad</th><th>Proveedor / Destino</th></tr>
                </thead>
                <tbody>
                    <tr v-for="m in movimientos" :key="m.id">
                        <td>{{ fecha(m.fecha) }}</td>
                        <td>{{ m.producto?.nombre }}</td>
                        <td>
                            <span class="badge" :class="m.tipo === 'entrada' ? 'bg-success' : 'bg-warning text-dark'">{{ m.tipo }}</span>
                        </td>
                        <td class="text-end">{{ m.tipo === 'entrada' ? '+' : '-' }}{{ m.cantidad }} {{ m.producto?.unidad_medida }}</td>
                        <td>{{ m.detalle }}</td>
                    </tr>
                    <tr v-if="movimientos.length === 0">
                        <td colspan="5" class="text-center text-muted py-3">No hay movimientos registrados.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>