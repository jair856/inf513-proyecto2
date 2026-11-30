<script setup lang="ts">
withDefaults(
    defineProps<{
        icono?: string;
        titulo: string;
        mensaje?: string;
        textoBoton?: string;
        iconoBoton?: string;
    }>(),
    {
        icono: 'bi-inbox',
        mensaje: '',
        textoBoton: '',
        iconoBoton: '',
    },
);

defineEmits<{
    (e: 'accion'): void;
}>();
</script>

<template>
    <div class="empty-state py-4 py-md-5 px-3 text-center">
        <div class="empty-state-icon mb-2">
            <i :class="['bi', icono]" aria-hidden="true"></i>
        </div>
        <h4 class="fw-bold mb-2 text-navy" style="font-size: 1.15rem">
            {{ titulo }}
        </h4>
        <p
            v-if="mensaje"
            class="text-muted mb-3 mx-auto"
            style="max-width: 500px; font-size: 0.9rem; line-height: 1.5"
        >
            {{ mensaje }}
        </p>
        <div v-if="textoBoton" class="mt-2">
            <button
                type="button"
                class="btn btn-primary btn-sm px-3 py-2 rounded-3 d-inline-flex align-items-center justify-content-center gap-2 empty-state-btn"
                @click="$emit('accion')"
            >
                <i
                    v-if="iconoBoton"
                    :class="['bi', iconoBoton]"
                    aria-hidden="true"
                ></i>
                <span>{{ textoBoton }}</span>
            </button>
        </div>
    </div>
</template>

<style scoped>
.empty-state-icon i {
    font-size: 2.75rem;
    color: var(--color-muted);
    display: inline-block;
    margin-bottom: 6px;
}

.empty-state-btn {
    font-size: 0.88rem;
    font-weight: 500;
    min-height: 36px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
    transition: all 0.15s ease;
}

.empty-state-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 3px 6px rgba(0, 0, 0, 0.12);
}

.empty-state-btn i {
    font-size: 0.95rem !important;
    margin: 0 !important;
    line-height: 1 !important;
    color: inherit !important;
}
</style>
