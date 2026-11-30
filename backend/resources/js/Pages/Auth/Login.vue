<template>
    <div
        class="login-wrapper min-vh-100 d-flex flex-column justify-content-between position-relative overflow-hidden"
    >
        <!-- BARRA SUPERIOR INSTITUCIONAL -->
        <header
            class="navbar navbar-dark bg-navy border-bottom border-white-10 py-2"
        >
            <div
                class="d-flex align-items-center justify-content-between container"
            >
                <router-link
                    to="/"
                    class="navbar-brand d-flex align-items-center gap-2 text-decoration-none"
                >
                    <img
                        :src="logoEmblemaUrl"
                        alt="Logo AUP"
                        class="rounded bg-white p-1 shadow-sm flex-shrink-0"
                        style="height: 38px; width: 38px; object-fit: contain"
                    />
                    <div
                        class="fw-bold tracking-wider brand-name"
                        style="
                            letter-spacing: 1.5px;
                            font-size: 1.2rem;
                            line-height: 1;
                        "
                    >
                        <span class="text-aup-blue">A</span
                        ><span class="text-aup-red">U</span
                        ><span class="text-aup-blue">P</span
                        ><span class="text-white">FICH</span>
                    </div>
                </router-link>

                <router-link
                    to="/"
                    class="btn btn-outline-light btn-sm fw-semibold px-3 py-1 d-inline-flex align-items-center gap-2 rounded-pill"
                    style="font-size: 0.88rem"
                >
                    <i class="bi bi-arrow-left" aria-hidden="true"></i>
                    <span>Volver a la Página Principal</span>
                </router-link>
            </div>
        </header>

        <!-- CUERPO PRINCIPAL: TARJETA DE LOGIN CENTRADA -->
        <main
            class="d-flex align-items-center justify-content-center py-5 px-3 position-relative flex-grow-1"
            style="z-index: 2"
        >
            <div
                class="card login-card position-relative shadow-lg mx-auto border-0"
            >
                <!-- Watermark sutil de la llama en el fondo del card -->
                <div class="login-card-watermark" aria-hidden="true">
                    <img :src="logoAntorchaUrl" alt="" />
                </div>

                <!-- Formulario de Inicio de Sesión -->
                <div
                    class="card-body p-4 p-sm-5 position-relative"
                    style="z-index: 1"
                >
                    <!-- Logo Horizontal AUP en la Cabecera del Card -->
                    <div class="mb-3 text-center">
                        <img
                            :src="logoHorizontalUrl"
                            alt="Logo AUP"
                            style="
                                max-width: 250px;
                                width: 100%;
                                height: auto;
                                object-fit: contain;
                            "
                        />
                    </div>

                    <!-- Título con Subrayado Curvo -->
                    <div class="mb-4 text-center">
                        <h1
                            class="fw-bold text-navy mb-1"
                            style="font-size: 1.65rem; letter-spacing: -0.5px"
                        >
                            Acceso al Sistema
                        </h1>
                        <p class="text-muted small mb-0">
                            Plataforma Gremial Docente — FICH UAGRM
                        </p>
                        <div class="login-title-divider mx-auto"></div>
                    </div>

                    <!-- Aviso de sesión expirada por inactividad -->
                    <div
                        v-if="avisoSesion"
                        class="alert alert-info py-2 small mb-3 d-flex align-items-center"
                        role="alert"
                    >
                        <i
                            class="bi bi-info-circle-fill me-2 fs-5 flex-shrink-0"
                            aria-hidden="true"
                        ></i>
                        <div>{{ avisoSesion }}</div>
                    </div>

                    <form @submit.prevent="handleLogin" novalidate>
                        <!-- Campo Código de usuario -->
                        <div class="mb-3">
                            <label
                                for="login-codigo"
                                class="form-label fw-bold text-navy mb-1"
                                style="font-size: 0.95rem"
                            >
                                Código de usuario
                            </label>
                            <div
                                class="input-group login-input-group"
                                :class="{ 'has-error': !!errorCodigo }"
                            >
                                <span
                                    class="input-group-text bg-white border-end-0 pe-2 text-navy"
                                    :class="{ 'border-danger': !!errorCodigo }"
                                >
                                    <i
                                        class="bi bi-person-badge fs-5"
                                        aria-hidden="true"
                                        :class="{
                                            'text-danger': !!errorCodigo,
                                        }"
                                    ></i>
                                </span>
                                <input
                                    id="login-codigo"
                                    type="text"
                                    class="form-control border-start-0 ps-1"
                                    :class="{ 'border-danger': !!errorCodigo }"
                                    v-model="codigo"
                                    autocomplete="username"
                                    @input="errorCodigo = ''"
                                    required
                                    placeholder="Ingresa tu código"
                                    :disabled="loading"
                                    style="min-height: 48px; font-size: 1rem"
                                />
                            </div>
                            <div
                                v-if="errorCodigo"
                                class="field-error-msg mt-1 d-flex align-items-center gap-1"
                                role="alert"
                            >
                                <i
                                    class="bi bi-exclamation-circle-fill flex-shrink-0"
                                    aria-hidden="true"
                                ></i>
                                <span>{{ errorCodigo }}</span>
                            </div>
                        </div>

                        <!-- Campo Contraseña -->
                        <div class="mb-3 pb-1">
                            <label
                                for="login-password"
                                class="form-label fw-bold text-navy mb-1"
                                style="font-size: 0.95rem"
                            >
                                Contraseña
                            </label>
                            <div
                                class="input-group login-input-group"
                                :class="{ 'has-error': !!errorPassword }"
                            >
                                <span
                                    class="input-group-text bg-white border-end-0 pe-2 text-navy"
                                    :class="{
                                        'border-danger': !!errorPassword,
                                    }"
                                >
                                    <i
                                        class="bi bi-lock-fill fs-5"
                                        aria-hidden="true"
                                        :class="{
                                            'text-danger': !!errorPassword,
                                        }"
                                    ></i>
                                </span>
                                <input
                                    id="login-password"
                                    :type="showPassword ? 'text' : 'password'"
                                    class="form-control border-start-0 border-end-0 ps-1"
                                    :class="{
                                        'border-danger': !!errorPassword,
                                    }"
                                    v-model="password"
                                    autocomplete="current-password"
                                    @input="errorPassword = ''"
                                    required
                                    placeholder="Ingresa tu contraseña"
                                    :disabled="loading"
                                    style="min-height: 48px; font-size: 1rem"
                                />
                                <button
                                    type="button"
                                    class="btn bg-white border-start-0 text-secondary d-flex align-items-center justify-content-center"
                                    :class="{
                                        'border-danger text-danger':
                                            !!errorPassword,
                                    }"
                                    @click="showPassword = !showPassword"
                                    tabindex="-1"
                                    aria-label="Mostrar u ocultar contraseña"
                                    style="min-height: 48px; min-width: 46px"
                                >
                                    <i
                                        :class="
                                            showPassword
                                                ? 'bi bi-eye-slash'
                                                : 'bi bi-eye'
                                        "
                                        class="fs-5"
                                        aria-hidden="true"
                                    ></i>
                                </button>
                            </div>
                            <div
                                v-if="errorPassword"
                                class="field-error-msg mt-1 d-flex align-items-center gap-1"
                                role="alert"
                            >
                                <i
                                    class="bi bi-exclamation-circle-fill flex-shrink-0"
                                    aria-hidden="true"
                                ></i>
                                <span>{{ errorPassword }}</span>
                            </div>
                        </div>

                        <!-- Botón de Ingreso / Iniciar sesión -->
                        <button
                            type="submit"
                            class="btn btn-aup-primary w-100 py-2 fw-bold shadow d-flex align-items-center justify-content-center gap-2 mt-2"
                            :disabled="loading"
                            style="
                                min-height: 52px;
                                font-size: 1.1rem;
                                border-radius: 14px;
                            "
                        >
                            <span
                                v-if="loading"
                                class="spinner-border spinner-border-sm me-1"
                                aria-hidden="true"
                            ></span>
                            <i
                                v-else
                                class="bi bi-box-arrow-in-right fs-5"
                                aria-hidden="true"
                            ></i>
                            <span>{{
                                loading
                                    ? 'Iniciando sesión...'
                                    : 'Iniciar sesión'
                            }}</span>
                        </button>
                    </form>

                    <!-- Pie del Card con enlace a la portada -->
                    <div class="mt-4 pt-2 border-top text-center">
                        <router-link
                            to="/"
                            class="text-decoration-none text-secondary small d-inline-flex align-items-center gap-1 hover-primary"
                        >
                            <i class="bi bi-house-door" aria-hidden="true"></i>
                            <span>Ir a la Portada Institucional</span>
                        </router-link>
                    </div>
                </div>
            </div>
        </main>

        <!-- PIE DE PÁGINA MINIMALISTA -->
        <footer
            class="py-3 text-white-50 border-top border-white-10 text-center"
            style="font-size: 0.82rem; z-index: 2"
        >
            <div class="container">
                &copy; 2026 Asociación Universitaria de Profesores (AUPFICH) —
                Facultad Integral del Chaco — UAGRM.
            </div>
        </footer>
    </div>
