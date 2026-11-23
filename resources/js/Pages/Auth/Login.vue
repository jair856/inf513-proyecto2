<template>
  <div class="login-wrapper min-vh-100 d-flex flex-column justify-content-center align-items-center py-4 px-3">
    <!-- Enlace superior para volver -->
    <div class="mb-4 text-center">
      <router-link
        to="/"
        class="text-decoration-none d-inline-flex align-items-center gap-2 text-secondary fw-semibold py-2 px-3 rounded hover-link"
        style="min-height: 44px; font-size: 1rem;"
      >
        <i class="bi bi-arrow-left" aria-hidden="true"></i>
        <span>Volver a la página principal</span>
      </router-link>
    </div>

    <!-- Tarjeta de Acceso -->
    <div class="card shadow-lg border-0 login-card w-100">
      <!-- Encabezado de la Tarjeta -->
      <div class="card-header bg-navy text-white text-center py-4 px-3 border-0">
        <div class="d-inline-flex align-items-center justify-content-center p-2 rounded-circle brand-shield-circle mb-2">
          <i class="bi bi-mortarboard-fill text-gold fs-2" aria-hidden="true"></i>
        </div>
        <h2 class="h3 fw-bold text-white mb-1" style="letter-spacing: 2px;">AUPFICH</h2>
        <div class="text-gold-light" style="font-size: 0.95rem; line-height: 1.3; font-weight: 500;">
          Facultad Integral del Chaco — UAGRM
        </div>
      </div>

      <!-- Cuerpo del Formulario -->
      <div class="card-body p-4 p-md-5">
        <h3 class="h5 fw-bold text-center text-dark mb-4">Acceso al Sistema</h3>

        <!-- Aviso de sesión expirada por inactividad -->
        <div v-if="avisoSesion" class="alert alert-info py-3 mb-3 d-flex align-items-center" role="alert">
          <i class="bi bi-info-circle-fill me-2 fs-5 flex-shrink-0" aria-hidden="true"></i>
          <div>{{ avisoSesion }}</div>
        </div>

        <!-- Mensaje de Error en caso de credenciales inválidas -->
        <div v-if="error" class="alert alert-danger py-3 mb-3 d-flex align-items-center" role="alert">
          <i class="bi bi-exclamation-circle-fill me-2 fs-5 flex-shrink-0" aria-hidden="true"></i>
          <div>{{ error }}</div>
        </div>

        <form @submit.prevent="handleLogin">
          <!-- Campo Código -->
          <div class="mb-3">
            <label for="login-codigo" class="form-label fw-semibold text-secondary">
              Código:
            </label>
            <div class="input-group">
              <span class="input-group-text bg-white">
                <i class="bi bi-person-badge text-muted" aria-hidden="true"></i>
              </span>
              <input
                id="login-codigo"
                type="text"
                class="form-control font-monospace"
                v-model="codigo"
                autocomplete="username"
                inputmode="text"
                required
                autofocus
                placeholder="Ej: 10001 o SG-01"
                :disabled="loading"
                style="min-height: 48px; font-size: 1rem;"
              />
            </div>
          </div>

          <!-- Campo Contraseña -->
          <div class="mb-3">
            <label for="login-password" class="form-label fw-semibold text-secondary">
              Contraseña (CI):
            </label>
            <div class="input-group">
              <span class="input-group-text bg-white">
                <i class="bi bi-lock text-muted" aria-hidden="true"></i>
              </span>
              <input
                id="login-password"
                :type="showPassword ? 'text' : 'password'"
                class="form-control"
                v-model="password"
                autocomplete="current-password"
                required
                placeholder="Ingresa tu número de CI"
                :disabled="loading"
                style="min-height: 48px; font-size: 1rem;"
              />
              <button
                type="button"
                class="btn btn-outline-secondary d-flex align-items-center justify-content-center px-3"
                @click="showPassword = !showPassword"
                tabindex="-1"
                aria-label="Mostrar u ocultar contraseña"
                style="min-height: 48px; min-width: 48px;"
              >
                <i :class="showPassword ? 'bi bi-eye-slash' : 'bi bi-eye'" aria-hidden="true"></i>
              </button>
            </div>
            <div class="form-text text-muted mt-2" style="font-size: 0.95rem;">
              Tu contraseña inicial es tu número de Carnet de Identidad (CI).
            </div>
          </div>

          <!-- Botón de Ingreso -->
          <div class="mt-4 pt-2">
            <button
              type="submit"
              class="btn btn-primary w-100 py-3 fw-bold shadow-sm d-flex align-items-center justify-content-center gap-2"
              :disabled="loading"
              style="min-height: 48px; font-size: 1.125rem;"
            >
              <span v-if="loading" class="spinner-border spinner-border-sm" aria-hidden="true"></span>
              <span>{{ loading ? 'Verificando...' : 'Ingresar al Sistema' }}</span>
            </button>
          </div>
        </form>
      </div>

      <!-- Pie de la tarjeta -->
      <div class="card-footer bg-light py-3 text-center border-0 text-muted" style="font-size: 0.875rem;">
        Asociación Universitaria de Profesores &bull; FICH UAGRM
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '@/stores/auth';

const auth = useAuthStore();
const router = useRouter();

const codigo = ref('');
const password = ref('');
const showPassword = ref(false);
const error = ref('');
const avisoSesion = ref('');
const loading = ref(false);

onMounted(() => {
  // Comprobar si hubo cierre de sesión por inactividad
  try {
    const aviso = sessionStorage.getItem('aupfich_aviso_sesion');
    if (aviso) {
      avisoSesion.value = aviso;
      sessionStorage.removeItem('aupfich_aviso_sesion');
    }
  } catch {}
});

const handleLogin = async () => {
  error.value = '';
  avisoSesion.value = '';

  const cleanCodigo = codigo.value.trim();
  if (!cleanCodigo || !password.value) {
    error.value = 'Por favor ingresa tu código y contraseña.';
    return;
  }

  loading.value = true;
  try {
    const data = await auth.login({
      codigo: cleanCodigo,
      password: password.value,
    });

    // Redirigir al panel correspondiente según el rol activo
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
    error.value = err.response?.data?.message || 'Credenciales incorrectas o cuenta inactiva.';
  } finally {
    loading.value = false;
  }
};
</script>

<style scoped>
.login-wrapper {
  background-color: var(--color-bg, #f5f7fa);
  font-family: var(--font-ui, "Inter", system-ui, sans-serif);
}

.login-card {
  max-width: 480px;
  border-radius: 12px;
  overflow: hidden;
}

.bg-navy {
  background-color: #0c1a2e !important;
}

.text-gold {
  color: #fbbf24 !important;
}

.text-gold-light {
  color: #fde68a !important;
}

.brand-shield-circle {
  width: 52px;
  height: 52px;
  background: rgba(255, 255, 255, 0.12);
  border: 1px solid rgba(251, 191, 36, 0.5);
}

.hover-link:hover {
  background-color: rgba(0, 0, 0, 0.05);
}

.btn-primary {
  background-color: var(--color-primary, #1E40AF);
  border-color: var(--color-primary, #1E40AF);
}

.btn-primary:hover:not(:disabled) {
  background-color: var(--color-primary-hover, #172554);
  border-color: var(--color-primary-hover, #172554);
}
</style>
