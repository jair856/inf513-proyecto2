<template>
    <!-- Enlace de accesibilidad: saltar al contenido principal -->
    <a href="#main-content" class="skip-link">Saltar al contenido</a>

    <div class="layout-container">
        <!-- BARRA LATERAL (SIDEBAR) -->
        <aside
            id="sidebar"
            class="sidebar-executive"
            :class="{ 'sidebar-open': mobileOpen }"
        >
            <!-- Cabecera: logo + botón cerrar -->
            <div class="sidebar-header">
                <div class="brand-box">
                    <img
                        :src="logoUrl"
                        alt="AUP, Asociación Universitaria de Profesores FICH-UAGRM"
                        class="sidebar-logo"
                    />
                </div>
                <button
                    class="d-lg-none btn-close-sidebar"
                    aria-label="Cerrar menú"
                    ref="btnCerrarRef"
                    @click="closeSidebar"
                >
                    <i class="bi bi-x-lg" aria-hidden="true"></i>
                </button>
            </div>

            <!-- Menú de Navegación por Rol -->
            <nav class="sidebar-nav">
                <!-- ROL: PRESIDENTE -->
                <template v-if="auth.isPresidente">
                    <div class="nav-section-title">Seguridad y Sistema</div>
                    <router-link
                        to="/usuarios"
                        class="nav-item-link"
                        @click="closeSidebar"
                    >
                        <i
                            class="bi bi-shield-lock-fill"
                            aria-hidden="true"
                        ></i>
                        <span>Usuarios y Cargos</span>
                    </router-link>

                    <div class="nav-section-title">Finanzas y Control</div>
                    <router-link
                        to="/finanzas/egresos"
                        class="nav-item-link"
                        @click="closeSidebar"
                    >
                        <i
                            class="bi bi-check-circle-fill"
                            aria-hidden="true"
                        ></i>
                        <span>Autorización de Egresos</span>
                    </router-link>

                    <div class="nav-section-title">Gestión Gremial</div>
                    <router-link
                        to="/documentos"
                        class="nav-item-link"
                        @click="closeSidebar"
                    >
                        <i class="bi bi-folder2-open" aria-hidden="true"></i>
                        <span>Gestión Documental</span>
                    </router-link>
                    <router-link
                        to="/comunicacion/pendientes"
                        class="nav-item-link"
                        @click="closeSidebar"
                    >
                        <i class="bi bi-megaphone-fill" aria-hidden="true"></i>
                        <span>Aprobación de Avisos</span>
                    </router-link>
                    <router-link
                        to="/buzon"
                        class="nav-item-link"
                        @click="closeSidebar"
                    >
                        <i
                            class="bi bi-chat-square-text"
                            aria-hidden="true"
                        ></i>
                        <span>Buzón de Mensajes</span>
                    </router-link>
                    <router-link
                        to="/padron"
                        class="nav-item-link"
                        @click="closeSidebar"
                    >
                        <i class="bi bi-people-fill" aria-hidden="true"></i>
                        <span>Padrón de Docentes</span>
                    </router-link>
                    <router-link
                        to="/calendario"
                        class="nav-item-link"
                        @click="closeSidebar"
                    >
                        <i class="bi bi-calendar3" aria-hidden="true"></i>
                        <span>Calendario Institucional</span>
                    </router-link>
                </template>

                <!-- ROL: SECRETARIO/A GENERAL -->
                <template v-else-if="auth.isSecretarioGeneral">
                    <div class="nav-section-title">Administración General</div>
                    <router-link
                        to="/padron"
                        class="nav-item-link"
                        @click="closeSidebar"
                    >
                        <i class="bi bi-people-fill" aria-hidden="true"></i>
                        <span>Padrón de Afiliados</span>
                    </router-link>
                    <router-link
                        to="/documentos"
                        class="nav-item-link"
                        @click="closeSidebar"
                    >
                        <i class="bi bi-folder2-open" aria-hidden="true"></i>
                        <span>Gestión Documental</span>
                    </router-link>
                    <router-link
                        to="/comunicacion/redaccion"
                        class="nav-item-link"
                        @click="closeSidebar"
                    >
                        <i class="bi bi-megaphone-fill" aria-hidden="true"></i>
                        <span>Redacción de Avisos</span>
                    </router-link>
                    <router-link
                        to="/buzon"
                        class="nav-item-link"
                        @click="closeSidebar"
                    >
                        <i
                            class="bi bi-chat-square-text"
                            aria-hidden="true"
                        ></i>
                        <span>Buzón de Mensajes</span>
                    </router-link>
                    <router-link
                        to="/finanzas/egresos"
                        class="nav-item-link"
                        @click="closeSidebar"
                    >
                        <i class="bi bi-cash-stack" aria-hidden="true"></i>
                        <span>Solicitud de Egreso</span>
                    </router-link>
                    <router-link
                        to="/calendario"
                        class="nav-item-link"
                        @click="closeSidebar"
                    >
                        <i class="bi bi-calendar3" aria-hidden="true"></i>
                        <span>Calendario Institucional</span>
                    </router-link>
                </template>

                <!-- ROL: SECRETARIO/A DE HACIENDA -->
                <template v-else-if="auth.isSecretarioHacienda">
                    <div class="nav-section-title">Tesorería y Finanzas</div>
                    <router-link
                        to="/finanzas/planilla-daf"
                        class="nav-item-link"
                        @click="closeSidebar"
                    >
                        <i class="bi bi-wallet2" aria-hidden="true"></i>
                        <span>Gestión de Ingresos</span>
                    </router-link>
                    <router-link
                        to="/finanzas/egresos"
                        class="nav-item-link"
                        @click="closeSidebar"
                    >
                        <i class="bi bi-cash-stack" aria-hidden="true"></i>
                        <span>Gestión de Egresos</span>
                    </router-link>
                    <router-link
                        to="/buzon"
                        class="nav-item-link"
                        @click="closeSidebar"
                    >
                        <i
                            class="bi bi-chat-square-text"
                            aria-hidden="true"
                        ></i>
                        <span>Buzón de Mensajes</span>
                    </router-link>
                    <router-link
                        to="/documentos"
                        class="nav-item-link"
                        @click="closeSidebar"
                    >
                        <i class="bi bi-folder2-open" aria-hidden="true"></i>
                        <span>Gestión Documental</span>
                    </router-link>
                    <router-link
                        to="/padron"
                        class="nav-item-link"
                        @click="closeSidebar"
                    >
                        <i class="bi bi-people-fill" aria-hidden="true"></i>
                        <span>Consulta de Padrón</span>
                    </router-link>
                    <router-link
                        to="/calendario"
                        class="nav-item-link"
                        @click="closeSidebar"
                    >
                        <i class="bi bi-calendar3" aria-hidden="true"></i>
                        <span>Calendario Institucional</span>
                    </router-link>
                </template>

                <!-- ROL: DOCENTE AFILIADO -->
                <template v-else-if="auth.isDocenteAfiliado">
                    <div class="nav-section-title">Portal del Docente</div>
                    <router-link
                        to="/mis-aportes"
                        class="nav-item-link"
                        @click="closeSidebar"
                    >
                        <i class="bi bi-shield-check" aria-hidden="true"></i>
                        <span>Transparencia Institucional</span>
                    </router-link>
                    <router-link
                        to="/mi-buzon"
                        class="nav-item-link"
                        @click="closeSidebar"
                    >
                        <i
                            class="bi bi-chat-square-text"
                            aria-hidden="true"
                        ></i>
                        <span>Mi Buzón</span>
                    </router-link>
                    <router-link
                        to="/documentos"
                        class="nav-item-link"
                        @click="closeSidebar"
                    >
                        <i
                            class="bi bi-file-earmark-pdf-fill"
                            aria-hidden="true"
                        ></i>
                        <span>Documentos Públicos</span>
                    </router-link>
                    <router-link
                        to="/calendario"
                        class="nav-item-link"
                        @click="closeSidebar"
                    >
                        <i class="bi bi-calendar3" aria-hidden="true"></i>
                        <span>Calendario Institucional</span>
                    </router-link>
                </template>
            </nav>

            <!-- Pie de Barra Lateral: Cerrar Sesión -->
            <div class="sidebar-footer">
                <button
                    type="button"
                    class="btn-sidebar-logout"
                    @click="auth.logout()"
                >
                    <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                    <span>Cerrar Sesión</span>
                </button>
            </div>
        </aside>

        <!-- FONDO OSCURO EN DISPOSITIVOS MÓVILES -->
        <div
            v-if="mobileOpen"
            class="sidebar-overlay d-lg-none"
            @click="closeSidebar"
        ></div>

        <!-- ÁREA PRINCIPAL (CONTENIDO DERECHO) -->
        <div class="main-wrapper">
            <!-- Barra Superior (Topbar) -->
            <header class="topbar-executive">
                <div class="d-flex align-items-center gap-3">
                    <button
                        ref="btnAbrirRef"
                        class="btn-menu-toggle d-lg-none"
                        type="button"
                        :aria-expanded="mobileOpen"
                        aria-controls="sidebar"
                        @click="openSidebar"
                    >
                        <i class="bi bi-list" aria-hidden="true"></i>
                        <span>Menú</span>
                    </button>
                </div>

                <!-- Acciones Rápidas Superior -->
                <div class="d-flex align-items-center gap-2 gap-sm-3">
                    <!-- Campana de Notificaciones (SRV-02) -->
                    <div class="position-relative">
                        <!-- Backdrop invisible para cerrar al hacer clic afuera -->
                        <div
                            v-if="showNotifDropdown"
                            class="position-fixed top-0 start-0 w-100 h-100"
                            style="z-index: 1040; background: transparent"
                            @click="showNotifDropdown = false"
                        ></div>

                        <button
                            class="btn btn-icon text-secondary position-relative"
                            type="button"
                            aria-label="Notificaciones"
                            :aria-expanded="showNotifDropdown"
                            style="z-index: 1045"
                            @click="showNotifDropdown = !showNotifDropdown"
                        >
                            <i class="bi bi-bell fs-5" aria-hidden="true"></i>
                            <span
                                v-if="noLeidas > 0"
                                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border-white notif-badge border"
                            >
                                {{ noLeidas }}
                            </span>
                        </button>

                        <!-- Dropdown Notificaciones -->
                        <div
                            v-if="showNotifDropdown"
                            class="dropdown-menu dropdown-menu-end show shadow-lg notif-box p-0 mt-2"
                            style="z-index: 1050"
                        >
                            <div
                                class="border-bottom d-flex justify-content-between align-items-center gap-2 bg-light notif-header"
                            >
                                <span
                                    class="fw-bold small text-navy flex-shrink-0"
                                    ><i
                                        class="bi bi-bell-fill me-1"
                                        aria-hidden="true"
                                    ></i
                                    >Notificaciones</span
                                >
                                <div class="d-flex align-items-center gap-2">
                                    <button
                                        v-if="noLeidas > 0"
                                        type="button"
                                        class="btn btn-link btn-sm p-0 text-decoration-none notif-action-link text-muted text-nowrap"
                                        @click="marcarTodasLeidas"
                                    >
                                        Marcar todas
                                    </button>
                                    <button
                                        v-if="tieneLeidas"
                                        type="button"
                                        class="btn btn-outline-secondary btn-sm notif-clear-btn text-nowrap"
                                        :disabled="limpiandoLeidas"
                                        title="Borrar notificaciones ya consultadas"
                                        aria-label="Borrar notificaciones ya consultadas"
                                        @click="borrarNotificacionesLeidas"
                                    >
                                        <span
                                            v-if="limpiandoLeidas"
                                            class="spinner-border spinner-border-sm"
                                            aria-hidden="true"
                                        ></span>
                                        <i
                                            v-else
                                            class="bi bi-trash3"
                                            aria-hidden="true"
                                        ></i>
                                        <span>Borrar leídas</span>
                                    </button>
                                </div>
                            </div>

                            <div class="notif-scroll">
                                <button
                                    v-for="n in notificaciones"
                                    :key="n.id"
                                    type="button"
                                    class="notif-item-btn"
                                    :class="{ unread: !n.leido }"
                                    @click="handleNotifClick(n)"
                                >
                                    <div
                                        class="d-flex justify-content-between align-items-center mb-1 gap-2"
                                    >
                                        <strong
                                            class="small text-dark d-inline-flex align-items-center gap-1"
                                        >
                                            <span
                                                v-if="!n.leido"
                                                class="notif-dot"
                                                aria-hidden="true"
                                            ></span>
                                            <span>{{ n.titulo }}</span>
                                        </strong>
                                        <small
                                            class="text-muted flex-shrink-0"
                                            >{{
                                                formatTime(n.created_at)
                                            }}</small
                                        >
                                    </div>
                                    <div
                                        class="small text-secondary text-truncate"
                                    >
                                        {{ n.mensaje }}
                                    </div>
                                </button>

                                <div
                                    v-if="notificaciones.length === 0"
                                    class="p-4 text-muted small text-center"
                                >
                                    No tienes notificaciones.
                                </div>
                            </div>

                            <!-- Control de notificaciones push en dispositivo (móvil / computadora) -->
                            <div
                                class="notif-push-footer p-3 border-top bg-light"
                            >
                                <div
                                    v-if="pushSuscrito"
                                    class="d-flex flex-column gap-2"
                                >
                                    <div
                                        class="d-flex align-items-center justify-content-between gap-2 small"
                                    >
                                        <span
                                            class="fw-semibold text-success d-inline-flex align-items-center gap-1"
                                        >
                                            <i
                                                class="bi bi-check-circle-fill"
                                                aria-hidden="true"
                                            ></i>
                                            <span
                                                >Alertas activas en
                                                {{
                                                    pushEsMovil
                                                        ? 'tu celular'
                                                        : 'este equipo'
                                                }}</span
                                            >
                                        </span>
                                        <span
                                            v-if="pushDispositivosCount > 1"
                                            class="badge bg-white text-secondary border"
                                        >
                                            {{ pushDispositivosCount }} disp.
                                        </span>
                                    </div>
                                    <button
                                        type="button"
                                        class="btn btn-outline-secondary btn-sm w-100"
                                        :disabled="pushCargando"
                                        @click="desactivarNotificaciones"
                                    >
                                        Desactivar
                                    </button>
                                </div>

                                <div
                                    v-else-if="
                                        pushSoportado &&
                                        pushServidorHabilitado &&
                                        pushPermiso !== 'denied'
                                    "
                                >
                                    <button
                                        type="button"
                                        class="btn btn-primary btn-sm w-100 d-inline-flex align-items-center justify-content-center gap-1"
                                        :disabled="pushCargando"
                                        @click="activarNotificaciones"
                                    >
                                        <span
                                            v-if="pushCargando"
                                            class="spinner-border spinner-border-sm me-1"
                                            aria-hidden="true"
                                        ></span>
                                        <i
                                            v-else
                                            class="bi"
                                            :class="
                                                pushEsMovil
                                                    ? 'bi-phone-vibrate'
                                                    : 'bi-laptop'
                                            "
                                            aria-hidden="true"
                                        ></i>
                                        <span>{{
                                            pushEsMovil
                                                ? 'Recibir avisos en este celular'
                                                : 'Recibir avisos en este equipo'
                                        }}</span>
                                    </button>
                                </div>

                                <div
                                    v-else-if="pushPermiso === 'denied'"
                                    class="small text-muted"
                                >
                                    <i
                                        class="bi bi-slash-circle me-1 text-danger"
                                        aria-hidden="true"
                                    ></i>
                                    Permiso bloqueado en el navegador.
                                    Habilítalo desde el ícono de candado en la
                                    barra de dirección.
                                </div>

                                <div
                                    v-else-if="pushNecesitaInstalarIos"
                                    class="small text-muted"
                                >
                                    <i
                                        class="bi bi-phone me-1 text-primary"
                                        aria-hidden="true"
                                    ></i>
                                    En iPhone/iPad: toca
                                    <strong>Compartir</strong> y
                                    <strong
                                        >Agregar a pantalla de inicio</strong
                                    >
                                    para recibir avisos.
                                </div>

                                <div
                                    v-else-if="pushRequiereHttps"
                                    class="small text-muted"
                                >
                                    <i
                                        class="bi bi-shield-lock me-1"
                                        aria-hidden="true"
                                    ></i>
                                    Las alertas push fuera del sistema requieren
                                    conexión HTTPS.
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Botón de Cambio de Cargo / Modo Docente (si es Directiva) -->
                    <button
                        v-if="auth.hasDirectivaRole"
                        type="button"
                        class="btn-topbar-role"
                        :title="
                            auth.isDocenteAfiliado
                                ? 'Cambiar a ' +
                                  cargoLabel(auth.user?.cargo_institucional)
                                : 'Cambiar a Docente Afiliado'
                        "
                        @click="cambiarRolActivo"
                    >
                        <i
                            class="bi bi-arrow-left-right"
                            aria-hidden="true"
                        ></i>
                        <span class="d-none d-sm-inline">{{
                            auth.isDocenteAfiliado
                                ? cargoLabel(auth.user?.cargo_institucional)
                                : 'Modo Docente'
                        }}</span>
                    </button>

                    <!-- Perfil de Usuario en Topbar: Avatar + Nombre + Cargo -->
                    <div
                        class="d-flex align-items-center gap-2 border-start ps-2 ps-sm-3"
                    >
                        <div
                            class="user-avatar-circle small-avatar flex-shrink-0"
                        >
                            {{ userInitial }}
                        </div>
                        <div
                            class="d-none d-sm-flex flex-column justify-content-center text-start"
                            style="line-height: 1.2"
                        >
                            <span
                                class="fw-bold text-dark text-truncate"
                                style="font-size: 0.88rem; max-width: 180px"
                            >
                                {{ auth.user?.name }}
                            </span>
                            <span class="text-muted" style="font-size: 0.76rem">
                                {{ cargoLabel(auth.user?.cargo) }}
                            </span>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Contenedor de la Vista Actual -->
            <main id="main-content" class="page-content-wrapper">
                <router-view></router-view>
            </main>
        </div>

        <ModalCambioPassword :show="auth.mustChangePassword" is-obligatorio />

        <NotificacionesPushBanner />
    </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted, onBeforeUnmount } from 'vue';
