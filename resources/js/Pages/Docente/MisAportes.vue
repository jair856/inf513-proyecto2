<template>
    <div class="container-fluid">
        <!-- Encabezado de la Página -->
        <div
            class="d-flex justify-content-between align-items-center mb-4 gap-2 flex-wrap"
        >
            <div>
                <h4 class="fw-bold text-navy mb-1">
                    <i class="bi bi-shield-check me-2"></i>Transparencia Institucional
                </h4>
                <p class="text-muted small mb-0">
                    Consulta pública para docentes sobre ingresos recaudados, egresos ejecutados y saldo institucional por período.
                </p>
            </div>

            <!-- Filtros: Mes y Gestión -->
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <select
                    class="form-select form-select-sm"
                    style="width: 145px"
                    aria-label="Mes del período"
                    v-model="mesSeleccionado"
                    @change="fetchTransparencia"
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
                    aria-label="Gestión del período"
                    placeholder="Gestión"
                    style="width: 90px"
                    v-model="gestionSeleccionada"
                    @change="fetchTransparencia"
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

        <!-- Banner Informativo si se consulta un mes histórico -->
        <div
            v-if="!esMesActual"
            class="alert alert-info py-2 px-3 small mb-4 d-flex align-items-center justify-content-between gap-2 rounded-3 shadow-sm border-start border-primary flex-wrap border-0 border-4"
        >
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-info-circle-fill text-primary fs-6"></i>
                <span>
                    Estás visualizando el informe financiero de
                    <strong>{{ meses[mesSeleccionado - 1] }} / {{ gestionSeleccionada }}</strong>.
                    El saldo inicial corresponde al saldo remanente que quedó del período anterior.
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

        <!-- Tarjetas de Indicadores Financieros del Período -->
        <div class="row g-3 mb-4">
            <!-- Saldo Inicial que venía del mes anterior -->
            <div class="col-sm-6 col-xl-3 col-12">
                <div class="card h-100 shadow-sm rounded-3 p-3 bg-white border-0 border-start border-secondary border-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <span class="text-muted small fw-semibold">Saldo Inicial del Mes</span>
                            <i class="bi bi-wallet2 text-secondary fs-5" aria-hidden="true"></i>
                        </div>
                        <div class="fs-5 fw-bold text-dark mb-1">
                            Bs {{ Number(datosTransparencia.saldo_inicial || 0).toFixed(2) }}
                        </div>
                    </div>
                    <small class="text-muted d-block mt-2">
                        Saldo acumulado del período anterior
                    </small>
                </div>
            </div>

            <!-- Ingresos Recaudados en el Mes -->
            <div class="col-sm-6 col-xl-3 col-12">
                <div class="card h-100 shadow-sm rounded-3 p-3 bg-white border-0 border-start border-success border-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <span class="text-muted small fw-semibold">Ingresos del Mes</span>
                            <i class="bi bi-arrow-down-left-circle-fill text-success fs-5" aria-hidden="true"></i>
                        </div>
                        <div class="fs-5 fw-bold text-success mb-1">
                            Bs {{ Number(datosTransparencia.ingreso_mes || 0).toFixed(2) }}
                        </div>
                    </div>
                    <small class="text-muted d-block mt-2">
                        DAF: Bs {{ Number(datosTransparencia.ingreso_daf || 0).toFixed(2) }} | Fed: Bs {{ Number(datosTransparencia.ingreso_federacion || 0).toFixed(2) }}
                    </small>
                </div>
            </div>

            <!-- Egresos Ejecutados en el Mes -->
            <div class="col-sm-6 col-xl-3 col-12">
                <div class="card h-100 shadow-sm rounded-3 p-3 bg-white border-0 border-start border-danger border-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <span class="text-muted small fw-semibold">Egresos Ejecutados</span>
                            <i class="bi bi-arrow-up-right-circle-fill text-danger fs-5" aria-hidden="true"></i>
                        </div>
                        <div class="fs-5 fw-bold text-danger mb-1">
                            Bs {{ Number(datosTransparencia.egreso_mes || 0).toFixed(2) }}
                        </div>
                    </div>
                    <small class="text-muted d-block mt-2">
                        {{ listaEgresos.length }} gastos ejecutados por Hacienda
                    </small>
                </div>
            </div>

            <!-- Saldo Disponible al Cierre del Mes -->
            <div class="col-sm-6 col-xl-3 col-12">
                <div class="card h-100 shadow-sm rounded-3 p-3 bg-white border-0 border-start border-primary border-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <span class="text-muted small fw-semibold">Saldo Disponible</span>
                            <i class="bi bi-cash-stack text-primary fs-5" aria-hidden="true"></i>
                        </div>
                        <div class="fs-5 fw-bold text-navy mb-1">
                            Bs {{ Number(datosTransparencia.saldo_disponible || 0).toFixed(2) }}
                        </div>
                    </div>
                    <small class="text-muted d-block mt-2">
                        Saldo Inicial + Ingresos - Egresos
                    </small>
                </div>
            </div>
        </div>

        <!-- Tabla de Egresos Ejecutados del Período -->
        <div class="card shadow-sm rounded-3 border-0">
            <div
                class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2"
            >
                <div>
                    <h6 class="fw-bold text-navy mb-0">
                        <i class="bi bi-receipt-cutoff me-2"></i>Egresos Ejecutados en {{ meses[mesSeleccionado - 1] }} / {{ gestionSeleccionada }}
                    </h6>
                    <small class="text-muted">
                        Gastos realizados por la Secretaría de Hacienda con su respectivo comprobante de respaldo.
                    </small>
                </div>
                <span class="badge bg-primary fs-6">{{ listaEgresos.length }} egresos</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 tabla-tarjetas align-middle">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">#</th>
                                <th>Fecha</th>
                                <th>Concepto</th>
                                <th>Justificación</th>
                                <th>Monto Ejecutado</th>
                                <th>Ejecutado Por</th>
                                <th class="pe-3 text-end">Comprobante</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Estado de Carga -->
                            <tr v-if="loadingTransparencia">
                                <td colspan="7" class="py-5 text-center">
                                    <div
                                        class="spinner-border text-primary spinner-border-sm me-2"
                                        role="status"
                                    ></div>
                                    <span class="text-muted small">Cargando egresos y balances del período...</span>
                                </td>
                            </tr>

                            <!-- Lista de Egresos -->
                            <tr
                                v-else-if="listaEgresos.length > 0"
                                v-for="(egr, idx) in listaEgresos"
                                :key="egr.id"
                            >
                                <td class="ps-3 small text-muted" data-label="#">
                                    {{ idx + 1 }}
                                </td>
                                <td class="small fw-semibold text-navy text-nowrap" data-label="Fecha">
                                    {{ formatFecha(egr.fecha) }}
                                </td>
                                <td class="small fw-semibold" data-label="Concepto">
                                    {{ egr.concepto }}
                                </td>
                                <td class="small text-muted" data-label="Justificación">
                                    {{ egr.justificacion || '-' }}
                                </td>
                                <td class="small fw-bold text-danger text-nowrap" data-label="Monto Ejecutado">
                                    Bs {{ Number(egr.monto_real || egr.monto || 0).toFixed(2) }}
                                </td>
                                <td class="small text-muted" data-label="Ejecutado Por">
                                    {{ egr.ejecutor?.name || 'Secretaría de Hacienda' }}
                                </td>
                                <td class="pe-3 celda-acciones text-end" data-label="Comprobante">
                                    <button
                                        v-if="egr.comprobante_ejecucion_path"
                                        type="button"
                                        class="btn btn-outline-primary btn-sm py-1 px-2 text-nowrap"
                                        @click="verComprobante(egr.id)"
                                        title="Ver comprobante de ejecución"
                                    >
                                        <i class="bi bi-file-earmark-pdf me-1"></i>Ver Comprobante
                                    </button>
                                    <span v-else class="badge bg-light text-secondary border">
                                        Sin comprobante
                                    </span>
                                </td>
                            </tr>

                            <!-- Estado Vacío -->
                            <tr v-else>
                                <td colspan="7" class="p-0 border-0">
                                    <EstadoVacio
                                        icono="bi-cash-coin"
                                        titulo="Sin egresos ejecutados en este período"
                                        :mensaje="`No se registraron gastos ejecutados durante ${meses[mesSeleccionado - 1]} / ${gestionSeleccionada}.`"
                                    />
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue';
import EstadoVacio from '@/components/EstadoVacio.vue';
import { abrirArchivo } from '@/composables/useArchivo';
import { avisar } from '@/composables/useAviso';
import { formatFecha } from '@/composables/useFechas';
import { api } from '@/stores/auth';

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

