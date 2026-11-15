<template>
  <div class="layout-container">
    <!-- BARRA LATERAL (SIDEBAR) -->
    <aside class="sidebar-executive" :class="{ 'sidebar-open': mobileOpen }">
      <!-- Identidad y Marca Superior -->
      <div class="sidebar-header">
        <div class="brand-box">
          <div class="brand-text">
            <h1 class="brand-title">AUPFICH</h1>
            <p class="brand-sub">Asociación Universitaria de Profesores de la Facultad Integral del Chaco</p>
          </div>
        </div>
        <button class="d-lg-none btn-close-sidebar" @click="mobileOpen = false">
          <i class="bi bi-x-lg"></i>
        </button>
      </div>

      <!-- Menú de Navegación por Rol -->
      <nav class="sidebar-nav">
        <!-- ROL: PRESIDENTE -->
        <template v-if="auth.isPresidente">
          <div class="nav-section-title">SEGURIDAD Y SISTEMA</div>
          <router-link to="/usuarios" class="nav-item-link" @click="mobileOpen = false">
            <i class="bi bi-shield-lock-fill"></i>
            <span>Usuarios y Cargos</span>
          </router-link>
          <router-link to="/backups" class="nav-item-link" @click="mobileOpen = false">
            <i class="bi bi-hdd-network-fill"></i>
            <span>Copias de Seguridad</span>
          </router-link>

          <div class="nav-section-title mt-3">FINANZAS Y CONTROL</div>
          <router-link to="/finanzas/egresos" class="nav-item-link" @click="mobileOpen = false">
            <i class="bi bi-check-circle-fill"></i>
            <span>Autorización de Egresos</span>
          </router-link>

          <div class="nav-section-title mt-3">GESTIÓN GREMIAL</div>
          <router-link to="/documentos" class="nav-item-link" @click="mobileOpen = false">
            <i class="bi bi-folder2-open"></i>
            <span>Gestión Documental</span>
          </router-link>
          <router-link to="/comunicacion/pendientes" class="nav-item-link" @click="mobileOpen = false">
            <i class="bi bi-megaphone-fill"></i>
            <span>Aprobación de Avisos</span>
          </router-link>
          <router-link to="/padron" class="nav-item-link" @click="mobileOpen = false">
            <i class="bi bi-people-fill"></i>
            <span>Padrón de Docentes</span>
          </router-link>
          <router-link to="/tramites/bandeja" class="nav-item-link" @click="mobileOpen = false">
            <i class="bi bi-inbox-fill"></i>
            <span>Bandeja de Trámites</span>
          </router-link>
          <router-link to="/calendario" class="nav-item-link" @click="mobileOpen = false">
            <i class="bi bi-calendar3"></i>
            <span>Calendario Institucional</span>
          </router-link>
        </template>

        <!-- ROL: SECRETARIO/A GENERAL -->
        <template v-else-if="auth.isSecretarioGeneral">
          <div class="nav-section-title">ADMINISTRACIÓN GENERAL</div>
          <router-link to="/padron" class="nav-item-link" @click="mobileOpen = false">
            <i class="bi bi-people-fill"></i>
            <span>Padrón de Afiliados</span>
          </router-link>
          <router-link to="/documentos" class="nav-item-link" @click="mobileOpen = false">
            <i class="bi bi-folder2-open"></i>
            <span>Actas y Resoluciones</span>
          </router-link>
          <router-link to="/comunicacion/redaccion" class="nav-item-link" @click="mobileOpen = false">
            <i class="bi bi-megaphone-fill"></i>
            <span>Redacción de Avisos</span>
          </router-link>
          <router-link to="/tramites/bandeja" class="nav-item-link" @click="mobileOpen = false">
            <i class="bi bi-inbox-fill"></i>
            <span>Bandeja de Trámites</span>
          </router-link>
          <router-link to="/finanzas/egresos" class="nav-item-link" @click="mobileOpen = false">
            <i class="bi bi-cash-stack"></i>
            <span>Egresos</span>
          </router-link>
          <router-link to="/calendario" class="nav-item-link" @click="mobileOpen = false">
            <i class="bi bi-calendar3"></i>
            <span>Calendario Institucional</span>
          </router-link>
        </template>

        <!-- ROL: SECRETARIO/A DE HACIENDA -->
        <template v-else-if="auth.isSecretarioHacienda">
          <div class="nav-section-title">TESORERÍA Y FINANZAS</div>
          <router-link to="/finanzas/planilla-daf" class="nav-item-link" @click="mobileOpen = false">
            <i class="bi bi-receipt-cutoff"></i>
            <span>Planilla DAF & Cierre</span>
          </router-link>
          <router-link to="/finanzas/egresos" class="nav-item-link" @click="mobileOpen = false">
            <i class="bi bi-cash-stack"></i>
            <span>Solicitud de Egresos</span>
          </router-link>
          <router-link to="/documentos" class="nav-item-link" @click="mobileOpen = false">
            <i class="bi bi-graph-up-arrow"></i>
            <span>Balances y Reportes</span>
          </router-link>
          <router-link to="/padron" class="nav-item-link" @click="mobileOpen = false">
            <i class="bi bi-people-fill"></i>
            <span>Consulta de Padrón</span>
          </router-link>
          <router-link to="/calendario" class="nav-item-link" @click="mobileOpen = false">
            <i class="bi bi-calendar3"></i>
            <span>Calendario Institucional</span>
          </router-link>
        </template>

        <!-- ROL: DOCENTE AFILIADO -->
        <template v-else-if="auth.isDocenteAfiliado">
          <div class="nav-section-title">PORTAL DEL DOCENTE</div>
          <router-link to="/mis-aportes" class="nav-item-link" @click="mobileOpen = false">
            <i class="bi bi-wallet2"></i>
            <span>Mis Aportes</span>
          </router-link>
          <router-link to="/documentos" class="nav-item-link" @click="mobileOpen = false">
            <i class="bi bi-file-earmark-pdf-fill"></i>
            <span>Documentos Públicos</span>
          </router-link>
          <router-link to="/calendario" class="nav-item-link" @click="mobileOpen = false">
            <i class="bi bi-calendar3"></i>
            <span>Calendario Institucional</span>
          </router-link>
          <router-link to="/mis-tramites" class="nav-item-link" @click="mobileOpen = false">
            <i class="bi bi-journal-text"></i>
            <span>Mis Trámites</span>
          </router-link>
        </template>
      </nav>

      <!-- Pie de Barra Lateral: Cerrar Sesión -->
      <div class="sidebar-footer">
        <button
          type="button"
          class="btn-sidebar-logout"
          @click="auth.logout()"
          title="Cerrar Sesión"
        >
          <i class="bi bi-box-arrow-right"></i>
          <span>Cerrar Sesión</span>
        </button>
      </div>
    </aside>

    <!-- FONDO OSCURO EN DISPOSITIVOS MÓVILES -->
    <div
      v-if="mobileOpen"
      class="sidebar-overlay d-lg-none"
      @click="mobileOpen = false"
    ></div>

    <!-- ÁREA PRINCIPAL (CONTENIDO DERECHO) -->
    <div class="main-wrapper">
      <!-- Barra Superior (Topbar) -->
      <header class="topbar-executive">
        <div class="d-flex align-items-center gap-3">
          <button
            class="btn btn-icon d-lg-none text-navy"
            type="button"
            @click="mobileOpen = !mobileOpen"
          >
            <i class="bi bi-list fs-3"></i>
          </button>
        </div>

        <!-- Acciones Rápidas Superior -->
        <div class="d-flex align-items-center gap-3">
          <!-- Campana de Notificaciones (SRV-02) -->
          <div class="position-relative">
            <!-- Backdrop invisible para cerrar al hacer clic afuera -->
            <div
              v-if="showNotifDropdown"
              class="position-fixed top-0 start-0 w-100 h-100"
              style="z-index: 1040; background: transparent;"
              @click="showNotifDropdown = false"
            ></div>

            <button
              class="btn btn-icon text-secondary position-relative"
              type="button"
              style="z-index: 1045;"
              @click="showNotifDropdown = !showNotifDropdown"
            >
              <i class="bi bi-bell fs-5"></i>
              <span
                v-if="noLeidas > 0"
                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-white"
                style="font-size: 0.65rem;"
              >
                {{ noLeidas }}
              </span>
            </button>

            <!-- Dropdown Notificaciones -->
            <div
              v-if="showNotifDropdown"
              class="dropdown-menu dropdown-menu-end show shadow-lg notif-box p-0 mt-2"
              style="z-index: 1050;"
            >
              <div class="p-3 border-bottom d-flex justify-content-between align-items-center bg-light">
                <span class="fw-bold small text-navy"><i class="bi bi-bell-fill me-1"></i>Notificaciones</span>
                <button
                  v-if="notificaciones.length > 0"
                  class="btn btn-link btn-sm p-0 text-decoration-none small text-muted"
                  @click="marcarTodasLeidas"
                >
                  Marcar todas
                </button>
              </div>

              <div class="notif-scroll">
                <div
                  v-for="n in notificaciones"
                  :key="n.id"
                  class="p-2 border-bottom notif-item-row"
                  :class="{ 'unread': !n.leido }"
                  @click="handleNotifClick(n)"
                >
                  <div class="d-flex justify-content-between align-items-center mb-1">
                    <strong class="small text-dark">{{ n.titulo }}</strong>
                    <small class="text-muted text-xs">{{ formatTime(n.created_at) }}</small>
                  </div>
                  <div class="small text-secondary text-truncate">{{ n.mensaje }}</div>
                </div>

                <div v-if="notificaciones.length === 0" class="p-4 text-center text-muted small">
                  No tienes notificaciones pendientes.
                </div>
              </div>
            </div>
          </div>

          <!-- Perfil rápido -->
          <div class="d-flex align-items-center gap-2 border-start ps-3">
            <div class="user-avatar-circle small-avatar">
              {{ userInitial }}
            </div>
            <div class="d-none d-md-block text-start lh-1">
              <div class="fw-semibold small text-navy mb-1">{{ auth.user?.name }}</div>
              <div class="d-flex align-items-center gap-1">
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle text-xs py-0 px-2 fw-medium">
                  {{ cargoLabel(auth.user?.cargo) }}
                </span>
                <button
                  v-if="auth.hasDirectivaRole"
                  type="button"
                  class="btn btn-link btn-xs p-0 text-muted text-decoration-none ms-1"
                  style="font-size: 0.72rem;"
                  :title="auth.isDocenteAfiliado ? 'Cambiar a ' + cargoLabel(auth.user?.cargo_institucional) : 'Cambiar a Docente Afiliado'"
                  @click="cambiarRolActivo"
                >
                  <i class="bi bi-arrow-left-right text-primary me-1"></i>
                  <span class="text-primary fw-semibold">{{ auth.isDocenteAfiliado ? cargoLabel(auth.user?.cargo_institucional) : 'Modo Docente' }}</span>
                </button>
              </div>
            </div>
          </div>
        </div>
      </header>

      <!-- Contenedor de la Vista Actual -->
      <main class="page-content-wrapper">
        <router-view></router-view>
      </main>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore, api } from '@/stores/auth';

