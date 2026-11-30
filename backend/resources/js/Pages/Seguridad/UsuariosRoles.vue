<template>
    <div>
        <!-- Encabezado de Página -->
        <div class="mb-4">
            <h4 class="fw-bold text-navy mb-1">
                <i class="bi bi-people-fill me-2 text-primary"></i>Gestión de
                Cuentas y Cargos
            </h4>
            <p class="text-muted small mb-0">
                Creación de cuentas por cargo y asignación de roles directivos.
            </p>
        </div>

        <!-- Alerta de cuenta de cargo creada -->
        <div
            v-if="nuevoUsuarioData"
            class="alert alert-success shadow-sm alert-dismissible fade show rounded-3 p-3 mb-4 border-0"
            role="alert"
        >
            <div class="d-flex align-items-start gap-2">
                <i class="bi bi-check-circle-fill fs-5 text-success"></i>
                <div>
                    <h6 class="fw-bold mb-1">Cuenta creada exitosamente</h6>
                    <div>
                        Titular:
                        <strong>{{ nuevoUsuarioData.user?.name }}</strong>
                    </div>
                    <div>
                        Correo:
                        <strong>{{
                            nuevoUsuarioData.user?.email ||
                            nuevoUsuarioData.email
                        }}</strong>
                    </div>
                    <small class="text-muted d-block mt-1">
                        El CI registrado será la contraseña inicial de acceso.
                    </small>
                </div>
            </div>
            <button
                type="button"
                class="btn-close"
                aria-label="Cerrar"
                @click="nuevoUsuarioData = null"
            ></button>
        </div>

        <!-- Métricas Rápidas -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div
                    class="card shadow-sm rounded-3 p-3 bg-white h-100 border-0"
                >
                    <div
                        class="d-flex align-items-center justify-content-between gap-2"
                    >
                        <div class="d-flex align-items-center gap-3">
                            <div
                                class="stat-icon-box bg-blue-subtle text-primary"
                            >
                                <i class="bi bi-people fs-4"></i>
                            </div>
                            <div class="text-muted fw-semibold">
                                TOTAL DE USUARIOS
                            </div>
                        </div>
                        <div class="fs-4 fw-bold text-navy flex-shrink-0">
                            {{ usuarios.length }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div
                    class="card shadow-sm rounded-3 p-3 bg-white h-100 border-0"
                >
                    <div
                        class="d-flex align-items-center justify-content-between gap-2"
                    >
                        <div class="d-flex align-items-center gap-3">
                            <div
                                class="stat-icon-box bg-success-subtle text-success"
                            >
                                <i class="bi bi-shield-check fs-4"></i>
                            </div>
                            <div class="text-muted fw-semibold">
                                CUENTAS ACTIVAS
                            </div>
                        </div>
                        <div class="fs-4 fw-bold text-success flex-shrink-0">
                            {{ usuariosActivosCount }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div
                    class="card shadow-sm rounded-3 p-3 bg-white h-100 border-0"
                >
                    <div
                        class="d-flex align-items-center justify-content-between gap-2"
                    >
                        <div class="d-flex align-items-center gap-3">
                            <div
                                class="stat-icon-box bg-warning-subtle text-warning-emphasis"
                            >
                                <i class="bi bi-award-fill fs-4"></i>
                            </div>
                            <div class="text-muted fw-semibold">
                                MIEMBROS DE DIRECTIVA
                            </div>
                        </div>
                        <div class="fs-4 fw-bold text-navy flex-shrink-0">
                            {{ directivaCount }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Buscador de Docente y Acción Principal -->
        <div
            class="card shadow-sm rounded-3 mb-4 bg-white border-0"
            style="overflow: visible !important"
        >
            <div class="card-body p-3" style="overflow: visible !important">
                <div class="row g-2 align-items-center justify-content-between">
                    <div class="col-md-7 col-lg-6 col-12">
                        <div class="d-flex align-items-center gap-2">
                            <div class="flex-grow-1">
                                <BuscadorDocente
                                    ref="buscadorDocenteRef"
                                    placeholder="Buscar por nombre o registro..."
                                    @select="onDocenteSelected"
                                    @clear="onClearDocente"
                                />
                            </div>
                            <button
                                type="button"
                                class="btn btn-outline-secondary d-inline-flex align-items-center justify-content-center gap-1.5 px-3"
                                style="height: 38px; white-space: nowrap"
                                @click="onClearDocente"
                                title="Limpiar búsqueda"
                            >
                                <i class="bi bi-arrow-counterclockwise"></i>
                                <span>Limpiar</span>
                            </button>
                        </div>
                    </div>
                    <div
                        class="col-md-5 col-lg-6 d-flex align-items-center justify-content-md-end gap-2 col-12 flex-wrap"
                    >
                        <template v-if="docenteFiltrado">
                            <span
                                class="badge bg-primary-subtle text-primary border-primary-subtle py-2 px-3 small border"
                            >
                                <i class="bi bi-person-check-fill me-1"></i
                                >{{ docenteFiltrado.nombres }}
                                {{ docenteFiltrado.apellidos }} (Reg:
                                {{ docenteFiltrado.codigo_docente }})
                            </span>
                        </template>
                        <button
                            class="btn btn-navy shadow-sm d-inline-flex align-items-center gap-2"
                            @click="openCreateModal"
                        >
                            <i class="bi bi-person-plus-fill"></i>
                            <span>Crear Cuenta de Cargo</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla Principal de Cuentas -->
        <div class="card shadow-sm rounded-3 bg-white overflow-hidden border-0">
            <div
                class="card-header bg-white py-3 px-3 border-bottom d-flex justify-content-between align-items-center"
            >
                <h6 class="fw-bold text-navy mb-0">
                    <i class="bi bi-person-lines-fill me-2 text-secondary"></i
                    >Directorio de Usuarios y Cargos
                </h6>
                <span
                    class="badge bg-light text-secondary small fw-normal border"
                >
                    {{
                        docenteFiltrado
                            ? `${usuariosOrdenados.length} de ${usuarios.length} cuentas`
                            : `${usuarios.length} cuentas registradas`
                    }}
                </span>
            </div>

            <!-- Alerta de Error de Carga -->
            <div
                v-if="errorMessage"
                class="alert alert-danger d-flex align-items-center justify-content-between p-3 rounded-3 mb-4"
            >
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                    <span>{{ errorMessage }}</span>
                </div>
                <button
                    class="btn btn-outline-danger btn-sm"
                    @click="cargarUsuarios"
                >
                    <i class="bi bi-arrow-clockwise me-1"></i>Reintentar
                </button>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table
                        class="table-hover mb-0 tabla-tarjetas table align-middle"
                    >
                        <thead
                            class="table-light text-secondary text-uppercase small"
                        >
                            <tr>
                                <th class="ps-3 py-2" style="min-width: 110px">
                                    Nombre
                                </th>
                                <th class="py-2" style="min-width: 120px">
                                    Correo Electrónico
                                </th>
                                <th class="py-2" style="width: 120px">
                                    Cargo / Rol
                                </th>
                                <th class="py-2" style="min-width: 120px">
                                    Docente Vinculado
                                </th>
                                <th
                                    class="py-2 text-center"
                                    style="width: 75px"
                                >
                                    Estado
                                </th>
                                <th
                                    class="py-2 px-2 text-center"
                                    style="width: 125px; white-space: nowrap"
                                >
                                    Acciones
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- ESTADO DE CARGA (SPINNER) -->
                            <tr v-if="loading">
                                <td colspan="6" class="py-5 text-center">
                                    <div
                                        class="spinner-border text-primary spinner-border-sm me-2"
                                        role="status"
                                    ></div>
                                    <span class="text-muted"
                                        >Cargando directorio de
                                        usuarios...</span
                                    >
                                </td>
                            </tr>

                            <!-- DATOS -->
                            <tr
                                v-else-if="usuariosOrdenados.length > 0"
                                v-for="u in usuariosOrdenados"
                                :key="u.id"
                            >
                                <td
                                    class="ps-3 fw-semibold text-dark small"
                                    data-label="Nombre"
                                >
                                    {{ u.name }}
                                </td>
                                <td
                                    class="text-secondary small"
                                    data-label="Correo Electrónico"
                                >
                                    <span
                                        class="d-inline-block text-truncate"
                                        style="
                                            max-width: 160px;
                                            vertical-align: middle;
                                        "
                                        :title="u.email"
                                    >
                                        {{ u.email }}
                                    </span>
                                </td>
                                <td data-label="Cargo / Rol">
                                    <span
                                        class="badge rounded-pill fw-medium px-2 py-1"
                                        style="font-size: 0.78rem"
                                        :class="cargoBadgeClass(u.cargo)"
                                    >
                                        {{ cargoLabel(u.cargo) }}
                                    </span>
                                </td>
                                <td
                                    class="small"
                                    data-label="Docente Vinculado"
                                >
                                    <span
                                        v-if="u.docente"
                                        class="text-primary fw-medium"
                                    >
                                        <i class="bi bi-mortarboard me-1"></i
                                        >{{ u.docente.nombres }}
                                        {{ u.docente.apellidos }} ({{
                                            u.docente.codigo_docente
                                        }})
                                    </span>
                                    <span
                                        v-else-if="u.codigo_acceso"
                                        class="text-secondary fw-medium"
                                    >
                                        {{ u.codigo_acceso }}
                                    </span>
                                    <span v-else class="text-muted"
                                        >Sin vincular</span
                                    >
                                </td>
                                <td class="text-center" data-label="Estado">
                                    <span
                                        class="badge rounded-pill fw-medium px-2 py-1"
                                        style="font-size: 0.78rem"
                                        :class="
                                            u.is_active
                                                ? 'bg-success-subtle text-success border-success-subtle border'
                                                : 'bg-secondary-subtle text-secondary border-secondary-subtle border'
                                        "
                                    >
                                        {{
                                            u.is_active ? 'Activa' : 'Inactiva'
                                        }}
                                    </span>
                                </td>
                                <td
                                    class="px-2 celda-acciones text-center text-nowrap"
                                >
                                    <div
                                        class="d-inline-flex flex-sm-column align-items-center justify-content-start justify-content-sm-center gap-2 gap-sm-2 flex-row"
                                    >
                                        <button
                                            class="btn btn-outline-primary btn-sm py-1 px-3 d-inline-flex align-items-center justify-content-center rounded-pill"
                                            style="
                                                font-size: 0.81rem;
                                                min-height: 29px;
                                                min-width: 104px;
                                                width: 104px;
                                            "
                                            title="Reasignar Cargo / Rol"
                                            @click="openReasignarModal(u)"
                                        >
                                            <i
                                                class="bi bi-arrow-repeat me-1"
                                            ></i
                                            >Cambiar
                                        </button>
                                        <button
                                            class="btn btn-sm py-1 px-3 d-inline-flex align-items-center justify-content-center rounded-pill"
                                            style="
                                                font-size: 0.81rem;
                                                min-height: 29px;
                                                min-width: 104px;
                                                width: 104px;
                                            "
                                            :class="
                                                u.is_active
                                                    ? 'btn-outline-danger'
                                                    : 'btn-outline-success'
                                            "
                                            :title="
                                                u.is_active
                                                    ? 'Desactivar cuenta'
                                                    : 'Activar cuenta'
                                            "
                                            @click="toggleActivo(u)"
                                        >
                                            <i
                                                class="bi me-1"
                                                :class="
                                                    u.is_active
                                                        ? 'bi-lock-fill'
                                                        : 'bi-unlock-fill'
                                                "
                                            ></i
                                            >{{
                                                u.is_active
                                                    ? 'Desactivar'
                                                    : 'Activar'
                                            }}
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- ESTADO VACÍO -->
                            <tr v-else>
                                <td colspan="6" class="p-0 border-0">
                                    <EstadoVacio
                                        icono="bi-people"
                                        :titulo="
                                            docenteFiltrado
                                                ? 'Sin cuenta para este docente'
                                                : 'Sin cuentas de usuario'
                                        "
                                        :mensaje="
                                            docenteFiltrado
                                                ? `El docente ${docenteFiltrado.nombres} ${docenteFiltrado.apellidos} (${docenteFiltrado.codigo_docente}) no tiene una cuenta de usuario vinculada.`
                                                : 'No se encontraron usuarios registrados en el sistema.'
                                        "
                                        :texto-boton="
                                            docenteFiltrado
                                                ? 'Limpiar'
                                                : 'Crear Cuenta de Cargo'
                                        "
                                        :icono-boton="
                                            docenteFiltrado
                                                ? 'bi-arrow-counterclockwise'
                                                : 'bi-person-plus-fill'
                                        "
                                        @accion="
                                            docenteFiltrado
                                                ? onClearDocente()
                                                : openCreateModal()
                                        "
                                    />
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Modal Crear Cuenta -->
        <div v-if="showCreateModal" class="modal-backdrop-custom">
            <div class="modal-dialog-custom shadow-lg">
                <div
                    class="modal-header border-bottom pb-2 mb-3 d-flex justify-content-between align-items-center"
                >
                    <h5 class="modal-title fw-bold text-navy">
                        <i class="bi bi-person-plus-fill text-primary me-2"></i
                        >Crear Cuenta y Asignar Rol
                    </h5>
                    <button
                        type="button"
                        class="btn-close"
                        aria-label="Cerrar"
                        @click="showCreateModal = false"
                    ></button>
                </div>
                <form @submit.prevent="handleCreate">
                    <div class="mb-3">
                        <label
                            class="form-label fw-semibold text-secondary"
                            for="usuarios-nombre"
                            >Nombre del Titular:</label
                        >
                        <input
                            id="usuarios-nombre"
                            type="text"
                            class="form-control bg-light"
                            v-model="formCreate.name"
                            required
                            placeholder="Ej: Lic. Carlos Perez"
                        />
                    </div>
                    <div class="mb-3">
                        <label
                            class="form-label fw-semibold text-secondary"
                            for="usuarios-ci"
                            >Cédula de Identidad:</label
                        >
                        <input
                            id="usuarios-ci"
                            type="text"
                            inputmode="numeric"
                            maxlength="7"
                            class="form-control bg-light"
                            v-model="formCreate.ci"
                            placeholder="Ej: 1234567"
                            @input="
                                formCreate.ci = (formCreate.ci || '')
                                    .replace(/\D/g, '')
                                    .slice(0, 7)
                            "
                        />
                    </div>
                    <div class="mb-3">
                        <label
                            class="form-label fw-semibold text-secondary"
                            for="usuarios-email"
                            >Correo Electrónico:</label
                        >
                        <input
                            id="usuarios-email"
                            type="email"
                            class="form-control bg-light"
                            v-model="formCreate.email"
                            required
                            placeholder="correo@aupfich.org"
                        />
                    </div>
                    <div class="mb-3">
                        <label
                            class="form-label fw-semibold text-secondary"
                            for="usuarios-cargo"
                            >Cargo y Rol:</label
                        >
                        <select
                            id="usuarios-cargo"
                            class="form-select bg-light"
                            v-model="formCreate.cargo"
                            required
                        >
                            <option value="presidente">Presidente</option>
                            <option value="secretario_general">
                                Secretario/a General
                            </option>
                            <option value="secretario_hacienda">
                                Secretario/a de Hacienda
                            </option>
                            <option value="docente_afiliado">
                                Docente Afiliado
                            </option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label
                            class="form-label fw-semibold text-secondary"
                            for="usuarios-codigo-acceso"
                            >Código de acceso (solo si no es docente):</label
                        >
                        <input
                            id="usuarios-codigo-acceso"
                            type="text"
                            class="form-control bg-light"
                            v-model="formCreate.codigo_acceso"
                            maxlength="20"
                            placeholder="Ej: SG-01"
                        />
                        <small class="text-muted d-block mt-1"
                            >Ej: SG-01. Lo usará la persona para
                            ingresar.</small
                        >
                    </div>
                    <div
                        v-if="modalError"
                        class="alert alert-danger py-2 mb-3"
                        role="alert"
                    >
                        <i
                            class="bi bi-exclamation-circle me-1"
                            aria-hidden="true"
                        ></i
                        >{{ modalError }}
                    </div>
                    <div
                        class="d-flex justify-content-end gap-2 mt-4 pt-2 border-top"
                    >
                        <button
                            type="button"
                            class="btn btn-light btn-sm"
                            @click="showCreateModal = false"
                        >
                            Cancelar
                        </button>
                        <button
                            type="submit"
                            class="btn btn-navy btn-sm"
                            :disabled="loadingAction"
                        >
                            <span
                                v-if="loadingAction"
                                class="spinner-border spinner-border-sm me-1"
                            ></span>
                            Crear Cuenta
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Reasignar Cargo -->
        <div v-if="showReasignarModal" class="modal-backdrop-custom">
            <div class="modal-dialog-custom shadow-lg">
                <div
                    class="modal-header border-bottom pb-2 mb-3 d-flex justify-content-between align-items-center"
                >
                    <h5 class="modal-title fw-bold text-navy">
                        <i class="bi bi-arrow-repeat text-primary me-2"></i
                        >Reasignar Cargo
                    </h5>
                    <button
                        type="button"
                        class="btn-close"
                        aria-label="Cerrar"
                        @click="showReasignarModal = false"
                    ></button>
                </div>
                <form @submit.prevent="handleReasignar">
                    <p class="small text-muted mb-3">
                        Modificar cargo para el usuario:
                        <strong class="text-navy">{{
                            usuarioSeleccionado?.name
                        }}</strong>
                        ({{ usuarioSeleccionado?.email }})
                    </p>
                    <div class="mb-3">
                        <label
                            class="form-label fw-semibold text-secondary"
                            for="usuarios-nuevo-cargo"
                            >Nuevo Cargo:</label
                        >
                        <select
                            id="usuarios-nuevo-cargo"
                            class="form-select bg-light"
                            v-model="nuevoCargo"
                            required
                        >
                            <option value="presidente">Presidente</option>
                            <option value="secretario_general">
                                Secretario/a General
                            </option>
                            <option value="secretario_hacienda">
                                Secretario/a de Hacienda
                            </option>
                            <option value="docente_afiliado">
                                Docente Afiliado
                            </option>
                        </select>
                    </div>
                    <div
                        v-if="modalError"
                        class="alert alert-danger py-2 mb-3"
                        role="alert"
                    >
                        <i
                            class="bi bi-exclamation-circle me-1"
                            aria-hidden="true"
                        ></i
                        >{{ modalError }}
                    </div>
                    <div
                        class="d-flex justify-content-end gap-2 mt-4 pt-2 border-top"
                    >
                        <button
                            type="button"
                            class="btn btn-light btn-sm"
                            @click="showReasignarModal = false"
                        >
                            Cancelar
                        </button>
                        <button
                            type="submit"
                            class="btn btn-navy btn-sm"
                            :disabled="loadingAction"
                        >
                            <span
                                v-if="loadingAction"
                                class="spinner-border spinner-border-sm me-1"
                            ></span>
                            Actualizar Cargo
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue';
import BuscadorDocente from '@/components/BuscadorDocente.vue';
import EstadoVacio from '@/components/EstadoVacio.vue';
import { avisar } from '@/composables/useAviso';
import { confirmar } from '@/composables/useConfirm';
import { api } from '@/stores/auth';

const usuarios = ref<any[]>([]);
const loading = ref(true);
const errorMessage = ref('');
const modalError = ref('');
const showCreateModal = ref(false);
const showReasignarModal = ref(false);
const usuarioSeleccionado = ref<any>(null);
const nuevoCargo = ref('docente_afiliado');
const nuevoUsuarioData = ref<any>(null);
const loadingAction = ref(false);
const docenteFiltrado = ref<any | null>(null);
const buscadorDocenteRef = ref<any | null>(null);

const onDocenteSelected = (docente: any) => {
    docenteFiltrado.value = docente;
};

const onClearDocente = () => {
    docenteFiltrado.value = null;

    if (buscadorDocenteRef.value) {
        buscadorDocenteRef.value.clearSearch();
    }
};

const formCreate = ref({
    name: '',
    email: '',
    ci: '',
    cargo: 'secretario_general',
    codigo_acceso: '',
});

const usuariosActivosCount = computed(() => {
    return usuarios.value.filter((u) => u.is_active).length;
});

const directivaCount = computed(() => {
    return usuarios.value.filter((u) => u.cargo !== 'docente_afiliado').length;
});

const cargoOrderWeight = (cargo?: string): number => {
    switch (cargo) {
        case 'presidente':
            return 1;
        case 'secretario_general':
            return 2;
        case 'secretario_hacienda':
            return 3;
        default:
            return 4;
    }
};

const usuariosFiltrados = computed(() => {
    if (!docenteFiltrado.value) {
        return usuarios.value;
    }

    const cod = String(docenteFiltrado.value.codigo_docente || '').trim();
    const idDoc = docenteFiltrado.value.id;
    const nombreDoc =
        `${docenteFiltrado.value.nombres || ''} ${docenteFiltrado.value.apellidos || ''}`
            .toLowerCase()
            .trim();

    return usuarios.value.filter((u) => {
        if (u.docente) {
            if (idDoc && u.docente.id === idDoc) {
                return true;
            }

            if (cod && String(u.docente.codigo_docente || '').trim() === cod) {
                return true;
            }
        }

        if (idDoc && u.docente_id === idDoc) {
            return true;
        }

        if (nombreDoc && u.name && u.name.toLowerCase().includes(nombreDoc)) {
            return true;
        }

        if (cod && u.codigo_acceso && String(u.codigo_acceso).trim() === cod) {
            return true;
        }

        return false;
    });
});

const usuariosOrdenados = computed(() => {
    return [...usuariosFiltrados.value].sort((a, b) => {
        const wA = cargoOrderWeight(a.cargo);
        const wB = cargoOrderWeight(b.cargo);

        if (wA !== wB) {
            return wA - wB;
        }

        return (a.id || 0) - (b.id || 0);
    });
});

const cargarUsuarios = async () => {
    if (!usuarios.value.length) {
        loading.value = true;
    }

    errorMessage.value = '';

    try {
        const res = await api.get('/api/usuarios');
        usuarios.value = res.data;
    } catch (err: any) {
        console.error('Error al cargar usuarios:', err);
        errorMessage.value =
            err.response?.data?.message ||
            'No se pudo conectar con el servidor para obtener los usuarios.';
    } finally {
        loading.value = false;
    }
};

const openCreateModal = () => {
    modalError.value = '';
    formCreate.value = {
        name: '',
        email: '',
        ci: '',
        cargo: 'secretario_general',
        codigo_acceso: '',
    };
    showCreateModal.value = true;
};

const handleCreate = async () => {
    modalError.value = '';
    loadingAction.value = true;

    try {
        const payload: any = {
            name: formCreate.value.name,
            email: formCreate.value.email,
            ci: formCreate.value.ci,
            cargo: formCreate.value.cargo,
        };

        if (
            formCreate.value.codigo_acceso &&
            formCreate.value.codigo_acceso.trim()
        ) {
            payload.codigo_acceso = formCreate.value.codigo_acceso.trim();
        }

        const res = await api.post('/api/usuarios', payload);
        showCreateModal.value = false;
        nuevoUsuarioData.value = res.data;
        await cargarUsuarios();
    } catch (err: any) {
        modalError.value =
            err.response?.data?.message ||
            'Error al crear usuario. Verifica los campos ingresados.';
    } finally {
        loadingAction.value = false;
    }
};

const openReasignarModal = (u: any) => {
    modalError.value = '';
    usuarioSeleccionado.value = u;
    nuevoCargo.value = u.cargo;
    showReasignarModal.value = true;
};

const handleReasignar = async () => {
    if (!usuarioSeleccionado.value) {
        return;
    }

    modalError.value = '';
    loadingAction.value = true;

    try {
        await api.put(`/api/usuarios/${usuarioSeleccionado.value.id}/cargo`, {
            cargo: nuevoCargo.value,
        });
        showReasignarModal.value = false;
        await cargarUsuarios();
    } catch (err: any) {
        modalError.value =
            err.response?.data?.message || 'Error al reasignar cargo.';
    } finally {
        loadingAction.value = false;
    }
};

const toggleActivo = async (u: any) => {
    const accion = u.is_active ? 'desactivar' : 'activar';
    const confirmado = await confirmar({
        titulo: `¿${accion === 'desactivar' ? 'Desactivar' : 'Activar'} la cuenta de ${u.name}?`,
        mensaje:
            accion === 'desactivar'
                ? 'No podrá ingresar al sistema mientras la cuenta esté desactivada.'
                : 'Podrá ingresar al sistema con su código.',
        textoConfirmar:
            accion === 'desactivar' ? 'Desactivar cuenta' : 'Activar cuenta',
        peligro: accion === 'desactivar',
    });

    if (!confirmado) {
        return;
    }

    try {
        await api.post(`/api/usuarios/${u.id}/toggle-activo`);
        await cargarUsuarios();
        avisar(
            accion === 'desactivar'
                ? 'Cuenta desactivada.'
                : 'Cuenta activada.',
        );
    } catch (err: any) {
        avisar(
            err.response?.data?.message ||
                'Error al modificar estado del usuario.',
            'error',
        );
    }
};

const cargoLabel = (cargo: string) => {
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
            return cargo;
    }
};

const cargoBadgeClass = (cargo: string) => {
    switch (cargo) {
        case 'presidente':
            return 'bg-primary-subtle text-primary border border-primary-subtle';
        case 'secretario_general':
            return 'bg-info-subtle text-info-emphasis border border-info-subtle';
        case 'secretario_hacienda':
            return 'bg-success-subtle text-success border border-success-subtle';
        default:
            return 'bg-secondary-subtle text-secondary border border-secondary-subtle';
    }
};

onMounted(() => {
    cargarUsuarios();
});
</script>

<style scoped>
.text-navy {
    color: var(--color-primary) !important;
}

.btn-navy {
    background-color: var(--color-primary);
    color: #ffffff;
    border: none;
    transition: all 0.2s ease;
}

.btn-navy:hover:not(:disabled) {
    background-color: var(--color-primary-hover);
    color: #ffffff;
    transform: translateY(-1px);
}

.stat-icon-box {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.badge-text {
    font-size: 0.875rem;
}
</style>