</template>

<script setup lang="ts">
import { ref, onMounted, computed } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '@/stores/auth';

const auth = useAuthStore();
const router = useRouter();

const logoHorizontalUrl = computed(() => {
    const cfg = (window as any).APP_CONFIG;
    const base = cfg?.basePath ? cfg.basePath.replace(/\/$/, '') : '';

    return base + '/images/logo-horizontal.png';
});

const logoAntorchaUrl = computed(() => {
    const cfg = (window as any).APP_CONFIG;
    const base = cfg?.basePath ? cfg.basePath.replace(/\/$/, '') : '';

    return base + '/images/logo-antorcha.png';
});

const logoEmblemaUrl = computed(() => {
    const cfg = (window as any).APP_CONFIG;
    const base = cfg?.basePath ? cfg.basePath.replace(/\/$/, '') : '';

    return base + '/images/logo-antorcha.png';
});

const codigo = ref('');
const password = ref('');
const showPassword = ref(false);
const errorCodigo = ref('');
const errorPassword = ref('');
const avisoSesion = ref('');
const loading = ref(false);

onMounted(() => {
    try {
        const aviso = sessionStorage.getItem('aupfich_aviso_sesion');

        if (aviso) {
            avisoSesion.value = aviso;
            sessionStorage.removeItem('aupfich_aviso_sesion');
        }
    } catch {}
});

