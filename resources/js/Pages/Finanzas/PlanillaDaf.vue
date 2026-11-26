<template>
  <div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
      <div>
        <h4 class="fw-bold text-navy mb-1"><i class="bi bi-receipt me-2"></i>Planilla Mensual DAF y Cierre de Mes</h4>
        <p class="text-muted small mb-0">Digitación de aportes según planilla impresa y validación de cierre.</p>
      </div>

      <div class="d-flex align-items-center gap-2 flex-wrap">
        <!-- Selector Mes y Gestión -->
        <select class="form-select form-select-sm" style="width: 145px;" aria-label="Mes de la planilla" v-model="mesSeleccionado" @change="cargarDatosMes">
          <option v-for="(nombre, idx) in meses" :key="idx" :value="idx + 1">{{ nombre }}</option>
        </select>
        <input type="number" class="form-control form-control-sm text-center" aria-label="Gestión de la planilla" placeholder="Gestión" style="width: 90px;" v-model="gestionSeleccionada" @change="cargarDatosMes" />

        <button
          v-if="!estadoMesData.esta_cerrado && canManagePlanilla"
          class="btn btn-warning btn-sm fw-semibold text-dark text-nowrap"
          @click="openCierreModal"
        >
          <i class="bi bi-lock-fill me-1"></i>Validar y Cerrar Mes
        </button>
      </div>
    </div>

    <!-- Banner Estado del Mes -->
    <div class="row g-3 mb-4">
      <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm rounded-3 p-3 d-flex flex-column justify-content-between" :class="estadoMesData.esta_cerrado ? 'bg-light-success border-start border-success border-4' : 'bg-light-warning border-start border-warning border-4'">
          <div>
            <div class="small text-muted fw-semibold mb-1">Estado del Período:</div>
            <div class="fs-5 fw-bold" :class="estadoMesData.esta_cerrado ? 'text-success' : 'text-warning-dark'">
              <i class="bi me-1" :class="estadoMesData.esta_cerrado ? 'bi-check-circle-fill' : 'bi-unlock-fill'"></i>
              {{ estadoMesData.esta_cerrado ? 'Mes Cerrado y Conciliado' : 'Mes Abierto (En Digitación)' }}
            </div>
          </div>
          <small v-if="estadoMesData.esta_cerrado" class="text-muted d-block mt-2">
            Cerrado el {{ formatDate(estadoMesData.datos_cierre?.fecha_cierre) }} por {{ estadoMesData.datos_cierre?.cerrador?.name || 'Hacienda' }}
          </small>
          <small v-else class="text-muted d-block mt-2">Se permite el registro y edición de aportes.</small>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm rounded-3 p-3 bg-white d-flex flex-column justify-content-between">
          <div>
            <div class="small text-muted fw-semibold mb-1">Total Aportes Digitados:</div>
            <div class="fs-5 fw-bold text-navy">Bs {{ Number(estadoMesData.suma_digitada || 0).toFixed(2) }}</div>
          </div>
          <small class="text-muted d-block mt-2">{{ estadoMesData.cantidad_aportes || 0 }} aportes registrados</small>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm rounded-3 p-3 bg-white d-flex flex-column justify-content-between">
          <div>
            <div class="small text-muted fw-semibold mb-1">Cuota Mensual Fija:</div>
            <div class="fs-5 fw-bold text-dark">Bs 100.00 / mes</div>
          </div>
          <small class="text-muted d-block mt-2">Descuento institucional por planilla DAF</small>
        </div>
      </div>
    </div>

    <!-- Formulario de Digitación (solo si el mes está abierto y es Secretaría de Hacienda) -->
    <div v-if="!estadoMesData.esta_cerrado && canManagePlanilla" class="card shadow-sm border-0 rounded-3 mb-4" style="overflow: visible !important;">
      <div class="card-header bg-white py-3 border-bottom">
        <h6 class="fw-bold text-navy mb-0"><i class="bi bi-pencil-square me-2"></i>Registrar Aporte de la Planilla Impresa DAF</h6>
      </div>
      <div class="card-body p-3" style="overflow: visible !important;">
        <form @submit.prevent="handleRegistrarAporte" class="row g-3 align-items-end">
          <div class="col-md-6" style="position: relative; z-index: 1050;">
            <label class="form-label small fw-semibold" for="daf-buscador">Buscar Docente en Planilla:</label>
            <BuscadorDocente
              input-id="daf-buscador"
              ref="buscadorRef"
              placeholder="Buscar por nombre o registro..."
              @select="onDocenteSelected"
              @clear="deseleccionarDocente"
            />

            <!-- Ficha clara del docente seleccionado -->
            <div v-if="docenteSeleccionado" class="mt-2 p-2 px-3 rounded-3 border border-primary-subtle bg-primary-subtle d-flex justify-content-between align-items-center">
              <div>
                <div class="fw-bold text-navy" style="font-size: 1rem;">
                  <i class="bi bi-person-check-fill text-primary me-1"></i>
                  {{ docenteSeleccionado.nombres }} {{ docenteSeleccionado.apellidos }}
                </div>
                <div class="small text-secondary mt-1">
                  <span class="badge bg-primary font-monospace me-2">Reg: {{ docenteSeleccionado.codigo_docente }}</span>
                  <span>{{ docenteSeleccionado.carrera }}</span>
                </div>
              </div>
              <button
                type="button"
                class="btn btn-sm btn-outline-secondary py-1 px-2"
                @click="deseleccionarDocente"
                title="Cambiar docente"
              >
                <i class="bi bi-x-circle me-1"></i>Cambiar
              </button>
            </div>
          </div>

          <div class="col-md-3">
            <label class="form-label small fw-semibold" for="daf-monto">Monto del Aporte (Bs):</label>
            <input id="daf-monto" type="number" class="form-control form-control-sm" v-model="formAporte.monto" required readonly />
            <small class="text-muted d-block mt-1" style="font-size: 0.82rem;">Fijo: 100 Bs/mes</small>
          </div>

          <div class="col-md-3">
            <button type="submit" class="btn btn-primary btn-sm w-100 py-1.5" style="min-height: 33px;" :disabled="!formAporte.docente_id || loadingAporte">
              <span v-if="loadingAporte" class="spinner-border spinner-border-sm me-1"></span>
              <i class="bi bi-plus-circle me-1"></i>Registrar Aporte
            </button>
            <div style="height: 19px;" class="d-none d-md-block"></div>
          </div>
        </form>
      </div>
    </div>

    <!-- Mensaje si el mes está cerrado -->
    <div v-if="estadoMesData.esta_cerrado" class="alert alert-secondary py-2 small mb-4">
      <i class="bi bi-lock me-1"></i>Este mes ya ha sido cerrado oficialmente con un total de Bs {{ Number(estadoMesData.datos_cierre?.total_impreso || 0).toFixed(2) }}. No se pueden registrar ni modificar aportes.
    </div>

    <!-- Alerta de Error de Carga -->
    <div v-if="errorMes" class="alert alert-danger d-flex align-items-center justify-content-between p-3 rounded-3 mb-4">
      <div class="d-flex align-items-center gap-2">
        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
        <span>{{ errorMes }}</span>
      </div>
      <button class="btn btn-outline-danger btn-sm" @click="cargarDatosMes">
        <i class="bi bi-arrow-clockwise me-1"></i>Reintentar
      </button>
    </div>

    <!-- Tabla de Aportes Digitados -->
    <div class="card shadow-sm border-0 rounded-3">
      <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
        <h6 class="fw-bold text-secondary mb-0">Detalle de Aportes del Mes ({{ meses[mesSeleccionado - 1] }} / {{ gestionSeleccionada }})</h6>
        <span class="badge bg-primary">{{ aportesMes.length }} registros</span>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0 tabla-tarjetas">
            <thead class="table-light">
              <tr>
                <th class="ps-3">#</th>
                <th>Nº Registro</th>
                <th>Docente Afiliado</th>
                <th>Carrera</th>
                <th>Monto</th>
                <th>Digitado Por</th>
                <th>Fecha Digitación</th>
                <th class="text-end pe-3" v-if="!estadoMesData.esta_cerrado && canManagePlanilla">Acción</th>
              </tr>
            </thead>
            <tbody>
              <!-- ESTADO DE CARGA -->
              <tr v-if="loadingMes">
                <td :colspan="!estadoMesData.esta_cerrado && canManagePlanilla ? 8 : 7" class="text-center py-5">
                  <div class="spinner-border text-primary spinner-border-sm me-2" role="status"></div>
                  <span class="text-muted small">Cargando aportes de la planilla DAF...</span>
                </td>
              </tr>

              <!-- DATOS -->
              <tr v-else-if="aportesMes.length > 0" v-for="(a, idx) in aportesMes" :key="a.id">
                <td class="ps-3 small text-muted" data-label="#">{{ idx + 1 }}</td>
                <td class="small font-monospace fw-bold" data-label="Nº Registro">{{ a.docente?.codigo_docente }}</td>
                <td class="fw-semibold small" data-label="Docente Afiliado">{{ a.docente?.nombres }} {{ a.docente?.apellidos }}</td>
                <td class="small" data-label="Carrera">{{ a.docente?.carrera }}</td>
                <td class="small fw-bold text-success" data-label="Monto">Bs {{ Number(a.monto).toFixed(2) }}</td>
                <td class="small text-muted" data-label="Digitado Por">{{ a.digitador?.name || 'Hacienda' }}</td>
                <td class="small text-muted" data-label="Fecha Digitación">{{ formatDate(a.fecha_digitacion) }}</td>
                <td class="text-end pe-3 celda-acciones" v-if="!estadoMesData.esta_cerrado && canManagePlanilla">
                  <button class="btn btn-outline-danger btn-sm px-2" @click="eliminarAporte(a)">
                    <i class="bi bi-trash me-1"></i>Eliminar
                  </button>
                </td>
              </tr>

              <!-- ESTADO VACÍO -->
              <tr v-else>
                <td :colspan="!estadoMesData.esta_cerrado && canManagePlanilla ? 8 : 7" class="p-0 border-0">
                  <EstadoVacio
                    icono="bi-receipt"
                    titulo="Sin aportes registrados en este período"
                    mensaje="No hay aportes digitados todavía para este mes y gestión."
                  />
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Modal Validar Total de la Planilla y Cerrar Mes (HU-15, CU-09) -->
    <div v-if="showCierreModal" class="modal-backdrop-custom">
      <div class="modal-dialog-custom shadow-lg">
        <div class="modal-header border-bottom pb-2 mb-3 d-flex justify-content-between align-items-center">
          <h5 class="modal-title fw-bold text-primary">
            <i class="bi bi-calculator me-2"></i>Validación y Cierre de Mes (DAF)
          </h5>
          <button type="button" class="btn-close" aria-label="Cerrar" @click="showCierreModal = false"></button>
        </div>

        <div class="mb-3">
          <p class="small text-muted mb-2">
            Período a cerrar: <strong>{{ meses[mesSeleccionado - 1] }} / {{ gestionSeleccionada }}</strong>
          </p>
          <div class="bg-light p-3 rounded mb-3">
            <div class="d-flex justify-content-between small mb-1">
              <span>Suma total de aportes digitados:</span>
              <strong class="text-navy">Bs {{ Number(estadoMesData.suma_digitada || 0).toFixed(2) }}</strong>
            </div>
            <div class="d-flex justify-content-between small">
              <span>Cantidad de docentes en planilla:</span>
              <strong>{{ estadoMesData.cantidad_aportes || 0 }} docentes</strong>
            </div>
          </div>

          <label class="form-label small fw-semibold" for="daf-total-impreso">
            Ingresar el Total General Impreso de la Planilla DAF (Bs) *:
          </label>
          <input
            id="daf-total-impreso"
            type="number"
            step="0.01"
            class="form-control"
            v-model="totalImpresoInput"
            placeholder="Monto total impreso en la planilla física"
            required
          />
          <small class="text-muted d-block mt-1">
            El sistema comparará la suma digitada con el valor impreso. Si existe diferencia, no se permitirá cerrar el mes.
          </small>
        </div>

        <div v-if="cierreError" class="alert alert-danger py-2 mb-3" role="alert">
          <i class="bi bi-exclamation-triangle-fill me-1" aria-hidden="true"></i>{{ cierreError }}
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4">
          <button type="button" class="btn btn-secondary btn-sm" @click="showCierreModal = false">Cancelar</button>
          <button type="button" class="btn btn-warning btn-sm text-dark fw-bold" @click="handleCerrarMes" :disabled="loadingCierre || !totalImpresoInput">
            <span v-if="loadingCierre" class="spinner-border spinner-border-sm me-1"></span>
            Confirmar y Cerrar Mes
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue';
import { useAuthStore, api } from '@/stores/auth';
import BuscadorDocente from '@/components/BuscadorDocente.vue';
import EstadoVacio from '@/components/EstadoVacio.vue';
import { confirmar } from '@/composables/useConfirm';
import { avisar } from '@/composables/useAviso';

