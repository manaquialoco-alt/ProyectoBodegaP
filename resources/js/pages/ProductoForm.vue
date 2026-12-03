<script setup>
import { ref, computed, onMounted } from 'vue';
import axios from 'axios';
import { useRoute, useRouter } from 'vue-router';

const route = useRoute();
const router = useRouter();


const id = route.params.id;
const editando = computed(() => !!id);

const producto = ref({
    codigo: '',
    nombre: '',
    categoria: '',
    unidad_medida: '',
    stock: 0,
    stock_minimo: 0,
});
const errores = ref({});
const guardando = ref(false);

onMounted(async () => {
    if (editando.value) {
        const { data } = await axios.get(`/productos/${id}`);
        producto.value = data;
    }
});

async function guardar() {
    errores.value = {};
    guardando.value = true;
    try {
        if (editando.value) {
           
            const { stock, ...datos } = producto.value;
            await axios.put(`/productos/${id}`, datos);
        } else {
            await axios.post('/productos', producto.value);
        }
        router.push('/productos');
    } catch (e) {
     
        errores.value = e.response?.data?.errors || { general: ['No se pudo guardar.'] };
    } finally {
        guardando.value = false;
    }
}
</script>

<template>
    <h3 class="mb-3">{{ editando ? 'Editar producto' : 'Nuevo producto' }}</h3>

    <div v-if="Object.keys(errores).length" class="alert alert-danger">
        <ul class="mb-0">
            <li v-for="(lista, campo) in errores" :key="campo">{{ lista[0] }}</li>
        </ul>
    </div>

    <div class="card">
        <div class="card-body">
            <form @submit.prevent="guardar">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Código *</label>
                        <input v-model="producto.codigo" class="form-control" placeholder="Ej. CEM-001" required>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label">Nombre *</label>
                        <input v-model="producto.nombre" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Categoría *</label>
                        <input v-model="producto.categoria" class="form-control" list="categorias" required>
                        <datalist id="categorias">
                            <option value="Cemento y agregados" /><option value="Acero" /><option value="Eléctrico" />
                            <option value="Plomería" /><option value="Acabados" /><option value="Madera" />
                        </datalist>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Unidad de medida *</label>
                        <input v-model="producto.unidad_medida" class="form-control" list="unidades" required>
                        <datalist id="unidades">
                            <option value="bolsa" /><option value="unidad" /><option value="varilla" /><option value="m³" />
                            <option value="galón" /><option value="libra" /><option value="rollo" /><option value="lámina" />
                        </datalist>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Existencia inicial *</label>
                        <input v-model="producto.stock" type="number" step="0.01" min="0" class="form-control" :disabled="editando" required>
                        <small v-if="editando" class="text-muted">La existencia cambia con entradas y salidas.</small>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Stock mínimo *</label>
                        <input v-model="producto.stock_minimo" type="number" step="0.01" min="0" class="form-control" required>
                    </div>
                </div>

                <div class="mt-4">
                    <button class="btn btn-primary" :disabled="guardando">{{ guardando ? 'Guardando...' : 'Guardar' }}</button>
                    <router-link to="/productos" class="btn btn-secondary ms-2">Cancelar</router-link>
                </div>
            </form>
        </div>
    </div>
</template>