import { useRouter } from 'vue-router';
import ModalCambioPassword from '@/components/ModalCambioPassword.vue';
import NotificacionesPushBanner from '@/components/NotificacionesPushBanner.vue';
import { avisar } from '@/composables/useAviso';
import { useWebPush } from '@/composables/useWebPush';
import { useAuthStore, api } from '@/stores/auth';

const auth = useAuthStore();
const router = useRouter();
const {
    soportado: pushSoportado,
    requiereHttps: pushRequiereHttps,
    esMovil: pushEsMovil,
    necesitaInstalarIos: pushNecesitaInstalarIos,
    servidorHabilitado: pushServidorHabilitado,
    permiso: pushPermiso,
    suscrito: pushSuscrito,
    cargando: pushCargando,
    dispositivosCount: pushDispositivosCount,
    inicializarWebPush,
    activarNotificaciones,
    desactivarNotificaciones,
} = useWebPush();

const mobileOpen = ref(false);
const showNotifDropdown = ref(false);
const notificaciones = ref<any[]>([]);
const limpiandoLeidas = ref(false);
const btnAbrirRef = ref<HTMLElement | null>(null);
const btnCerrarRef = ref<HTMLElement | null>(null);

// Guardaremos el removeGuard para limpieza
let removeAfterEach: (() => void) | null = null;