const auth = useAuthStore();
const router = useRouter();

const mobileOpen = ref(false);
const showNotifDropdown = ref(false);
const notificaciones = ref<any[]>([]);

const userInitial = computed(() => {
  return auth.user?.name ? auth.user.name.charAt(0).toUpperCase() : 'U';
});

const noLeidas = computed(() => {
  return notificaciones.value.filter((n) => !n.leido).length;
});

const cargoLabel = (cargo?: string) => {
  switch (cargo) {
    case 'presidente':
      return 'Presidente';
    case 'secretario_general':
      return 'Secretario/a General';
    case 'secretario_hacienda':
      return 'Secretario/a de Hacienda';
    case 'docente_afiliado':
      return 'Docente Afiliado';
    default:
      return cargo || 'Usuario';
  }
};

const cambiarRolActivo = async () => {
  const target = auth.isDocenteAfiliado ? auth.user?.cargo_institucional : 'docente_afiliado';
  if (!target) return;
  try {
    await auth.switchRole(target);
    if (target === 'docente_afiliado') {
      await router.push('/mis-aportes');
    } else if (target === 'secretario_hacienda') {
      await router.push('/finanzas/planilla-daf');
    } else if (target === 'secretario_general') {
      await router.push('/padron');
    } else {
      await router.push('/usuarios');
    }
  } catch (e) {
    console.error('Error al cambiar de rol:', e);
  }
};