const irAlMesActual = () => {
    mesSeleccionado.value = mesActual;
    gestionSeleccionada.value = gestionActual;
    fetchTransparencia();
};

const datosTransparencia = ref<any>({
    saldo_inicial: 0,
    ingreso_mes: 0,
    ingreso_daf: 0,
    ingreso_federacion: 0,
    egreso_mes: 0,
    saldo_disponible: 0,
    esta_cerrado: false,
    egresos: [],
});

const listaEgresos = computed(() => datosTransparencia.value?.egresos || []);
const loadingTransparencia = ref(false);

const fetchTransparencia = async () => {
    loadingTransparencia.value = true;
    try {
        const res = await api.get('/api/finanzas/transparencia-mensual', {
            params: {
                mes: mesSeleccionado.value,
                gestion: gestionSeleccionada.value,
            },
        });
        datosTransparencia.value = res.data;
    } catch (err: any) {
        console.error(err);
        avisar(
            err.response?.data?.message || 'Error al consultar la transparencia del período.',
            'error',
        );
    } finally {
        loadingTransparencia.value = false;
    }
};

const verComprobante = async (egresoId: number) => {
    try {
        await abrirArchivo(`/api/finanzas/egresos/${egresoId}/comprobante-ejecucion`);
    } catch (err: any) {
        avisar('No se pudo abrir el comprobante de ejecución.', 'error');
    }
};

onMounted(() => {
    fetchTransparencia();
});
</script>

<style scoped>
.text-warning-dark {
    color: #b45309 !important;
}
</style>
