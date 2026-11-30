<template>
    <div class="container-fluid">
        <!-- Encabezado de la Página -->
        <div
            class="d-flex justify-content-between align-items-center mb-4 gap-2 flex-wrap"
        >
            <div>
                <h4 class="fw-bold text-navy mb-1">
                    <i class="bi bi-wallet2 me-2"></i>Gestión de Ingresos
                </h4>
                <p class="text-muted small mb-0">
                    Registro mensual de aportes de docentes por planilla DAF y aportes de la federación.
                </p>
            </div>

            <!-- Selector de Período (Mes y Gestión) -->
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <select
                    class="form-select form-select-sm"
                    style="width: 145px"
                    aria-label="Mes de la planilla"
                    v-model="mesSeleccionado"
                    @change="cargarDatosMes"
                >
                    <option
                        v-for="(nombre, idx) in meses"
                        :key="idx"
                        :value="idx + 1"
                    >
                        {{ nombre }}
                    </option>
                </select>
                <input
                    type="number"
                    class="form-control form-control-sm text-center"
                    aria-label="Gestión de la planilla"
                    placeholder="Gestión"
                    style="width: 90px"
                    v-model="gestionSeleccionada"
                    @change="cargarDatosMes"
                />

                <button
                    v-if="!esMesActual"
                    type="button"
                    class="btn btn-outline-primary btn-sm py-1 px-3 text-nowrap"
                    @click="irAlMesActual"
                >
                    <i class="bi bi-calendar-check me-1"></i>Mes Actual
                </button>
            </div>
        </div>

        <!-- Banner Informativo de Consulta en Meses Históricos -->
        <div
            v-if="!esMesActual"
            class="alert alert-info py-2 px-3 small mb-4 d-flex align-items-center justify-content-between gap-2 rounded-3 shadow-sm border-start border-primary flex-wrap border-0 border-4"
        >
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-info-circle-fill text-primary fs-6"></i>
                <span>
                    Estás consultando el período:
                    <strong>{{ meses[mesSeleccionado - 1] }} / {{ gestionSeleccionada }}</strong>.
                    El registro de nuevas planillas se realiza en el período en curso
                    (<strong>{{ meses[mesActual - 1] }} / {{ gestionActual }}</strong>).
                </span>
            </div>
            <button
                type="button"
                class="btn btn-primary btn-sm py-1 px-3 text-nowrap"
                @click="irAlMesActual"
            >
                <i class="bi bi-calendar-check me-1"></i>Ir al Mes Actual
            </button>
        </div>

        <!-- Tarjetas de Indicadores / Resumen del Período -->
        <div class="row g-3 mb-4">
            <!-- Monto Docentes (DAF) -->
            <div class="col-md-4 col-sm-6 col-12">
                <div class="card h-100 shadow-sm rounded-3 p-3 bg-white d-flex flex-column justify-content-between border-0 border-start border-primary border-4">
                    <div>
                        <div class="small text-muted fw-semibold mb-1">
                            Aportes Docentes (DAF):
                        </div>
                        <div class="fs-5 fw-bold text-navy">
                            Bs {{ Number(estadoMesData.monto_docentes || 0).toFixed(2) }}
                        </div>
                    </div>
                    <small class="text-muted d-block mt-2">
                        Descuento institucional por planilla DAF
                    </small>
                </div>
            </div>

            <!-- Monto Federación -->
            <div class="col-md-4 col-sm-6 col-12">
                <div class="card h-100 shadow-sm rounded-3 p-3 bg-white d-flex flex-column justify-content-between border-0 border-start border-info border-4">
                    <div>
                        <div class="small text-muted fw-semibold mb-1">
                            Aporte de la Federación:
                        </div>
                        <div class="fs-5 fw-bold text-navy">
                            Bs {{ Number(estadoMesData.monto_federacion || 0).toFixed(2) }}
                        </div>
                    </div>
                    <small class="text-muted d-block mt-2">
                        Aporte federativo (si corresponde)
                    </small>
                </div>
            </div>

            <!-- Total General Consolidado -->
            <div class="col-md-4 col-12">
                <div class="card h-100 shadow-sm rounded-3 p-3 bg-white d-flex flex-column justify-content-between border-0 border-start border-success border-4">
                    <div>
                        <div class="small text-muted fw-semibold mb-1">
                            Total General del Mes:
                        </div>
                        <div class="fs-5 fw-bold text-success">
                            Bs {{ Number(estadoMesData.total_mes || 0).toFixed(2) }}
                        </div>
                    </div>
                    <small class="text-muted d-block mt-2">
                        <span v-if="tieneAporteDocente || tieneAporteFederacion" class="text-success">
                            <i class="bi bi-check-circle-fill me-1"></i>Sumado al saldo institucional
                        </span>
                        <span v-else class="text-secondary">
                            <i class="bi bi-hourglass-split me-1"></i>Se sumará al saldo al registrar
                        </span>
                    </small>
                </div>
            </div>
        </div>

        <!-- BOTONES DE ACCIÓN DE APORTES (ENTRE MEDIO)
             Se ubican entre las tarjetas superiores y el panel inferior.
             Permanecen desactivados si ya se realizó el aporte respectivo. -->
        <div
            v-if="canManagePlanilla"
            class="card shadow-sm rounded-3 mb-4 border-0 p-3 bg-white"
        >
            <div
                class="d-flex justify-content-center align-items-center flex-wrap gap-3"
            >
                <!-- Botón Añadir Aporte Docente (DAF) -->
                <button
                    type="button"
                    class="btn px-4 py-2 fw-semibold shadow-sm"
                    :class="
                        tieneAporteDocente
                            ? 'btn-outline-secondary'
                            : 'btn-primary'
                    "
                    :disabled="tieneAporteDocente || !esMesActual"
                    @click="openModalDocente"
                    :title="
                        tieneAporteDocente
                            ? 'El aporte docente ya fue registrado para este período'
                            : !esMesActual
                              ? 'Solo se pueden registrar aportes en el mes actual'
                              : 'Añadir aporte de planilla DAF'
                    "
                >
                    <i class="bi bi-plus-circle me-1"></i>
                    Añadir Aporte Docente (DAF)
                    <span
                        v-if="tieneAporteDocente"
                        class="badge bg-success-subtle text-success border border-success-subtle ms-2"
                    >
                        Registrado
                    </span>
                </button>

                <!-- Botón Añadir Aporte de la Federación -->
                <button
                    type="button"
                    class="btn px-4 py-2 fw-semibold shadow-sm"
                    :class="
                        tieneAporteFederacion
                            ? 'btn-outline-secondary'
                            : 'btn-primary'
                    "
                    :disabled="tieneAporteFederacion || !esMesActual"
                    @click="openModalFederacion"
                    :title="
                        tieneAporteFederacion
                            ? 'El aporte de la federación ya fue registrado para este período'
                            : !esMesActual
                              ? 'Solo se pueden registrar aportes en el mes actual'
                              : 'Añadir aporte de la federación'
                    "
                >
                    <i class="bi bi-plus-circle me-1"></i>
                    Añadir Aporte de la Federación
                    <span
                        v-if="tieneAporteFederacion"
                        class="badge bg-success-subtle text-success border border-success-subtle ms-2"
                    >
                        Registrado
                    </span>
                </button>
            </div>
        </div>

        <!-- PANEL DE PERÍODO CERRADO (Solo visible en meses finalizados / históricos)
             En el mes actual en curso NUNCA aparece este cuadro (se consolida automáticamente al finalizar el mes). -->
        <div
            v-if="!esMesActual && mesHaTerminado && (tieneAporteDocente || tieneAporteFederacion || estadoMesData.esta_cerrado)"
            class="card shadow-sm rounded-3 mb-4 border-0 border-start border-success border-4"
        >
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-success px-3 py-2 fs-6 fw-semibold">
                        <i class="bi bi-check-circle-fill me-1"></i>Planilla Cerrada y Conciliada
                    </span>
                    <span class="text-muted small">
                        Período {{ meses[mesSeleccionado - 1] }} / {{ gestionSeleccionada }}
                    </span>
                </div>
                <div class="row g-4 mt-1">
                    <div class="col-auto">
                        <span class="text-muted small d-block">Aportes Docentes (DAF):</span>
                        <strong class="fs-6 text-navy">
                            Bs {{ Number(estadoMesData.monto_docentes || 0).toFixed(2) }}
                        </strong>
                    </div>
                    <div class="col-auto border-start ps-3">
                        <span class="text-muted small d-block">Aporte Federación:</span>
                        <strong class="fs-6 text-navy">
                            Bs {{ Number(estadoMesData.monto_federacion || 0).toFixed(2) }}
                        </strong>
                    </div>
                    <div class="col-auto border-start ps-3">
                        <span class="text-muted small d-block">Total Consolidado:</span>
                        <strong class="fs-6 text-success">
                            Bs {{ Number(estadoMesData.total_mes || 0).toFixed(2) }}
                        </strong>
                    </div>
                    <div class="col-auto border-start ps-3">
                        <span class="text-muted small d-block">Registrado Por:</span>
                        <span class="small fw-semibold text-dark">
                            {{ estadoMesData.datos_cierre?.cerrador?.name || 'Secretaría de Hacienda' }}
                        </span>
                    </div>
                    <div class="col-auto border-start ps-3">
                        <span class="text-muted small d-block">Fecha de Cierre:</span>
                        <span class="small text-muted">
                            {{ formatDate(estadoMesData.datos_cierre?.fecha_cierre) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- SECCIÓN INFERIOR: HISTORIAL DE CIERRES MENSUALES -->
        <div class="card shadow-sm rounded-3 mb-4 border-0">
            <div
                class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2"
            >
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-clock-history text-primary fs-5"></i>
                    <div>
                        <h6 class="fw-bold text-navy mb-0">
                            Historial de Períodos de Ingresos Cerrados
                        </h6>
                        <small class="text-muted">
                            Consolidación mensual de aportes DAF y federación guardados en el sistema.
                        </small>
                    </div>
                </div>

                <!-- Filtros de Año y Mes + Botón de Visibilidad -->
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <div class="d-flex align-items-center gap-1">
                        <label
                            class="small text-muted fw-semibold mb-0"
                            for="filtro-hist-gestion"
                            >Año:</label
                        >
                        <input
                            id="filtro-hist-gestion"
                            type="number"
                            class="form-control form-control-sm text-center"
                            style="width: 85px"
                            v-model.number="filtroHistorialGestion"
                            @change="onFiltroHistorialChange"
                            placeholder="Año"
                        />
                    </div>
                    <div class="d-flex align-items-center gap-1">
                        <label
                            class="small text-muted fw-semibold mb-0"
                            for="filtro-hist-mes"
                            >Mes:</label
                        >
                        <select
                            id="filtro-hist-mes"
                            class="form-select form-select-sm"
                            style="width: 140px"
                            v-model="filtroHistorialMes"
                            @change="onFiltroHistorialChange"
                        >
                            <option value="">Todos los meses</option>
                            <option
                                v-for="(nombre, idx) in meses"
                                :key="idx"
                                :value="idx + 1"
                            >
                                {{ nombre }}
                            </option>
                        </select>
                    </div>

                    <!-- Botón para mostrar / ocultar las filas visualmente -->
                    <button
                        type="button"
                        class="btn btn-sm"
                        :class="
                            mostrarFilasHistorial
                                ? 'btn-outline-secondary'
                                : 'btn-primary'
                        "
                        @click="toggleMostrarFilas"
                        :title="
                            mostrarFilasHistorial
                                ? 'Ocultar filas del historial'
                                : 'Ver filas del historial'
                        "
                    >
                        <i
                            :class="
                                mostrarFilasHistorial
                                    ? 'bi bi-eye-slash me-1'
                                    : 'bi bi-eye me-1'
                            "
                        ></i>
                        {{
                            mostrarFilasHistorial
                                ? 'Ocultar Filas'
                                : 'Ver Filas'
                        }}
                    </button>

                    <span
                        class="badge bg-light text-secondary border px-2 py-1 small"
                    >
                        {{ listaCierres.length }} registros
                    </span>
                </div>
            </div>

            <!-- CUERPO DE LA TABLA (Visible cuando mostrarFilasHistorial es true) -->
            <div v-if="mostrarFilasHistorial" class="card-body p-0">
                <div class="table-responsive">
                    <table
                        class="table table-hover mb-0 tabla-tarjetas align-middle"
                    >
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3" style="width: 150px">Período</th>
                                <th>Aportes Docentes (DAF)</th>
                                <th>Aporte Federación</th>
                                <th>Total Recaudado</th>
                                <th>Registrado Por</th>
                                <th>Fecha de Cierre</th>
                                <th class="pe-3 text-center" style="width: 90px">
                                    Acción
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-if="loadingCierres">
                                <td colspan="7" class="py-4 text-center">
                                    <div
                                        class="spinner-border spinner-border-sm text-primary me-2"
                                    ></div>
                                    <span class="small text-muted"
                                        >Cargando historial de períodos cerrados...</span
                                    >
                                </td>
                            </tr>
                            <tr v-else-if="listaCierres.length === 0">
                                <td colspan="7" class="p-0 border-0">
                                    <EstadoVacio
                                        icono="bi-clock-history"
                                        titulo="Sin cierres registrados"
                                        :mensaje="`No se encontraron períodos cerrados para el filtro: ${
                                            filtroHistorialMes
                                                ? meses[Number(filtroHistorialMes) - 1]
                                                : 'Todos los meses'
                                        } / ${filtroHistorialGestion}.`"
                                    />
                                </td>
                            </tr>
                            <tr
                                v-else
                                v-for="c in listaCierres"
                                :key="c.id"
                            >
                                <td
                                    class="ps-3 fw-bold text-navy"
                                    data-label="Período"
                                >
                                    {{ meses[c.mes - 1] }} / {{ c.gestion }}
                                </td>
                                <td data-label="Aportes Docentes (DAF)">
                                    Bs
                                    {{
                                        Number(
                                            c.monto_docentes || 0,
                                        ).toFixed(2)
                                    }}
                                </td>
                                <td data-label="Aporte Federación">
                                    Bs
                                    {{
                                        Number(
                                            c.monto_federacion || 0,
                                        ).toFixed(2)
                                    }}
                                </td>
                                <td
                                    class="fw-bold text-success"
                                    data-label="Total Recaudado"
                                >
                                    Bs
                                    {{
                                        Number(
                                            c.total_consolidado || 0,
                                        ).toFixed(2)
                                    }}
                                </td>
                                <td
                                    class="text-muted small"
                                    data-label="Registrado Por"
                                >
                                    {{ c.cerrado_por }}
                                </td>
                                <td
                                    class="text-muted small"
                                    data-label="Fecha de Cierre"
                                >
                                    {{ formatDate(c.fecha_cierre) }}
                                </td>
                                <td
                                    class="pe-3 text-center"
                                    data-label="Acción"
                                >
                                    <button
                                        type="button"
                                        class="btn btn-outline-primary btn-sm px-2 py-1 text-nowrap"
                                        @click="
                                            consultarPeriodo(
                                                c.mes,
                                                c.gestion,
                                            )
                                        "
                                        title="Consultar detalles de este período"
                                    >
                                        <i class="bi bi-eye me-1"></i>Ver
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- VISTA MINIMIZADA (cuando mostrarFilasHistorial es false) -->
            <div
                v-else
                class="card-body py-4 text-center bg-light-subtle text-muted"
            >
                <i class="bi bi-funnel fs-4 d-block mb-1 text-secondary"></i>
                <span class="small">
                    Las filas del historial están minimizadas.
                    Seleccione un <strong>Año</strong>, un <strong>Mes</strong> o pulse <strong>"Ver Filas"</strong> para visualizarlas.
                </span>
            </div>
        </div>

        <!-- MODAL: Añadir Aporte Docente (DAF) -->
        <div v-if="showModalDocente" class="modal-backdrop-custom">
            <div class="modal-dialog-custom shadow-lg">
                <div
                    class="modal-header border-bottom pb-2 mb-3 d-flex justify-content-between align-items-center"
                >
                    <h5 class="modal-title fw-bold text-navy">
                        <i class="bi bi-people-fill me-2"></i>Añadir Aporte Docente (DAF)
                    </h5>
                    <button
                        type="button"
                        class="btn-close"
                        aria-label="Cerrar"
                        @click="showModalDocente = false"
                    ></button>
                </div>

                <form @submit.prevent="handleGuardarAporteDocente">
                    <p class="small text-muted mb-3">
                        Registrar el monto total de los aportes de los docentes según la planilla oficial emitida por la DAF para el período:
                        <strong class="text-navy">{{ meses[mesSeleccionado - 1] }} / {{ gestionSeleccionada }}</strong>.
                        Este importe se consolidará en el total mensual y se sumará al saldo institucional disponible.
                    </p>

                    <div class="mb-3">
                        <label
                            class="form-label small fw-semibold text-navy"
                            for="modal-monto-docentes"
                        >
                            Monto Total Aportes Docentes (Bs) <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light fw-bold">Bs</span>
                            <input
                                id="modal-monto-docentes"
                                type="number"
                                step="0.01"
                                min="0.01"
                                class="form-control"
                                placeholder="0.00"
                                v-model.number="montoDocenteModal"
                                required
                            />
                        </div>
                        <small class="text-muted d-block mt-1">
                            Total retenido a los docentes por planilla DAF.
                        </small>
                    </div>

                    <!-- Caja roja de error dentro del form antes de los botones -->
                    <div
                        v-if="errorDocenteModal"
                        class="alert alert-danger py-2 mb-3"
                        role="alert"
                    >
                        <i class="bi bi-exclamation-triangle-fill me-1" aria-hidden="true"></i>
                        {{ errorDocenteModal }}
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                        <button
                            type="button"
                            class="btn btn-secondary btn-sm"
                            @click="showModalDocente = false"
                        >
                            Cancelar
                        </button>
                        <button
                            type="submit"
                            class="btn btn-primary btn-sm px-3 fw-bold"
                            :disabled="loadingDocenteModal"
                        >
                            <span
                                v-if="loadingDocenteModal"
                                class="spinner-border spinner-border-sm me-1"
                            ></span>
                            <i class="bi bi-check-circle me-1"></i>Guardar Aporte Docente
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL: Añadir Aporte de la Federación -->
        <div v-if="showModalFederacion" class="modal-backdrop-custom">
            <div class="modal-dialog-custom shadow-lg">
                <div
                    class="modal-header border-bottom pb-2 mb-3 d-flex justify-content-between align-items-center"
                >
                    <h5 class="modal-title fw-bold text-navy">
                        <i class="bi bi-bank2 me-2"></i>Añadir Aporte de la Federación
                    </h5>
                    <button
                        type="button"
                        class="btn-close"
                        aria-label="Cerrar"
                        @click="showModalFederacion = false"
                    ></button>
                </div>

                <form @submit.prevent="handleGuardarAporteFederacion">
                    <p class="small text-muted mb-3">
                        Registrar aporte de la federación para el período:
                        <strong class="text-navy">{{ meses[mesSeleccionado - 1] }} / {{ gestionSeleccionada }}</strong>.
                        Este importe se sumará a los aportes docentes y se consolidará en el saldo disponible de ingresos conciliados.
                    </p>

                    <div class="mb-3">
                        <label
                            class="form-label small fw-semibold text-navy"
                            for="modal-monto-federacion"
                        >
                            Monto Aporte de la Federación (Bs) <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light fw-bold">Bs</span>
                            <input
                                id="modal-monto-federacion"
                                type="number"
                                step="0.01"
                                min="0.01"
                                class="form-control"
                                placeholder="0.00"
                                v-model.number="montoFederacionModal"
                                required
                            />
                        </div>
                        <small class="text-muted d-block mt-1">
                            Ingrese la cantidad otorgada por la federación para este mes.
                        </small>
                    </div>

                    <!-- Caja roja de error dentro del form antes de los botones -->
                    <div
                        v-if="errorFederacionModal"
                        class="alert alert-danger py-2 mb-3"
                        role="alert"
                    >
                        <i class="bi bi-exclamation-triangle-fill me-1" aria-hidden="true"></i>
                        {{ errorFederacionModal }}
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                        <button
                            type="button"
                            class="btn btn-secondary btn-sm"
                            @click="showModalFederacion = false"
                        >
                            Cancelar
                        </button>
                        <button
                            type="submit"
                            class="btn btn-primary btn-sm px-3 fw-bold"
                            :disabled="loadingFederacionModal"
                        >
                            <span
                                v-if="loadingFederacionModal"
                                class="spinner-border spinner-border-sm me-1"
                            ></span>
                            <i class="bi bi-check-circle me-1"></i>Guardar Aporte Federación
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue';
import { avisar } from '@/composables/useAviso';
import { confirmar } from '@/composables/useConfirm';
import { useAuthStore, api } from '@/stores/auth';
import EstadoVacio from '@/components/EstadoVacio.vue';

const auth = useAuthStore();
const canManagePlanilla = computed(() => auth.isSecretarioHacienda);

const meses = [
    'Enero',
    'Febrero',
    'Marzo',
    'Abril',
    'Mayo',
    'Junio',
    'Julio',
    'Agosto',
    'Septiembre',
    'Octubre',
    'Noviembre',
    'Diciembre',
];

const hoy = new Date();
const mesActual = hoy.getMonth() + 1;
const gestionActual = hoy.getFullYear();

const mesSeleccionado = ref(mesActual);
const gestionSeleccionada = ref(gestionActual);

const esMesActual = computed(() => {
    return (
        Number(mesSeleccionado.value) === mesActual &&
        Number(gestionSeleccionada.value) === gestionActual
    );
});

const mesHaTerminado = computed(() => {
    if (Number(gestionSeleccionada.value) < gestionActual) return true;
    if (Number(gestionSeleccionada.value) > gestionActual) return false;
    return Number(mesSeleccionado.value) < mesActual;
});

const estadoMesData = ref<any>({});

// Estados de aportes: true si ya se realizó el aporte (> 0)
const tieneAporteDocente = computed(() => {
    return Number(estadoMesData.value?.monto_docentes || 0) > 0;
});

const tieneAporteFederacion = computed(() => {
    return Number(estadoMesData.value?.monto_federacion || 0) > 0;
});

const irAlMesActual = () => {
    mesSeleccionado.value = mesActual;
    gestionSeleccionada.value = gestionActual;
    cargarDatosMes();
};

// Modal para añadir aporte docente (DAF)
const showModalDocente = ref(false);
const montoDocenteModal = ref<number | null>(null);
const loadingDocenteModal = ref(false);
const errorDocenteModal = ref('');

const openModalDocente = () => {
    montoDocenteModal.value = null;
    errorDocenteModal.value = '';
    showModalDocente.value = true;
};

const handleGuardarAporteDocente = async () => {
    errorDocenteModal.value = '';
    const monto = Number(montoDocenteModal.value) || 0;

    if (monto <= 0) {
        errorDocenteModal.value = 'Debe ingresar una cantidad válida en el monto de aportes de la DAF.';
        return;
    }

    const confirmado = await confirmar({
        titulo: `¿Añadir aporte docente (DAF) por Bs ${monto.toFixed(2)}?`,
        mensaje: `Se registrará el aporte de docentes por Bs ${monto.toFixed(2)} para el período ${meses[mesSeleccionado.value - 1]} / ${gestionSeleccionada.value}. Este importe se consolidará en el total recaudado y en el saldo institucional.`,
        textoConfirmar: 'Guardar Aporte',
        peligro: false,
    });

    if (!confirmado) return;

    loadingDocenteModal.value = true;
    try {
        const res = await api.post('/api/finanzas/aporte-docente', {
            mes: mesSeleccionado.value,
            gestion: gestionSeleccionada.value,
            monto_docentes: monto,
        });

        avisar(res.data.message || 'Aporte docente guardado exitosamente.');
        showModalDocente.value = false;
        await cargarDatosMes();
        await cargarHistorialCierres();
    } catch (err: any) {
        errorDocenteModal.value =
            err.response?.data?.message || 'Error al guardar el aporte docente.';
    } finally {
        loadingDocenteModal.value = false;
    }
};

// Modal para añadir aporte de la federación
const showModalFederacion = ref(false);
const montoFederacionModal = ref<number | null>(null);
const loadingFederacionModal = ref(false);
const errorFederacionModal = ref('');

const openModalFederacion = () => {
    montoFederacionModal.value = null;
    errorFederacionModal.value = '';
    showModalFederacion.value = true;
};

const handleGuardarAporteFederacion = async () => {
    errorFederacionModal.value = '';
    const monto = Number(montoFederacionModal.value) || 0;

    if (monto <= 0) {
        errorFederacionModal.value = 'Debe ingresar una cantidad válida para el aporte de la federación.';
        return;
    }

    const confirmado = await confirmar({
        titulo: `¿Añadir aporte de federación por Bs ${monto.toFixed(2)}?`,
        mensaje: `Se registrará el aporte de la federación para el período ${meses[mesSeleccionado.value - 1]} / ${gestionSeleccionada.value}. Este importe se sumará al total recaudado y a los ingresos conciliados.`,
        textoConfirmar: 'Guardar Aporte',
        peligro: false,
    });

    if (!confirmado) return;

    loadingFederacionModal.value = true;
    try {
        const res = await api.post('/api/finanzas/aporte-federacion', {
            mes: mesSeleccionado.value,
            gestion: gestionSeleccionada.value,
            monto_federacion: monto,
        });

        avisar(res.data.message || 'Aporte de la federación guardado exitosamente.');
        showModalFederacion.value = false;
        await cargarDatosMes();
        await cargarHistorialCierres();
    } catch (err: any) {
        errorFederacionModal.value =
            err.response?.data?.message || 'Error al guardar el aporte de la federación.';
    } finally {
        loadingFederacionModal.value = false;
    }
};

const cargarDatosMes = async () => {
    try {
        const res = await api.get('/api/finanzas/estado-mes', {
            params: {
                mes: mesSeleccionado.value,
                gestion: gestionSeleccionada.value,
            },
        });
        estadoMesData.value = res.data;
    } catch (err: any) {
        console.error(err);
        avisar(
            err.response?.data?.message || 'Error al consultar el estado del período.',
            'error',
        );
    }
};

const formatDate = (dateStr: string) => {
    if (!dateStr) return '';
    const d = new Date(dateStr);
    return d.toLocaleString('es-BO');
};

// Historial de períodos cerrados (sección inferior)
const listaCierres = ref<any[]>([]);
const loadingCierres = ref(false);
const filtroHistorialGestion = ref<number>(gestionActual);
const filtroHistorialMes = ref<number | string>('');
const mostrarFilasHistorial = ref(false); // Minimizadas visualmente hasta que se seleccione año/mes o se pulse Ver Filas

const cargarHistorialCierres = async () => {
    loadingCierres.value = true;
    try {
        const params: any = {};
        if (filtroHistorialGestion.value) {
            params.gestion = filtroHistorialGestion.value;
        }
        if (filtroHistorialMes.value !== '') {
            params.mes = filtroHistorialMes.value;
        }
        const res = await api.get('/api/finanzas/cierres', { params });
        listaCierres.value = res.data;
    } catch (err: any) {
        console.error(err);
    } finally {
        loadingCierres.value = false;
    }
};

const onFiltroHistorialChange = () => {
    mostrarFilasHistorial.value = true;
    cargarHistorialCierres();
};

const toggleMostrarFilas = () => {
    mostrarFilasHistorial.value = !mostrarFilasHistorial.value;
    if (mostrarFilasHistorial.value && listaCierres.value.length === 0) {
        cargarHistorialCierres();
    }
};

const consultarPeriodo = (mes: number, gestion: number) => {
    mesSeleccionado.value = mes;
    gestionSeleccionada.value = gestion;
    cargarDatosMes();
    window.scrollTo({ top: 0, behavior: 'smooth' });
};

onMounted(() => {
    cargarDatosMes();
    cargarHistorialCierres();
});
</script>

<style scoped>
.bg-light-success {
    background-color: #f0fdf4 !important;
}
.bg-light-warning {
    background-color: #fffbeb !important;
}
.text-warning-dark {
    color: #b45309 !important;
}
</style>
