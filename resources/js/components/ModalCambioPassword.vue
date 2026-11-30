<template>
    <div v-if="show" class="modal-backdrop-custom">
        <div class="modal-dialog-custom shadow-lg">
            <div
                class="modal-header border-bottom pb-2 mb-3 d-flex justify-content-between align-items-center"
            >
                <h5 class="modal-title fw-bold text-primary">
                    <i class="bi bi-shield-lock me-2"></i
                    >{{
                        isObligatorio
                            ? 'Cambio Obligatorio de Contraseña'
                            : 'Cambiar Contraseña'
                    }}
                </h5>
                <button
                    v-if="!isObligatorio"
                    type="button"
                    class="btn-close"
                    aria-label="Cerrar"
                    @click="$emit('close')"
                ></button>
            </div>

            <div class="modal-body">
                <div
                    v-if="isObligatorio"
                    class="alert alert-warning py-2 small mb-3"
                >
                    <i class="bi bi-exclamation-triangle-fill me-1"></i>
                    Tu contraseña inicial es tu CI.
                </div>

                <form @submit.prevent="handleSubmit">
                    <div class="mb-3">
                        <label
                            class="form-label fw-semibold"
                            for="modal-clave-actual"
                            >Contraseña Actual (o Temporal):</label
                        >
                        <input
                            type="password"
                            id="modal-clave-actual"
                            class="form-control"
                            v-model="currentPassword"
                            required
                            autocomplete="current-password"
                            placeholder="Ingresa tu contraseña actual"
                        />
                    </div>

                    <div class="mb-3">
                        <label
                            class="form-label fw-semibold"
                            for="modal-clave-nueva"
                            >Nueva Contraseña:</label
                        >
                        <input
                            type="password"
                            id="modal-clave-nueva"
                            class="form-control"
                            v-model="newPassword"
                            required
                            minlength="8"
                            autocomplete="new-password"
                            placeholder="Mínimo 8 caracteres"
                        />
                        <div class="form-text text-muted small mt-1">
                            <i class="bi bi-info-circle me-1"></i>Debe contener
                            al menos 8 caracteres.
                        </div>
                    </div>

                    <div class="mb-3">
                        <label
                            class="form-label fw-semibold"
                            for="modal-clave-confirmacion"
                            >Confirmar Nueva Contraseña:</label
                        >
                        <input
                            type="password"
                            id="modal-clave-confirmacion"
                            class="form-control"
                            v-model="newPasswordConfirmation"
                            required
                            autocomplete="new-password"
                            placeholder="Repite la nueva contraseña"
                        />
                    </div>

                    <div
                        v-if="errorMsg"
                        class="alert alert-danger py-2 small mb-3"
                        role="alert"
                    >
                        <i
                            class="bi bi-exclamation-circle-fill me-1"
                            aria-hidden="true"
                        ></i>
                        {{ errorMsg }}
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <button
                            v-if="!isObligatorio"
                            type="button"
                            class="btn btn-secondary btn-sm"
                            @click="$emit('close')"
                        >
                            Cancelar
                        </button>
                        <button
                            type="submit"
                            class="btn btn-primary btn-sm"
                            :disabled="loading"
                        >
                            <span
                                v-if="loading"
                                class="spinner-border spinner-border-sm me-1"
                            ></span>
                            Actualizar Contraseña
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import { avisar } from '@/composables/useAviso';
import { useAuthStore } from '@/stores/auth';

defineProps<{
    show: boolean;
    isObligatorio?: boolean;
}>();

const emit = defineEmits<{
    (e: 'close'): void;
    (e: 'success'): void;
}>();

const auth = useAuthStore();
const currentPassword = ref('');
const newPassword = ref('');
const newPasswordConfirmation = ref('');
const errorMsg = ref('');
const loading = ref(false);

const handleSubmit = async () => {
    errorMsg.value = '';

    if (newPassword.value !== newPasswordConfirmation.value) {
        errorMsg.value = 'Las dos nuevas contraseñas no coinciden.';

        return;
    }

    if (newPassword.value === currentPassword.value) {
        errorMsg.value =
            'La nueva contraseña debe ser distinta a la contraseña temporal o anterior.';

        return;
    }

    loading.value = true;

    try {
        await auth.changePassword(
            currentPassword.value,
            newPassword.value,
            newPasswordConfirmation.value,
        );
        avisar('Contraseña actualizada con éxito.');
        currentPassword.value = '';
        newPassword.value = '';
        newPasswordConfirmation.value = '';
        emit('success');
        emit('close');
    } catch (err: any) {
        errorMsg.value =
            err.response?.data?.message || 'Error al actualizar la contraseña.';
    } finally {
        loading.value = false;
    }
};
</script>

<style scoped>
.modal-backdrop-custom {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background-color: rgba(0, 0, 0, 0.55);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 2000;
}
.modal-dialog-custom {
    background: white;
    border-radius: 10px;
    width: 90%;
    max-width: 440px;
    padding: 16px 20px 20px;
}
</style>
