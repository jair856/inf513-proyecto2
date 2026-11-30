<script setup lang="ts">
import { nextTick, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { resolverConfirmacion, useConfirm } from '@/composables/useConfirm';

const { dialogo } = useConfirm();
const cancelarRef = ref<HTMLButtonElement | null>(null);
const overlayRef = ref<HTMLElement | null>(null);

watch(dialogo, async (actual) => {
    if (actual) {
        await nextTick();
        cancelarRef.value?.focus();
    }
});

async function cerrar(confirmado: boolean) {
    const focoAnterior = resolverConfirmacion(confirmado);
    await nextTick();

    if (!dialogo.value) {
        focoAnterior?.focus();
    }
}

function manejarTeclado(event: KeyboardEvent) {
    if (!dialogo.value) {
        return;
    }

    if (event.key === 'Escape') {
        event.preventDefault();
        void cerrar(false);

        return;
    }

    if (event.key !== 'Tab' || !overlayRef.value) {
        return;
    }

    const botones = [
        ...overlayRef.value.querySelectorAll<HTMLElement>(
            'button:not(:disabled)',
        ),
    ];
    const primero = botones[0];
    const ultimo = botones[botones.length - 1];

    if (!overlayRef.value.contains(document.activeElement)) {
        event.preventDefault();
        (event.shiftKey ? ultimo : primero)?.focus();
    } else if (event.shiftKey && document.activeElement === primero) {
        event.preventDefault();
        ultimo?.focus();
    } else if (!event.shiftKey && document.activeElement === ultimo) {
        event.preventDefault();
        primero?.focus();
    }
}

onMounted(() => document.addEventListener('keydown', manejarTeclado));
onBeforeUnmount(() => document.removeEventListener('keydown', manejarTeclado));
</script>

<template>
    <Teleport to="body">
        <div
            v-if="dialogo"
            ref="overlayRef"
            class="modal-overlay confirm-overlay"
            @click.self="cerrar(false)"
        >
            <section
                class="modal-box confirm-dialog"
                role="alertdialog"
                aria-modal="true"
                aria-labelledby="confirm-dialog-title"
                aria-describedby="confirm-dialog-message"
            >
                <header class="modal-header confirm-header">
                    <h2 id="confirm-dialog-title">{{ dialogo.titulo }}</h2>
                </header>
                <div class="modal-body">
                    <p id="confirm-dialog-message">{{ dialogo.mensaje }}</p>
                </div>
                <footer class="modal-footer confirm-footer">
                    <button
                        ref="cancelarRef"
                        type="button"
                        class="btn btn-outline"
                        @click="cerrar(false)"
                    >
                        {{ dialogo.textoCancelar }}
                    </button>
                    <button
                        type="button"
                        class="btn"
                        :class="dialogo.peligro ? 'btn-danger' : 'btn-primary'"
                        @click="cerrar(true)"
                    >
                        {{ dialogo.textoConfirmar }}
                    </button>
                </footer>
            </section>
        </div>
    </Teleport>
</template>
