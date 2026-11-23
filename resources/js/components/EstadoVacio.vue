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
  }
);

defineEmits<{
  (e: 'accion'): void;
}>();
</script>

<template>
  <div class="empty-state py-5 text-center">
    <div class="mb-3">
      <i :class="['bi', icono]" style="font-size: 3rem; color: var(--color-muted);" aria-hidden="true"></i>
    </div>
    <h4 class="fw-bold mb-2" style="font-size: 1.25rem; color: var(--color-text);">
      {{ titulo }}
    </h4>
    <p v-if="mensaje" class="text-muted mx-auto mb-3" style="max-width: 520px; font-size: 1rem;">
      {{ mensaje }}
    </p>
    <div v-if="textoBoton" class="mt-3">
      <button
        type="button"
        class="btn btn-primary px-4 py-2"
        style="min-height: 48px; font-size: 1rem;"
        @click="$emit('accion')"
      >
        <i v-if="iconoBoton" :class="['bi', iconoBoton, 'me-1']" aria-hidden="true"></i>
        {{ textoBoton }}
      </button>
    </div>
  </div>
</template>