const auth = useAuthStore();
const canManagePlanilla = computed(() => auth.isSecretarioHacienda);
const buscadorRef = ref<any>(null);

const meses = [
  'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
  'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
];

const mesSeleccionado = ref(new Date().getMonth() + 1);
const gestionSeleccionada = ref(new Date().getFullYear());

const estadoMesData = ref<any>({});
const aportesMes = ref<any[]>([]);
const loadingMes = ref(true);
const errorMes = ref('');

const formAporte = ref({
  docente_id: null as number | null,
  monto: 100.00,
});

const showCierreModal = ref(false);
const totalImpresoInput = ref('');
const cierreError = ref('');
const loadingAporte = ref(false);
const loadingCierre = ref(false);

const cargarDatosMes = async () => {
  loadingMes.value = true;
  errorMes.value = '';
  try {
    const [resEstado, resAportes] = await Promise.all([
      api.get('/api/finanzas/estado-mes', {
        params: { mes: mesSeleccionado.value, gestion: gestionSeleccionada.value },
      }),
      api.get('/api/finanzas/aportes-mes', {
        params: { mes: mesSeleccionado.value, gestion: gestionSeleccionada.value },
      }),
    ]);

    estadoMesData.value = resEstado.data;
    aportesMes.value = resAportes.data;
  } catch (err: any) {
    console.error(err);
    errorMes.value = err.response?.data?.message || 'Error al cargar los aportes del período seleccionado.';
  } finally {
    loadingMes.value = false;
  }
};

