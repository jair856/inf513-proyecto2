<template>
    <div class="buscador-container" ref="containerRef">
        <div class="input-group">
            <span class="input-group-text bg-white"
                ><i class="bi bi-search text-muted"></i
            ></span>
            <input
                :id="inputId"
                type="text"
                class="form-control"
                :aria-label="inputId ? undefined : 'Buscar docente'"
                :placeholder="placeholder || 'Buscar por nombre o registro...'"
                v-model="query"
                @input="onInput"
                @focus="onFocus"
            />
            <button
                v-if="query"
                class="btn btn-outline-secondary"
                type="button"
                @click="clearSearch"
                title="Limpiar búsqueda"
                aria-label="Limpiar búsqueda"
            >
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <!-- Dropdown de sugerencias autocompletadas -->
        <div
            v-if="showDropdown && results.length > 0"
            class="dropdown-menu show w-100 search-dropdown shadow-lg p-0"
        >
            <button
                v-for="docente in results"
                :key="docente.id"
                type="button"
                class="dropdown-item py-2 px-3 border-bottom text-start"
                @click="selectDocente(docente)"
            >
                <div
                    class="d-flex justify-content-between align-items-center mb-1"
                >
                    <span class="fw-bold text-navy doc-name"
                        >{{ docente.nombres }} {{ docente.apellidos }}</span
                    >
                    <span class="badge bg-primary font-monospace px-2 py-1"
                        >Reg: {{ docente.codigo_docente }}</span
                    >
                </div>
                <div
                    class="text-secondary small d-flex gap-2 align-items-center flex-wrap"
                >
                    <span
                        ><i class="bi bi-mortarboard text-secondary me-1"></i
                        >{{ docente.carrera }}</span
                    >
                </div>
            </button>
        </div>

        <div
            v-if="loading"
            class="text-muted small mt-1"
            role="status"
            aria-live="polite"
        >
            <span class="spinner-border spinner-border-sm me-1"></span> Buscando
            por nombre completo o registro...
        </div>

        <div
            v-if="mensaje && !loading"
            class="buscador-mensaje"
            :class="{ 'buscador-mensaje--error': mensaje === 'error' }"
            role="status"
            aria-live="polite"
        >
            <span v-if="mensaje === 'corto'"
                >Escribe al menos 2 letras para buscar.</span
            >
            <span v-else-if="mensaje === 'vacio'"
                >No se encontró ningún docente con ese nombre o registro.</span
            >
            <span v-else-if="mensaje === 'error'"
                >No se pudo buscar. Revisa tu conexión e intenta de nuevo.</span
            >
        </div>
    </div>
</template>

<script setup lang="ts">
import { ref, onMounted, onUnmounted } from 'vue';
import { api } from '@/stores/auth';

defineProps<{
    inputId?: string;
    placeholder?: string;
}>();

const emit = defineEmits<{
    (e: 'select', docente: any): void;
    (e: 'clear'): void;
}>();

const containerRef = ref<HTMLElement | null>(null);
const query = ref('');
const results = ref<any[]>([]);
const showDropdown = ref(false);
const loading = ref(false);
const mensaje = ref<'' | 'corto' | 'vacio' | 'error'>('');
let debounceTimer: any = null;

const onFocus = () => {
    if (results.value.length > 0) {
        showDropdown.value = true;
    }
};

const onInput = () => {
    if (debounceTimer) {
        clearTimeout(debounceTimer);
    }

    mensaje.value = '';

    const term = query.value.trim();

    if (term.length === 0) {
        results.value = [];
        showDropdown.value = false;

        return;
    }

    if (term.length === 1) {
        results.value = [];
        showDropdown.value = false;
        mensaje.value = 'corto';

        return;
    }

    debounceTimer = setTimeout(async () => {
        loading.value = true;

        try {
            const res = await api.get('/api/docentes/search', {
                params: { q: term },
            });
            results.value = res.data;

            if (res.data.length === 0) {
                mensaje.value = 'vacio';
            }

            showDropdown.value = res.data.length > 0;
        } catch (err) {
            console.error(err);
            results.value = [];
            showDropdown.value = false;
            mensaje.value = 'error';
        } finally {
            loading.value = false;
        }
    }, 200);
};

const selectDocente = (docente: any) => {
    mensaje.value = '';
    emit('select', docente);
    query.value = `${docente.nombres} ${docente.apellidos} (Reg: ${docente.codigo_docente})`;
    showDropdown.value = false;
    results.value = [];
};

const clearSearch = () => {
    mensaje.value = '';
    query.value = '';
    results.value = [];
    showDropdown.value = false;
    emit('clear');
};

const handleClickOutside = (e: MouseEvent) => {
    if (containerRef.value && !containerRef.value.contains(e.target as Node)) {
        showDropdown.value = false;
    }
};

onMounted(() => {
    document.addEventListener('click', handleClickOutside);
});

onUnmounted(() => {
    document.removeEventListener('click', handleClickOutside);
});

defineExpose({
    clearSearch,
    query,
});
</script>

<style scoped>
.buscador-container {
    position: relative;
    z-index: 30;
}
.buscador-container .input-group .form-control {
    padding-left: 0.75rem;
}
.search-dropdown {
    position: absolute;
    top: calc(100% + 4px);
    left: 0;
    right: 0;
    z-index: 2500 !important;
    max-height: 290px;
    overflow-y: auto;
    border-radius: 8px;
    background-color: #ffffff !important;
    border: 1px solid #cbd5e1 !important;
    box-shadow:
        0 10px 25px -5px rgba(0, 0, 0, 0.22),
        0 8px 10px -6px rgba(0, 0, 0, 0.15) !important;
}
.dropdown-item {
    white-space: normal !important;
    cursor: pointer;
    transition: background-color 0.15s ease-in-out;
}
.dropdown-item:hover,
.dropdown-item:focus {
    background-color: #f1f5f9 !important;
}
.doc-name {
    font-size: 1rem;
    color: var(--color-text) !important;
    letter-spacing: -0.2px;
}
.buscador-mensaje {
    margin-top: 4px;
    font-size: 1rem;
    color: var(--color-muted);
}
.buscador-mensaje--error {
    color: var(--color-danger);
}
</style>