const cargarNotificaciones = async () => {
  try {
    const res = await api.get('/api/notificaciones');
    notificaciones.value = res.data.notificaciones;
  } catch (err) {
    console.error('Error al cargar notificaciones:', err);
  }
};

const marcarTodasLeidas = async () => {
  try {
    await api.post('/api/notificaciones/leer-todas');
    notificaciones.value.forEach((n) => (n.leido = true));
  } catch (err) {
    console.error(err);
  }
};

const handleNotifClick = async (n: any) => {
  if (!n.leido && n.user_id != null && Number(n.user_id) === Number(auth.user?.id)) {
    try {
      await api.post(`/api/notificaciones/${n.id}/leer`);
      n.leido = true;
    } catch {}
  }

  showNotifDropdown.value = false;
  if (n.enlace) {
    router.push(n.enlace);
  }
};

const formatTime = (dateStr: string) => {
  if (!dateStr) return '';
  const d = new Date(dateStr);
  return d.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
};

onMounted(() => {
  cargarNotificaciones();
  router.afterEach(() => {
    mobileOpen.value = false;
    showNotifDropdown.value = false;
  });
});
</script>

<style scoped>
.layout-container {
  display: flex;
  min-height: 100vh;
  background-color: #f8fafc;
  font-family: 'Plus Jakarta Sans', 'Inter', system-ui, sans-serif;
}