const docenteSeleccionado = ref<any>(null);

const onDocenteSelected = (docente: any) => {
  formAporte.value.docente_id = docente.id;
  docenteSeleccionado.value = docente;
};

const deseleccionarDocente = () => {
  formAporte.value.docente_id = null;
  docenteSeleccionado.value = null;
  if (buscadorRef.value) {
    buscadorRef.value.clearSearch();
  }
};

const handleRegistrarAporte = async () => {
  if (!formAporte.value.docente_id) return;
  loadingAporte.value = true;
  try {
    await api.post('/api/finanzas/aportes', {
      docente_id: formAporte.value.docente_id,
      mes: mesSeleccionado.value,
      gestion: gestionSeleccionada.value,
      monto: formAporte.value.monto,
    });

    formAporte.value.docente_id = null;
    docenteSeleccionado.value = null;
    if (buscadorRef.value) buscadorRef.value.clearSearch();
    cargarDatosMes();
  } catch (err: any) {
    avisar(err.response?.data?.message || 'Error al registrar el aporte.', 'error');
  } finally {
    loadingAporte.value = false;
  }
};

const eliminarAporte = async (aporte: any) => {
  if (!await confirmar({
    titulo: `¿Eliminar el aporte de ${aporte.docente?.nombres} ${aporte.docente?.apellidos}?`,
    mensaje: 'Se quitará de la planilla y no se podrá recuperar.',
    textoConfirmar: 'Eliminar aporte',
    peligro: true,
  })) return;
  try {
    await api.delete(`/api/finanzas/aportes/${aporte.id}`);
    cargarDatosMes();
    avisar('Aporte eliminado.');
  } catch (err: any) {
    avisar(err.response?.data?.message || 'Error al eliminar el aporte.', 'error');
  }
};

const openCierreModal = () => {
  cierreError.value = '';
  totalImpresoInput.value = '';
  showCierreModal.value = true;
};

const handleCerrarMes = async () => {
  cierreError.value = '';
  loadingCierre.value = true;
  try {
    const res = await api.post('/api/finanzas/cerrar-mes', {
      mes: mesSeleccionado.value,
      gestion: gestionSeleccionada.value,
      total_impreso: totalImpresoInput.value,
    });
    avisar(res.data.message);
    showCierreModal.value = false;
    cargarDatosMes();
  } catch (err: any) {
    cierreError.value = err.response?.data?.message || 'Error al cerrar el mes.';
  } finally {
    loadingCierre.value = false;
  }
};

const formatDate = (dateStr: string) => {
  if (!dateStr) return '';
  const d = new Date(dateStr);
  return d.toLocaleString('es-BO');
};

onMounted(() => {
  cargarDatosMes();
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

