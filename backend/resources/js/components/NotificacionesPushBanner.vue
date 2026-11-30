<script setup lang="ts">
import { computed } from 'vue';
import { useWebPush } from '@/composables/useWebPush';

const {
    esMovil,
    necesitaInstalarIos,
    mostrarBannerInvitacion,
    cargando,
    activarNotificaciones,
    posponerPrompt,
} = useWebPush();

const tituloPrompt = computed(() =>
    esMovil.value
        ? '¿Deseas recibir avisos y respuestas en tu celular?'
        : '¿Deseas recibir avisos y respuestas en esta computadora?',
);
</script>

<template>
    <Teleport to="body">
        <aside
            v-if="mostrarBannerInvitacion"
            class="push-prompt-card"
            role="region"
            aria-label="Activar notificaciones en este dispositivo"
        >
            <div class="push-prompt-header">
                <div class="push-prompt-icon" aria-hidden="true">
                    <i
                        class="bi"
                        :class="esMovil ? 'bi-phone-vibrate' : 'bi-bell-fill'"
                    ></i>
                </div>
                <div class="push-prompt-body">
                    <h2 class="push-prompt-title">
                        {{
                            necesitaInstalarIos
                                ? 'Recibe avisos en tu iPhone o iPad'
                                : tituloPrompt
                        }}
                    </h2>
                    <p v-if="necesitaInstalarIos" class="push-prompt-text">
                        En Safari toca <strong>Compartir</strong> y elige
                        <strong>Agregar a pantalla de inicio</strong> para
                        habilitar las alertas push de AUPFICH.
                    </p>
                    <p v-else class="push-prompt-text">
                        Te avisaremos al instante sobre comunicados oficiales,
                        respuestas de tu buzón y actualizaciones de transparencia institucional, incluso si
                        cerraste el navegador.
                    </p>
                </div>
                <button
                    type="button"
                    class="btn-close push-prompt-close"
                    aria-label="Cerrar aviso"
                    @click="posponerPrompt"
                ></button>
            </div>

            <div class="push-prompt-actions">
                <template v-if="necesitaInstalarIos">
                    <button
                        type="button"
                        class="btn btn-primary btn-sm px-3"
                        @click="posponerPrompt"
                    >
                        Entendido
                    </button>
                </template>
                <template v-else>
                    <button
                        type="button"
                        class="btn btn-outline-secondary btn-sm px-3"
                        :disabled="cargando"
                        @click="posponerPrompt"
                    >
                        Ahora no
                    </button>
                    <button
                        type="button"
                        class="btn btn-primary btn-sm px-3 fw-semibold"
                        :disabled="cargando"
                        @click="activarNotificaciones"
                    >
                        <span
                            v-if="cargando"
                            class="spinner-border spinner-border-sm me-1"
                            aria-hidden="true"
                        ></span>
                        <i
                            v-else
                            class="bi bi-bell-fill me-1"
                            aria-hidden="true"
                        ></i>
                        {{
                            cargando ? 'Activando...' : 'Activar notificaciones'
                        }}
                    </button>
                </template>
            </div>
        </aside>
    </Teleport>
</template>

<style scoped>
.push-prompt-card {
    position: fixed;
    right: 20px;
    bottom: 20px;
    z-index: 1080;
    width: min(410px, calc(100vw - 24px));
    background: var(--color-surface);
    border: 1px solid var(--color-border);
    border-left: 4px solid var(--color-primary);
    border-radius: 14px;
    box-shadow: var(--shadow-lg);
    padding: 16px;
}

.push-prompt-header {
    display: flex;
    align-items: flex-start;
    gap: 12px;
}

.push-prompt-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    background: var(--color-info-bg);
    color: var(--color-primary);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    flex-shrink: 0;
}

.push-prompt-body {
    flex: 1;
    min-width: 0;
}

.push-prompt-title {
    margin: 0 0 4px 0;
    font-size: 0.95rem;
    font-weight: 700;
    color: var(--color-text);
    line-height: 1.3;
}

.push-prompt-text {
    margin: 0;
    font-size: 0.83rem;
    color: var(--color-muted);
    line-height: 1.45;
}

.push-prompt-close {
    flex-shrink: 0;
    font-size: 0.75rem;
}

.push-prompt-actions {
    display: flex;
    justify-content: flex-end;
    gap: 8px;
    margin-top: 12px;
    flex-wrap: wrap;
}

@media (max-width: 575.98px) {
    .push-prompt-card {
        left: 12px;
        right: 12px;
        bottom: 12px;
        width: auto;
        padding: 14px;
    }

    .push-prompt-actions .btn {
        flex: 1 1 auto;
    }
}
</style>