/* SIDEBAR ESTILO EJECUTIVO */
.sidebar-executive {
  width: 260px;
  background: linear-gradient(180deg, #0f1e36 0%, #152943 100%);
  display: flex;
  flex-direction: column;
  position: fixed;
  top: 0;
  left: 0;
  bottom: 0;
  z-index: 1050;
  box-shadow: 4px 0 24px rgba(0, 0, 0, 0.15);
  transition: transform 0.25s ease;
}

.sidebar-header {
  padding: 22px 16px 18px;
  border-bottom: 1px solid rgba(255, 255, 255, 0.08);
  display: flex;
  align-items: center;
  justify-content: center;
  position: relative;
  text-align: center;
}

.brand-box {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  text-align: center;
  width: 100%;
}

.brand-text {
  text-align: center;
  width: 100%;
}

.brand-title {
  color: #ffffff;
  font-size: 1.35rem;
  font-weight: 800;
  margin: 0 0 4px 0;
  line-height: 1.1;
  letter-spacing: 1.5px;
  text-align: center;
}

.brand-sub {
  color: #94a3b8;
  font-size: 0.68rem;
  margin: 0;
  font-weight: 500;
  line-height: 1.35;
  text-align: center;
  padding: 0 4px;
}

.btn-close-sidebar {
  position: absolute;
  right: 14px;
  top: 50%;
  transform: translateY(-50%);
  background: none;
  border: none;
  color: #94a3b8;
  font-size: 1.3rem;
  cursor: pointer;
}

.sidebar-nav {
  flex: 1;
  padding: 16px 12px;
  overflow-y: auto;
}

.sidebar-nav::-webkit-scrollbar {
  width: 4px;
}
.sidebar-nav::-webkit-scrollbar-thumb {
  background: rgba(255, 255, 255, 0.15);
  border-radius: 4px;
}

.nav-section-title {
  color: #64748b;
  font-size: 0.65rem;
  font-weight: 700;
  letter-spacing: 1.2px;
  padding: 4px 10px 8px;
}

.nav-item-link {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 10px 14px;
  color: #cbd5e1;
  text-decoration: none;
  font-size: 0.88rem;
  font-weight: 500;
  border-radius: 8px;
  margin-bottom: 3px;
  transition: all 0.18s ease;
  cursor: pointer;
}

.nav-item-link i {
  font-size: 1.1rem;
  width: 20px;
  text-align: center;
  color: #94a3b8;
  transition: color 0.18s ease;
}

.nav-item-link:hover {
  background: rgba(255, 255, 255, 0.08);
  color: #ffffff;
}

.nav-item-link:hover i {
  color: #c9a84c;
}

.nav-item-link.router-link-active {
  background: rgba(201, 168, 76, 0.16);
  color: #ffffff;
  font-weight: 600;
  border-left: 3px solid #c9a84c;
}

.nav-item-link.router-link-active i {
  color: #eab308;
}

.sidebar-footer {
  padding: 14px 16px;
  border-top: 1px solid rgba(255, 255, 255, 0.08);
  background: rgba(0, 0, 0, 0.18);
}

.btn-sidebar-logout {
  background: rgba(239, 68, 68, 0.12);
  border: 1px solid rgba(239, 68, 68, 0.28);
  color: #fca5a5;
  font-size: 0.88rem;
  font-weight: 600;
  border-radius: 8px;
  padding: 9px 14px;
  transition: all 0.2s ease;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  width: 100%;
}

.btn-sidebar-logout i {
  font-size: 1.05rem;
}

.btn-sidebar-logout:hover {
  background: #dc2626;
  border-color: #dc2626;
  color: #ffffff;
  box-shadow: 0 4px 12px rgba(220, 38, 38, 0.35);
}

/* ÁREA DERECHA */
.main-wrapper {
  flex: 1;
  margin-left: 260px;
  display: flex;
  flex-direction: column;
  min-height: 100vh;
}

.topbar-executive {
  height: 64px;
  background: #ffffff;
  border-bottom: 1px solid #e2e8f0;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0 28px;
  position: sticky;
  top: 0;
  z-index: 100;
}

.text-navy {
  color: #0f1e36 !important;
}

.text-xs {
  font-size: 0.72rem;
}

.user-avatar-circle {
  width: 36px;
  height: 36px;
  border-radius: 50%;
  background-color: #f8fafc;
  border: 1.5px solid #cbd5e1;
  color: #334155;
  font-weight: 700;
  font-size: 0.95rem;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  user-select: none;
}

.page-content-wrapper {
  flex: 1;
  padding: 24px 28px;
}

.btn-icon {
  background: none;
  border: none;
  padding: 6px;
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: background 0.15s;
}

.btn-icon:hover {
  background-color: #f1f5f9;
}

/* NOTIFICACIONES */
.notif-box {
  width: 320px;
  max-width: calc(100vw - 32px);
  border-radius: 12px;
  overflow: hidden;
}

.notif-scroll {
  max-height: 320px;
  overflow-y: auto;
}

.notif-item-row {
  cursor: pointer;
  transition: background 0.15s;
}

.notif-item-row:hover {
  background-color: #f8fafc;
}

.notif-item-row.unread {
  background-color: #eff6ff;
}

/* RESPONSIVE */
@media (max-width: 991.98px) {
  .sidebar-executive {
    transform: translateX(-100%);
  }

  .sidebar-executive.sidebar-open {
    transform: translateX(0);
  }

  .main-wrapper {
    margin-left: 0;
  }

  .sidebar-overlay {
    position: fixed;
    inset: 0;
    background: rgba(15, 30, 54, 0.5);
    z-index: 1040;
    backdrop-filter: blur(2px);
  }

  .page-content-wrapper {
    padding: 18px 16px;
  }
}
</style>