// URL del logo: quita la barra final de basePath antes de concatenar
const logoUrl = computed(() => {
    const cfg = (window as any).APP_CONFIG;
    const base = cfg?.basePath ? cfg.basePath.replace(/\/$/, '') : '';

    return base + '/images/logo-horizontal.png';
});

const userInitial = computed(() => {
    return auth.user?.name ? auth.user.name.charAt(0).toUpperCase() : 'U';
});

const noLeidas = computed(() => {
    return notificaciones.value.filter((n) => !n.leido).length;
});

const tieneLeidas = computed(() => {
    return notificaciones.value.some((n) => Boolean(n.leido));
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

// Bloquea el scroll del body al abrir el cajón y lo libera al cerrar
const lockBody = () => {
    document.body.classList.add('sidebar-body-lock');
};
const unlockBody = () => {
    document.body.classList.remove('sidebar-body-lock');
};

const openSidebar = () => {
    mobileOpen.value = true;
    lockBody();
    // Mueve el foco al botón de cerrar en el próximo tick
    setTimeout(() => {
        btnCerrarRef.value?.focus();
    }, 50);
};

const closeSidebar = () => {
    mobileOpen.value = false;
    unlockBody();
    // Devuelve el foco al botón de menú
    setTimeout(() => {
        btnAbrirRef.value?.focus();
    }, 50);
};

// Cierra el cajón y/o notificaciones con Escape
const handleKeydown = (e: KeyboardEvent) => {
    if (e.key === 'Escape') {
        if (showNotifDropdown.value) {
            showNotifDropdown.value = false;
        }

        if (mobileOpen.value) {
            closeSidebar();
        }
    }
};

const cambiarRolActivo = async () => {
    const target = auth.isDocenteAfiliado
        ? auth.user?.cargo_institucional
        : 'docente_afiliado';

    if (!target) {
        return;
    }

    try {
        await auth.switchRole(target);
        await cargarNotificaciones();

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

const borrarNotificacionesLeidas = async () => {
    if (limpiandoLeidas.value || !tieneLeidas.value) {
        return;
    }

    limpiandoLeidas.value = true;

    try {
        await api.delete('/api/notificaciones/leidas');
        await cargarNotificaciones();
    } catch {
        avisar(
            'No se pudieron borrar las notificaciones consultadas.',
            'error',
        );
    } finally {
        limpiandoLeidas.value = false;
    }
};

const navegarAEnlaceNotificacion = async (rawEnlace?: string | null) => {
    const destino = typeof rawEnlace === 'string' ? rawEnlace.trim() : '';

    if (!destino || !destino.startsWith('/') || destino.startsWith('//')) {
        avisar('Esta notificación es solo informativa.', 'info');

        return;
    }

    const resolved = router.resolve(destino);
    const noEncontrada =
        !resolved.matched.length ||
        resolved.matched.some((record) => record.path === '/:pathMatch(.*)*');

    if (noEncontrada) {
        avisar(
            'La sección de esta notificación ya no está disponible.',
            'info',
        );

        return;
    }

    const allowedRoles = resolved.meta?.roles as string[] | undefined;
    const cargoActual = auth.user?.cargo;

    if (allowedRoles && !allowedRoles.includes(cargoActual)) {
        try {
            if (
                allowedRoles.includes('docente_afiliado') &&
                auth.hasDirectivaRole
            ) {
                await auth.switchRole('docente_afiliado');
                await cargarNotificaciones();
                avisar(
                    'Se cambió a Modo Docente para abrir esta notificación.',
                    'info',
                );
            } else if (
                auth.isDocenteAfiliado &&
                auth.user?.cargo_institucional &&
                allowedRoles.includes(auth.user.cargo_institucional)
            ) {
                const cargoInstitucional = auth.user.cargo_institucional;
                await auth.switchRole(cargoInstitucional);
                await cargarNotificaciones();
                avisar(
                    `Se cambió a ${cargoLabel(cargoInstitucional)} para abrir esta notificación.`,
                    'info',
                );
            } else {
                avisar(
                    'Tu cargo actual no tiene acceso a la sección de esta notificación.',
                    'error',
                );

                return;
            }
        } catch {
            avisar(
                'No se pudo cambiar de cargo para abrir esta notificación.',
                'error',
            );

            return;
        }
    }

    await router.push(destino);
};

const handleNotifClick = async (n: any) => {
    const esPropia =
        n.user_id != null && Number(n.user_id) === Number(auth.user?.id);
    const esDelCargoActivo =
        n.cargo_destino != null && n.cargo_destino === auth.user?.cargo;

    showNotifDropdown.value = false;

    if (!n.leido && (esPropia || esDelCargoActivo)) {
        try {
            await api.post(`/api/notificaciones/${n.id}/leer`);
            n.leido = true;
        } catch {}
    }

    await navegarAEnlaceNotificacion(n.enlace);
};

const formatTime = (dateStr: string) => {
    if (!dateStr) {
        return '';
    }

    const d = new Date(dateStr);

    return d.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
};

const handleVisibilityChange = () => {
    if (document.visibilityState === 'visible') {
        void cargarNotificaciones();
    }
};

onMounted(() => {
    cargarNotificaciones();
    void inicializarWebPush({
        onPushReceived: () => {
            void cargarNotificaciones();
        },
        onNavigate: (url: string) => {
            void navegarAEnlaceNotificacion(url);
        },
    });
    document.addEventListener('keydown', handleKeydown);
    document.addEventListener('visibilitychange', handleVisibilityChange);
    removeAfterEach = router.afterEach(() => {
        if (mobileOpen.value) {
            mobileOpen.value = false;
            unlockBody();
        }

        showNotifDropdown.value = false;
    });
});

onBeforeUnmount(() => {
    document.removeEventListener('keydown', handleKeydown);
    document.removeEventListener('visibilitychange', handleVisibilityChange);

    if (removeAfterEach) {
        removeAfterEach();
        removeAfterEach = null;
    }

    unlockBody();
});
</script>

<style scoped>
.layout-container {
    display: flex;
    min-height: 100vh;
    background-color: var(--color-bg);
}

/* SIDEBAR */
.sidebar-executive {
    width: 260px;
    background: var(--color-surface);
    border-right: 1px solid var(--color-border);
    display: flex;
    flex-direction: column;
    position: fixed;
    top: 0;
    left: 0;
    bottom: 0;
    height: 100vh;
    height: 100dvh;
    z-index: 1060;
    box-shadow: 2px 0 8px rgba(0, 0, 0, 0.06);
    transition: transform 0.2s ease;
}

.sidebar-header {
    padding: 16px 14px;
    border-bottom: 1px solid var(--color-border);
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    flex-shrink: 0;
    text-align: center;
}

.brand-box {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
}

.sidebar-logo {
    max-width: 200px;
    width: 100%;
    height: auto;
    display: block;
    margin: 0 auto;
    object-fit: contain;
}

.btn-close-sidebar {
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(0, 0, 0, 0.04);
    border: 1px solid rgba(0, 0, 0, 0.08);
    color: var(--color-muted);
    font-size: 1.15rem;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    border-radius: 8px;
    flex-shrink: 0;
    transition: all 0.15s ease;
    z-index: 2;
}

.btn-close-sidebar:hover {
    background-color: rgba(220, 38, 38, 0.1);
    color: #dc2626;
    border-color: rgba(220, 38, 38, 0.25);
}

@media (max-width: 991.98px) {
    .sidebar-header {
        padding-left: 12px;
        padding-right: 50px; /* Reserva espacio exclusivo para el botón cerrar sin tocar el logo */
    }

    .sidebar-logo {
        max-width: 165px;
        max-height: 46px;
    }
}

/* Botón de cambio de rol en la barra superior */
.btn-topbar-role {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    min-height: 34px;
    padding: 5px 12px;
    background: var(--color-info-bg);
    border: 1.5px solid var(--color-primary);
    border-radius: 20px;
    color: var(--color-primary);
    font-size: var(--text-sm);
    font-weight: 600;
    cursor: pointer;
    white-space: nowrap;
    transition: all 0.15s ease;
}

.btn-topbar-role:hover {
    background: var(--color-primary);
    color: #ffffff;
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(0, 68, 238, 0.25);
}

/* NAV */
.sidebar-nav {
    flex: 1;
    min-height: 0;
    padding: 12px 10px;
    overflow-y: auto;
}

.sidebar-nav::-webkit-scrollbar {
    width: 4px;
}
.sidebar-nav::-webkit-scrollbar-thumb {
    background: var(--color-border);
    border-radius: 4px;
}

.nav-section-title {
    color: var(--color-muted);
    font-size: 1rem;
    font-weight: 600;
    padding: 8px 10px 4px;
}

.nav-item-link {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 0 14px;
    min-height: var(--control-h);
    color: var(--color-text);
    text-decoration: none;
    font-size: 1rem;
    font-weight: 500;
    border-radius: 8px;
    margin-bottom: 2px;
    transition:
        background-color 0.15s ease,
        color 0.15s ease;
    cursor: pointer;
}

.nav-item-link i {
    font-size: 1.1rem;
    width: 20px;
    text-align: center;
    color: var(--color-muted);
    flex-shrink: 0;
    transition: color 0.15s ease;
}

.nav-item-link:hover {
    background: var(--color-bg);
    color: var(--color-primary);
}

.nav-item-link:hover i {
    color: var(--color-primary);
}

.nav-item-link.router-link-active {
    background: var(--color-info-bg);
    color: var(--color-primary);
    font-weight: 600;
    border-left: 3px solid var(--color-primary);
    padding-left: 11px;
}

.nav-item-link.router-link-active i {
    color: var(--color-primary);
}

/* PIE DEL SIDEBAR */
.sidebar-footer {
    flex-shrink: 0;
    padding: 12px 16px;
    border-top: 1px solid var(--color-border);
}

.btn-sidebar-logout {
    background: transparent;
    border: 1.5px solid var(--color-border);
    color: var(--color-muted);
    font-size: var(--text-sm);
    font-weight: 600;
    border-radius: 8px;
    padding: 0 14px;
    min-height: var(--control-h);
    transition:
        background-color 0.15s ease,
        border-color 0.15s ease,
        color 0.15s ease;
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
    background: var(--color-danger-bg);
    border-color: var(--color-danger);
    color: var(--color-danger);
}

/* ÁREA DERECHA */
.main-wrapper {
    min-width: 0;
    flex: 1;
    margin-left: 260px;
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}

.topbar-executive {
    height: var(--header-h);
    background: var(--color-surface);
    border-bottom: 1px solid var(--color-border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 28px;
    position: sticky;
    top: 0;
    z-index: 1050;
}

.text-navy {
    color: var(--color-text) !important;
}

/* Botón de menú hamburguesa con texto visible */
.btn-menu-toggle {
    display: flex;
    align-items: center;
    gap: 6px;
    background: none;
    border: 1.5px solid var(--color-border);
    border-radius: 8px;
    padding: 0 12px;
    min-height: var(--control-h);
    color: var(--color-text);
    font-size: var(--text-sm);
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.15s ease;
}

.btn-menu-toggle i {
    font-size: 1.25rem;
}

.btn-menu-toggle:hover {
    background-color: var(--color-bg);
}

.user-avatar-circle {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background-color: var(--color-info-bg);
    border: 1.5px solid var(--color-border);
    color: var(--color-primary);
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
    padding: 0;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: background-color 0.15s ease;
    min-width: var(--control-h);
    min-height: var(--control-h);
}

.btn-icon:hover {
    background-color: var(--color-bg);
}

/* NOTIFICACIONES */
.notif-box {
    right: 0;
    left: auto;
    width: 320px;
    max-width: calc(100vw - 32px);
    border-radius: 12px;
    overflow: hidden;
}

@media (max-width: 575.98px) {
    .notif-box {
        position: fixed;
        top: 72px;
        left: 16px;
        right: 16px;
        width: auto;
        max-width: none;
    }
}

.notif-scroll {
    max-height: min(290px, calc(100dvh - 230px));
    overflow-y: auto;
}

.notif-header {
    padding: 10px 12px;
}

.notif-action-link {
    font-size: 0.78rem;
}

.notif-clear-btn {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: 0.75rem;
    line-height: 1.2;
    padding: 4px 8px;
    border-radius: 6px;
}

.notif-clear-btn:hover:not(:disabled) {
    color: var(--color-danger);
    border-color: var(--color-danger);
    background-color: var(--color-danger-bg);
}

.notif-push-footer {
    background-color: #f8fafc;
}

.notif-item-btn {
    display: block;
    width: 100%;
    text-align: left;
    background: none;
    border: none;
    border-bottom: 1px solid var(--color-border);
    padding: 10px 12px;
    min-height: var(--control-h);
    cursor: pointer;
    transition: background-color 0.15s ease;
}

.notif-item-btn:hover {
    background-color: var(--color-bg);
}

.notif-item-btn.unread {
    background-color: var(--color-info-bg);
}

.notif-dot {
    display: inline-block;
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background-color: var(--color-primary);
    flex-shrink: 0;
}

.notif-badge {
    font-size: 0.875rem;
    min-width: 18px;
    min-height: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* RESPONSIVE */
@media (min-width: 992px) and (max-width: 1366px) {
    .page-content-wrapper {
        padding: 20px 18px;
    }
}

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
        z-index: 1055;
        backdrop-filter: blur(2px);
    }

    .page-content-wrapper {
        padding: 18px 16px;
    }
}
</style>
