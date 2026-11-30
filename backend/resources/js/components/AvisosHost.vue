<script setup lang="ts">
import { useAviso } from '@/composables/useAviso';

const { avisos, cerrarAviso } = useAviso();
</script>

<template>
    <div class="aviso-container" aria-live="polite" aria-atomic="false">
        <div
            v-for="aviso in avisos"
            :key="aviso.id"
            class="aviso-toast"
            :class="`aviso-${aviso.tipo}`"
            :role="aviso.tipo === 'error' ? 'alert' : undefined"
        >
            <i
                class="bi aviso-icono"
                :class="{
                    'bi-check-circle-fill': aviso.tipo === 'exito',
                    'bi-exclamation-triangle-fill': aviso.tipo === 'error',
                    'bi-info-circle-fill': aviso.tipo === 'info',
                }"
                aria-hidden="true"
            ></i>
            <p>{{ aviso.mensaje }}</p>
            <button
                type="button"
                class="btn btn-outline aviso-cerrar"
                @click="cerrarAviso(aviso.id)"
            >
                Cerrar
            </button>
        </div>
    </div>
</template>
