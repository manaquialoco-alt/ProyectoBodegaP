<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

const productos = ref([]);
const mensaje = ref('');
const error = ref('');

async function cargar() {
    const { data } = await axios.get('/productos');
    productos.value = data;
}

async function eliminar(producto) {
    if (!confirm(`¿Eliminar ${producto.nombre}?`)) return;
    mensaje.value = '';
    error.value = '';
    try {
        const { data } = await axios.delete(`/productos/${producto.id}`);
        mensaje.value = data.mensaje;
        await cargar();
    } catch (e) {
       
        error.value = e.response?.data?.mensaje || 'No se pudo eliminar.';
    }
}

onMounted(cargar);
</script>

<template>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Productos</h3>
        <router-link to="/productos/nuevo" class="btn btn-primary">+ Nuevo producto</router-link>
    </div>

    <div v-if="mensaje" class="alert alert-success">{{ mensaje }}</div>
    <div v-if="error" class="alert alert-danger">{{ error }}</div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr><th>Código</th><th>Nombre</th><th>Categoría</th><th>Unidad</th><th class="text-end">Existencia</th><th class="text-end">Mínimo</th><th class="text-end">Acciones</th></tr>
                </thead>
                <tbody>
                    <tr v-for="p in productos" :key="p.id">
                        <td>{{ p.codigo }}</td>
                        <td>{{ p.nombre }}</td>
                        <td>{{ p.categoria }}</td>
                        <td>{{ p.unidad_medida }}</td>
                        <td class="text-end">{{ p.stock }}</td>
                        <td class="text-end">{{ p.stock_minimo }}</td>
                        <td class="text-end text-nowrap">
                            <router-link :to="`/productos/${p.id}/editar`" class="btn btn-sm btn-outline-primary me-1">Editar</router-link>
                            <button class="btn btn-sm btn-outline-danger" @click="eliminar(p)">Eliminar</button>
                        </td>
                    </tr>
                    <tr v-if="productos.length === 0">
                        <td colspan="7" class="text-center text-muted py-3">No hay productos registrados.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>