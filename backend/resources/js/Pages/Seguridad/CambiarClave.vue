<template>
    <div class="cambiar-clave-container">
        <!-- Encabezado de Página -->
        <div
            class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4"
        >
            <div>
                <h4 class="fw-bold text-navy mb-1">
                    <i class="bi bi-key-fill me-2 text-warning"></i>Cambiar
                    Contraseña
                </h4>
                <p class="text-muted small mb-0">
                    Gestión de seguridad y credenciales de acceso institucional.
                </p>
            </div>
        </div>

        <!-- Mensaje de éxito -->
        <div
            v-if="successMsg"
            class="alert alert-success shadow-sm alert-dismissible fade show rounded-3 p-3 mb-4 border-0"
            role="alert"
        >
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-check-circle-fill fs-5 text-success"></i>
                <div><strong>¡Operación exitosa!</strong> {{ successMsg }}</div>
            </div>
            <button
                type="button"
                class="btn-close"
                aria-label="Cerrar"
                @click="successMsg = ''"
            ></button>
        </div>

        <!-- Mensaje de error -->
        <div
            v-if="errorMsg"
            class="alert alert-danger shadow-sm alert-dismissible fade show rounded-3 p-3 mb-4 border-0"
            role="alert"
        >
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-exclamation-circle-fill fs-5 text-danger"></i>
                <div>{{ errorMsg }}</div>
            </div>
            <button
                type="button"
                class="btn-close"
                aria-label="Cerrar"
                @click="errorMsg = ''"
            ></button>
        </div>

        <!-- Tarjeta Principal de Formulario -->
        <div class="card shadow-sm rounded-3 bg-white p-4 p-md-5 border-0">
            <h5 class="fw-bold text-navy mb-2">
                <i class="bi bi-shield-lock me-2 text-primary"></i>Actualizar
                Clave de Acceso
            </h5>
            <p class="text-muted small mb-4">
                Ingresa tu contraseña actual y define una nueva clave para tu
                ingreso al sistema.
            </p>

            <form @submit.prevent="handleSubmit">
                <!-- Contraseña Actual -->
                <div class="mb-3">
                    <label
                        class="form-label fw-semibold text-secondary"
                        for="cambiar-clave-actual"
                        >Contraseña Actual (o Temporal):</label
                    >
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted"
                            ><i class="bi bi-lock"></i
                        ></span>
                        <input
                            :type="showCurrent ? 'text' : 'password'"
                            id="cambiar-clave-actual"
                            class="form-control bg-light"
                            v-model="currentPassword"
                            required
                            placeholder="Ingresa tu contraseña actual"
                            :disabled="loading"
                        />
                        <button
                            type="button"
                            class="btn btn-outline-secondary"
                            @click="showCurrent = !showCurrent"
                            title="Mostrar / Ocultar"
                            :aria-label="
                                showCurrent
                                    ? 'Ocultar contraseña actual'
                                    : 'Mostrar contraseña actual'
                            "
                        >
                            <i
                                :class="
                                    showCurrent
                                        ? 'bi bi-eye-slash'
                                        : 'bi bi-eye'
                                "
                            ></i>
                        </button>
                    </div>
                </div>

                <!-- Nueva Contraseña -->
                <div class="mb-3">
                    <label
                        class="form-label fw-semibold text-secondary"
                        for="cambiar-clave-nueva"
                        >Nueva Contraseña:</label
                    >
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted"
                            ><i class="bi bi-key"></i
                        ></span>
                        <input
                            :type="showNew ? 'text' : 'password'"
                            id="cambiar-clave-nueva"
                            class="form-control bg-light"
                            v-model="newPassword"
                            required
                            minlength="6"
                            placeholder="Mínimo 6 caracteres"
                            :disabled="loading"
                        />
                        <button
                            type="button"
                            class="btn btn-outline-secondary"
                            @click="showNew = !showNew"
                            title="Mostrar / Ocultar"
                            :aria-label="
                                showNew
                                    ? 'Ocultar contraseña nueva'
                                    : 'Mostrar contraseña nueva'
                            "
                        >
                            <i
                                :class="
                                    showNew ? 'bi bi-eye-slash' : 'bi bi-eye'
                                "
                            ></i>
                        </button>
                    </div>
                    <div class="small text-muted">
                        La nueva clave debe tener al menos 6 caracteres.
                    </div>
                </div>

                <!-- Confirmar Nueva Contraseña -->
                <div class="mb-4">
                    <label
                        class="form-label fw-semibold text-secondary"
                        for="cambiar-clave-confirmacion"
                        >Confirmar Nueva Contraseña:</label
                    >
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted"
                            ><i class="bi bi-check2-circle"></i
                        ></span>
                        <input
                            :type="showConfirm ? 'text' : 'password'"
                            id="cambiar-clave-confirmacion"
                            class="form-control bg-light"
                            v-model="newPasswordConfirmation"
                            required
                            placeholder="Repite la nueva contraseña"
                            :disabled="loading"
                        />
                        <button
                            type="button"
                            class="btn btn-outline-secondary"
                            @click="showConfirm = !showConfirm"
                            title="Mostrar / Ocultar"
                            :aria-label="
                                showConfirm
                                    ? 'Ocultar confirmación de nueva contraseña'
                                    : 'Mostrar confirmación de nueva contraseña'
                            "
                        >
                            <i
                                :class="
                                    showConfirm
                                        ? 'bi bi-eye-slash'
                                        : 'bi bi-eye'
                                "
                            ></i>
                        </button>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                    <button
                        type="button"
                        class="btn btn-light btn-sm px-3"
                        @click="resetForm"
                        :disabled="loading"
                    >
                        Limpiar
                    </button>
                    <button
                        type="submit"
                        class="btn btn-navy btn-sm px-4 d-flex align-items-center gap-2"
                        :disabled="loading"
                    >
                        <span
                            v-if="loading"
                            class="spinner-border spinner-border-sm"
                        ></span>
                        <i v-else class="bi bi-check-lg"></i>
                        <span>Actualizar Contraseña</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import { useAuthStore } from '@/stores/auth';

const auth = useAuthStore();

const currentPassword = ref('');
const newPassword = ref('');
const newPasswordConfirmation = ref('');

const showCurrent = ref(false);
const showNew = ref(false);
const showConfirm = ref(false);

const errorMsg = ref('');
const successMsg = ref('');
const loading = ref(false);

const resetForm = () => {
    currentPassword.value = '';
    newPassword.value = '';
    newPasswordConfirmation.value = '';
    errorMsg.value = '';
};

const handleSubmit = async () => {
    errorMsg.value = '';
    successMsg.value = '';

    if (newPassword.value.length < 6) {
        errorMsg.value =
            'La nueva contraseña debe tener al menos 6 caracteres.';

        return;
    }

    if (newPassword.value !== newPasswordConfirmation.value) {
        errorMsg.value = 'Las dos nuevas contraseñas no coinciden.';

        return;
    }

    if (newPassword.value === currentPassword.value) {
        errorMsg.value =
            'La nueva contraseña debe ser distinta a la contraseña actual.';

        return;
    }

    loading.value = true;

    try {
        await auth.changePassword(
            currentPassword.value,
            newPassword.value,
            newPasswordConfirmation.value,
        );
        successMsg.value = 'Tu contraseña ha sido actualizada con éxito.';
        currentPassword.value = '';
        newPassword.value = '';
        newPasswordConfirmation.value = '';
    } catch (err: any) {
        errorMsg.value =
            err.response?.data?.message || 'Error al actualizar la contraseña.';
    } finally {
        loading.value = false;
    }
};
</script>