const handleLogin = async () => {
    errorCodigo.value = '';
    errorPassword.value = '';
    avisoSesion.value = '';

    const cleanCodigo = (codigo.value || '').trim();
    const cleanPassword = password.value || '';

    let hasError = false;

    if (!cleanCodigo) {
        errorCodigo.value = 'Por favor ingresa tu código de usuario.';
        hasError = true;
    }

    if (!cleanPassword) {
        errorPassword.value = 'Por favor ingresa tu contraseña.';
        hasError = true;
    }

    if (hasError) {
        return;
    }

    loading.value = true;

    try {
        const data = await auth.login({
            codigo: cleanCodigo,
            password: cleanPassword,
        });

        // Redirigir al panel correspondiente según el rol
        const cargo = data.user.cargo;

        if (cargo === 'docente_afiliado') {
            await router.push('/mis-aportes');
        } else if (cargo === 'secretario_hacienda') {
            await router.push('/finanzas/planilla-daf');
        } else if (cargo === 'secretario_general') {
            await router.push('/padron');
        } else {
            await router.push('/usuarios');
        }
    } catch (err: any) {
        console.error('Error de login:', err);
        const errorData = err.response?.data;
        const errorField = errorData?.error_field;
        const errors = errorData?.errors;

        if (errorField === 'codigo' || errors?.codigo) {
            errorCodigo.value =
                errors?.codigo?.[0] || 'Código de usuario incorrecto.';
        } else if (errorField === 'password' || errors?.password) {
            errorPassword.value =
                errors?.password?.[0] || 'Contraseña incorrecta.';
        } else {
            errorCodigo.value = 'Código de usuario incorrecto.';
            errorPassword.value = 'Contraseña incorrecta.';
        }
    } finally {
        loading.value = false;
    }
};
</script>

