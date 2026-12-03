<script setup>
import { ref, computed, onMounted } from 'vue';
import axios from 'axios';

const productos = ref([]);
const buscar = ref('');
const categoria = ref('');
const cargando = ref(true);

// Al abrir la página, se piden los productos a la API
onMounted(async () => {
    const { data } = await axios.get('/productos');
    productos.value = data;
    cargando.value = false;
});

const esStockBajo = (p) => Number(p.stock) <= Number(p.stock_minimo);

// Lista de categorías sin repetir
const categorias = computed(() => [...new Set(productos.value.map((p) => p.categoria))].sort());

// Productos filtrados por el buscador y la categoría
const filtrados = computed(() => {
    const texto = buscar.value.toLowerCase();
    return productos.value.filter((p) =>
        (p.nombre.toLowerCase().includes(texto) || p.codigo.toLowerCase().includes(texto)) &&
        (categoria.value === '' || p.categoria === categoria.value)
    );
});

const totalStockBajo = computed(() => productos.value.filter(esStockBajo).length);
</script>

<template>
    <h3 class="mb-3">Inventario actual</h3>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card text-bg-primary"><div class="card-body">
                <div class="small">Productos registrados</div>
                <div class="fs-2 fw-bold">{{ productos.length }}</div>
            </div></div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card text-bg-danger"><div class="card-body">
                <div class="small">Con stock bajo</div>
                <div class="fs-2 fw-bold">{{ totalStockBajo }}</div>
            </div></div>
        </div>
    </div>

    <div class="row g-2 mb-3">
        <div class="col-md-6">
            <input v-model="buscar" class="form-control" placeholder="Buscar por código o nombre...">
        </div>
        <div class="col-md-6">
            <select v-model="categoria" class="form-select">
                <option value="">Todas las categorías</option>
                <option v-for="cat in categorias" :key="cat" :value="cat">{{ cat }}</option>
            </select>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr><th>Código</th><th>Producto</th><th>Categoría</th><th class="text-end">Existencia</th><th class="text-end">Mínimo</th><th>Estado</th></tr>
                </thead>
                <tbody>
                    <tr v-if="cargando"><td colspan="6" class="text-center text-muted py-3">Cargando...</td></tr>
                    <tr v-for="p in filtrados" :key="p.id" :class="{ 'table-danger': esStockBajo(p) }">
                        <td>{{ p.codigo }}</td>
                        <td>{{ p.nombre }}</td>
                        <td>{{ p.categoria }}</td>
                        <td class="text-end fw-bold">{{ p.stock }} {{ p.unidad_medida }}</td>
                        <td class="text-end">{{ p.stock_minimo }}</td>
                        <td>
                            <span v-if="esStockBajo(p)" class="badge bg-danger">Stock bajo</span>
                            <span v-else class="badge bg-success">Disponible</span>
                        </td>
                    </tr>
                    <tr v-if="!cargando && filtrados.length === 0">
                        <td colspan="6" class="text-center text-muted py-3">No se encontraron productos.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>