<style scoped>
.login-wrapper {
    font-family:
        -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue',
        Arial, sans-serif;
    color: #1e293b;
    background:
        #08162d radial-gradient(rgba(0, 68, 238, 0.15) 1px, transparent 1px),
        linear-gradient(135deg, #061022 0%, #0a1b38 60%, #0c2552 100%);
    background-size:
        24px 24px,
        100% 100%;
}

.text-aup-blue {
    color: #0044ee !important;
}

.text-aup-red {
    color: #dc2626 !important;
}

.bg-navy {
    background-color: #0a1b38 !important;
}

.text-navy {
    color: #0a1b38 !important;
}

.border-white-10 {
    border-color: rgba(255, 255, 255, 0.1) !important;
}

.btn-aup-primary {
    background: linear-gradient(135deg, #0044ee 0%, #002bb8 100%);
    border: 1px solid #002bb8;
    color: #ffffff !important;
    font-weight: 700;
    transition: all 0.2s ease;
}

.btn-aup-primary:hover:not(:disabled) {
    background: linear-gradient(135deg, #002bb8 0%, #001f85 100%);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0, 68, 238, 0.35);
}

.login-card {
    width: 100%;
    max-width: 460px;
    border-radius: 26px !important;
    box-shadow:
        0 25px 60px rgba(0, 0, 0, 0.5),
        0 0 0 1px rgba(255, 255, 255, 0.15) !important;
    background-color: #ffffff;
    overflow: hidden;
}

.login-card-watermark {
    position: absolute;
    right: -55px;
    bottom: 25px;
    width: 310px;
    height: 310px;
    opacity: 0.08;
    pointer-events: none;
    z-index: 0;
    user-select: none;
}

.login-card-watermark img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

.login-title-divider {
    width: 58px;
    height: 3.5px;
    background: linear-gradient(90deg, transparent, #0044ee, transparent);
    border-radius: 3px;
    margin-top: 6px;
}

.login-input-group .input-group-text,
.login-input-group .form-control,
.login-input-group .btn {
    border-color: #cbd5e1;
}

.login-input-group .input-group-text {
    border-top-left-radius: 12px;
    border-bottom-left-radius: 12px;
}

.login-input-group .btn:last-child {
    border-top-right-radius: 12px;
    border-bottom-right-radius: 12px;
}

.login-input-group .form-control:last-child {
    border-top-right-radius: 12px;
    border-bottom-right-radius: 12px;
}

.login-input-group .form-control {
    background-image: none !important;
}

.login-input-group:focus-within .input-group-text,
.login-input-group:focus-within .form-control,
.login-input-group:focus-within .btn {
    border-color: #0044ee;
}

.login-input-group.has-error .input-group-text,
.login-input-group.has-error .form-control,
.login-input-group.has-error .btn {
    border-color: #dc2626 !important;
}

.login-input-group.has-error:focus-within .input-group-text,
.login-input-group.has-error:focus-within .form-control,
.login-input-group.has-error:focus-within .btn {
    border-color: #dc2626 !important;
    box-shadow: 0 0 0 0.2rem rgba(220, 38, 38, 0.2) !important;
}

.field-error-msg {
    color: #dc2626;
    font-size: 0.82rem;
    font-weight: 500;
    line-height: 1.35;
}

.hover-primary:hover {
    color: #0044ee !important;
}

.form-control {
    cursor: text !important;
    pointer-events: auto !important;
}

.form-control:focus {
    border-color: #0044ee;
    box-shadow: 0 0 0 0.2rem rgba(0, 68, 238, 0.2);
}
</style>
