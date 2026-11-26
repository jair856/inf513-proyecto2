<template>
  <div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
      <div>
        <h4 class="fw-bold text-navy mb-1"><i class="bi bi-cash-stack me-2"></i>Gestión de Egresos y Saldo Institucional</h4>
        <p class="text-muted small mb-0">Solicitud, control de comprobantes y autorización de egresos.</p>
      </div>

      <button
        v-if="auth.isSecretarioHacienda || auth.isSecretarioGeneral"
        class="btn btn-primary btn-sm"
        @click="openNuevaSolicitudModal"
      >
        <i class="bi bi-plus-circle me-1"></i>Registrar Solicitud de Egreso
      </button>
    </div>

    <!-- Banner de Saldo Institucional (FIN-D5) -->
    <div class="row g-3 mb-4">
      <div class="col-12 col-sm-6 col-xl">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white border-start border-success border-4 h-100 d-flex flex-column justify-content-between metric-card">
          <div>
            <div class="d-flex align-items-center justify-content-between mb-1">
              <span class="text-muted metric-label">Ingresos Conciliados</span>
              <i class="bi bi-arrow-down-left-circle-fill text-success fs-5" aria-hidden="true"></i>
            </div>
            <div class="metric-value text-dark mb-1">Bs {{ Number(saldoData.total_ingresos || 0).toFixed(2) }}</div>
          </div>
          <div class="text-muted metric-desc">Aportes docentes por planilla DAF</div>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-xl">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white border-start border-danger border-4 h-100 d-flex flex-column justify-content-between metric-card">
          <div>
            <div class="d-flex align-items-center justify-content-between mb-1">
              <span class="text-muted metric-label">Egresos Ejecutados</span>
              <i class="bi bi-arrow-up-right-circle-fill text-danger fs-5" aria-hidden="true"></i>
            </div>
            <div class="metric-value text-dark mb-1">Bs {{ Number(saldoData.total_egresos_ejecutados || 0).toFixed(2) }}</div>
          </div>
          <div class="text-muted metric-desc">Gastos desembolsados por Hacienda</div>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-xl">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-navy text-white border-start border-4 border-info h-100 d-flex flex-column justify-content-between metric-card">
          <div>
            <div class="d-flex align-items-center justify-content-between mb-1">
              <span class="text-white text-opacity-75 metric-label">Saldo Disponible</span>
              <i class="bi bi-wallet2 text-info fs-5" aria-hidden="true"></i>
            </div>
            <div class="metric-value text-white mb-1">Bs {{ Number(saldoData.saldo_disponible || 0).toFixed(2) }}</div>
          </div>
          <div class="text-white text-opacity-75 metric-desc">Fondo institucional en caja/banco</div>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-xl">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white border-start border-info border-4 h-100 d-flex flex-column justify-content-between metric-card">
          <div>
            <div class="d-flex align-items-center justify-content-between mb-1">
              <span class="text-muted metric-label">Comprometido</span>
              <i class="bi bi-clock-history text-info fs-5" aria-hidden="true"></i>
            </div>
            <div class="metric-value text-dark mb-1">Bs {{ Number(saldoData.saldo_comprometido || 0).toFixed(2) }}</div>
          </div>
          <div class="text-muted metric-desc">Autorizado (baja al ejecutar gasto)</div>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-xl">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white border-start border-warning border-4 h-100 d-flex flex-column justify-content-between metric-card">
          <div>
            <div class="d-flex align-items-center justify-content-between mb-1">
              <span class="text-muted metric-label">Por Autorizar</span>
              <i class="bi bi-hourglass-split text-warning fs-5" aria-hidden="true"></i>
            </div>
            <div class="metric-value text-warning-dark mb-1">Bs {{ Number(saldoData.egresos_pendientes_monto || 0).toFixed(2) }}</div>
          </div>
          <div class="text-muted metric-desc">{{ saldoData.egresos_pendientes_cantidad || 0 }} {{ Number(saldoData.egresos_pendientes_cantidad || 0) === 1 ? 'solicitud pendiente' : 'solicitudes pendientes' }}</div>
        </div>
      </div>
    </div>

    <!-- Filtros de Estado -->
    <div class="d-flex flex-wrap gap-2 mb-3">
      <button
        class="btn btn-sm"
        :class="filtroEstado === '' ? 'btn-navy' : 'btn-outline-secondary'"
        @click="filtroEstado = ''; fetchEgresos()"
      >
        Todos
      </button>
      <button
        class="btn btn-sm"
        :class="filtroEstado === 'pendiente' ? 'btn-warning text-dark fw-bold' : 'btn-outline-secondary'"
        @click="filtroEstado = 'pendiente'; fetchEgresos()"
      >
        <i class="bi bi-hourglass-split me-1"></i>Pendientes
      </button>
      <button
        class="btn btn-sm"
        :class="filtroEstado === 'autorizado' ? 'btn-info text-dark fw-bold' : 'btn-outline-secondary'"
        @click="filtroEstado = 'autorizado'; fetchEgresos()"
      >
        <i class="bi bi-clock-history me-1"></i>Autorizados
      </button>
      <button
        class="btn btn-sm"
        :class="filtroEstado === 'ejecutado' ? 'btn-success' : 'btn-outline-secondary'"
        @click="filtroEstado = 'ejecutado'; fetchEgresos()"
      >
        <i class="bi bi-check2-all me-1"></i>Ejecutados
      </button>
      <button
        class="btn btn-sm"
        :class="filtroEstado === 'rechazado' ? 'btn-danger' : 'btn-outline-secondary'"
        @click="filtroEstado = 'rechazado'; fetchEgresos()"
      >
        <i class="bi bi-x-circle me-1"></i>Rechazados
      </button>
    </div>

    <!-- Alerta de Error de Carga -->
    <div v-if="errorEgresos" class="alert alert-danger d-flex align-items-center justify-content-between p-3 rounded-3 mb-4">
      <div class="d-flex align-items-center gap-2">
        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
        <span>{{ errorEgresos }}</span>
      </div>
      <button class="btn btn-outline-danger btn-sm" @click="fetchEgresos(); fetchSaldo()">
        <i class="bi bi-arrow-clockwise me-1"></i>Reintentar
      </button>
    </div>

    <!-- Tabla de Egresos -->
    <div class="card shadow-sm border-0 rounded-3">
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0 tabla-tarjetas">
            <thead class="table-light">
              <tr>
                <th class="ps-3" style="width: 95px;">Fecha</th>
                <th>Concepto / Justificación</th>
                <th>Beneficiario</th>
                <th style="width: 95px;">Monto</th>
                <th style="width: 95px;">Comprobante</th>
                <th v-if="filtroEstado === ''" style="width: 105px;">Estado</th>
                <th>Registrado Por</th>
                <th class="text-center px-2" style="width: 115px; white-space: nowrap;" v-if="auth.isPresidente || auth.isSecretarioHacienda">Acciones</th>
              </tr>
            </thead>
            <tbody>
              <!-- ESTADO DE CARGA -->
              <tr v-if="loadingEgresos">
                <td :colspan="totalColumnas" class="text-center py-5">
                  <div class="spinner-border text-primary spinner-border-sm me-2" role="status"></div>
                  <span class="text-muted small">Cargando solicitudes de egreso...</span>
                </td>
              </tr>

              <!-- DATOS -->
              <tr v-else-if="egresos.length > 0" v-for="e in egresos" :key="e.id">
                <td class="ps-3 small text-muted text-nowrap" data-label="Fecha">{{ formatFecha(e.fecha) }}</td>
                <td data-label="Concepto / Justificación">
                  <div>
                    <div class="fw-semibold small text-dark">{{ e.concepto }}</div>
                    <div v-if="e.motivo_rechazo" class="text-danger small fst-italic">
                      <i class="bi bi-info-circle me-1"></i>Motivo rechazo: {{ e.motivo_rechazo }}
                    </div>
                    <div v-if="e.justificativo_diferencia" class="text-secondary small fst-italic">
                      <i class="bi bi-chat-right-text me-1"></i>Justificativo diferencia: {{ e.justificativo_diferencia }}
                    </div>
                  </div>
                </td>
                <td class="small" data-label="Beneficiario">{{ e.beneficiario }}</td>
                <td class="small fw-bold text-dark text-nowrap" data-label="Monto">
                  <div v-if="e.monto_real != null">
                    <div>Sol: Bs {{ Number(e.monto).toFixed(2) }}</div>
                    <div>Real: Bs {{ Number(e.monto_real).toFixed(2) }}</div>
                  </div>
                  <span v-else>Bs {{ Number(e.monto).toFixed(2) }}</span>
                </td>
                <td data-label="Comprobante">
                  <div class="d-flex flex-wrap gap-1">
                    <button
                      type="button"
                      v-if="e.comprobante_path"
                      class="btn btn-outline-secondary btn-sm px-2 py-0"
                      style="font-size: 0.8rem; height: 26px;"
                      @click="abrirComprobante(e.id)"
                      title="Ver comprobante de solicitud"
                    >
                      <i class="bi bi-paperclip me-1"></i>Ver
                    </button>
                    <button
                      type="button"
                      v-if="e.comprobante_ejecucion_path"
                      class="btn btn-outline-primary btn-sm px-2 py-0"
                      style="font-size: 0.8rem; height: 26px;"
                      @click="abrirComprobanteEjecucion(e.id)"
                      title="Ver comprobante de ejecución"
                    >
                      <i class="bi bi-file-earmark-check me-1"></i>Ejecución
                    </button>
                  </div>
                </td>
                <td data-label="Estado" v-if="filtroEstado === ''">
                  <span class="badge" :class="estadoBadgeClass(e.estado)" :title="estadoTooltip(e.estado)">
                    {{ estadoLabel(e.estado) }}
                  </span>
                </td>
                <td class="small text-muted" data-label="Registrado Por">{{ e.registrador?.name || 'Hacienda' }}</td>
                <td class="text-center px-2 celda-acciones text-nowrap" v-if="auth.isPresidente || auth.isSecretarioHacienda">
                  <div class="d-inline-flex flex-row flex-sm-column align-items-center justify-content-start justify-content-sm-center gap-2 gap-sm-2">
                    <template v-if="auth.isPresidente && e.estado === 'pendiente'">
                      <button
                        class="btn btn-success btn-sm px-3 py-1 d-inline-flex align-items-center justify-content-center rounded-2"
                        style="font-size: 0.81rem; min-height: 29px; min-width: 102px; width: 102px;"
                        @click="handleAutorizar(e)"
                        title="Autorizar solicitud"
                      >
                        <i class="bi bi-check-lg me-1"></i>Autorizar
                      </button>
                      <button
                        class="btn btn-outline-danger btn-sm px-3 py-1 d-inline-flex align-items-center justify-content-center rounded-2"
                        style="font-size: 0.81rem; min-height: 29px; min-width: 102px; width: 102px;"
                        @click="openRechazoModal(e)"
                        title="Rechazar solicitud"
                      >
                        <i class="bi bi-x-lg me-1"></i>Rechazar
                      </button>
                    </template>
                    <button
                      v-if="auth.isSecretarioHacienda && e.estado === 'autorizado'"
                      class="btn btn-primary btn-sm px-3 py-1 d-inline-flex align-items-center justify-content-center rounded-2"
                      style="font-size: 0.81rem; min-height: 29px; min-width: 102px; width: 102px;"
                      @click="openEjecutarModal(e)"
                      title="Registrar ejecución de egreso"
                    >
                      <i class="bi bi-cash-coin me-1"></i>Ejecutar
                    </button>
                    <span
                      v-if="auth.isPresidente && e.estado !== 'pendiente' && (!auth.isSecretarioHacienda || e.estado !== 'autorizado')"
                      class="text-muted small d-inline-flex align-items-center justify-content-center"
                      style="font-size: 0.8rem;"
                    >
                      <i class="bi bi-lock me-1"></i>Procesado
                    </span>
                  </div>
                </td>
              </tr>

              <!-- ESTADO VACÍO -->
              <tr v-else>
                <td :colspan="totalColumnas" class="p-0 border-0">
                  <EstadoVacio
                    icono="bi-cash-stack"
                    titulo="Sin solicitudes de egreso"
                    mensaje="No se encontraron solicitudes de egreso registradas o coincidentes con los filtros seleccionados."
                    :texto-boton="(auth.isSecretarioHacienda || auth.isSecretarioGeneral) ? 'Registrar Solicitud' : ''"
                    icono-boton="bi-plus-circle"
                    @accion="openNuevaSolicitudModal"
                  />
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Modal Registrar Solicitud de Egreso (HU-20, CU-12) -->
    <div v-if="showModalSolicitud" class="modal-backdrop-custom">
      <div class="modal-dialog-custom shadow-lg">
        <div class="modal-header border-bottom pb-2 mb-3 d-flex justify-content-between align-items-center">
          <h5 class="modal-title fw-bold text-primary">Nueva Solicitud de Egreso</h5>
          <button type="button" class="btn-close" aria-label="Cerrar" @click="showModalSolicitud = false"></button>
        </div>

        <form @submit.prevent="handleGuardarSolicitud">
          <div class="mb-3">
            <label class="form-label small fw-semibold" for="egreso-fecha">Fecha del Gasto *</label>
            <input id="egreso-fecha" type="date" class="form-control form-control-sm" v-model="formEgreso.fecha" required :min="FECHA_MINIMA" :max="hoyLocal()" @click="abrirSelectorFecha" />
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold" for="egreso-concepto">Concepto / Detalle del Gasto *</label>
            <input id="egreso-concepto" type="text" class="form-control form-control-sm" v-model="formEgreso.concepto" required placeholder="Ej: Compra de insumos de papelería para asamblea" />
          </div>

          <div class="row g-2 mb-3">
            <div class="col-md-6">
              <label class="form-label small fw-semibold" for="egreso-monto">Monto en Bolivianos (Bs) *</label>
              <input id="egreso-monto" type="number" step="0.01" inputmode="decimal" class="form-control form-control-sm" v-model="formEgreso.monto" required min="0.01" />
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold" for="egreso-beneficiario">Beneficiario / Proveedor *</label>
              <input id="egreso-beneficiario" type="text" class="form-control form-control-sm" v-model="formEgreso.beneficiario" required placeholder="Nombre de empresa o persona" />
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold" for="egreso-comprobante">Comprobante de Respaldo (PDF o imagen) *</label>
            <input id="egreso-comprobante" type="file" class="form-control form-control-sm" @change="onFileChange" accept=".pdf,.png,.jpg,.jpeg" required />
            <small class="text-muted" style="font-size: 1rem;">Factura, recibo o comprobante oficial adjunto.</small>
          </div>

          <div class="alert alert-info py-2 small mb-0">
            <i class="bi bi-info-circle me-1"></i>
            Toda solicitud nace con estado <strong>Pendiente de autorización</strong> y no descuenta del saldo hasta que Hacienda registre la ejecución.
          </div>

          <div v-if="modalEgresoError" class="alert alert-danger py-2 mb-3" role="alert">
            <i class="bi bi-exclamation-circle me-1" aria-hidden="true"></i>{{ modalEgresoError }}
          </div>

          <div class="d-flex justify-content-end gap-2 mt-4">
            <button type="button" class="btn btn-secondary btn-sm" @click="showModalSolicitud = false">Cancelar</button>
            <button type="submit" class="btn btn-primary btn-sm" :disabled="loadingSolicitud">
              <span v-if="loadingSolicitud" class="spinner-border spinner-border-sm me-1"></span>
              Enviar Solicitud
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Modal Rechazo de Egreso con Motivo Obligatorio (HU-23, CU-13) -->
    <div v-if="showModalRechazo" class="modal-backdrop-custom">
      <div class="modal-dialog-custom shadow-lg">
        <div class="modal-header border-bottom pb-2 mb-3 d-flex justify-content-between align-items-center">
          <h5 class="modal-title fw-bold text-danger"><i class="bi bi-x-circle me-2"></i>Rechazar Solicitud de Egreso</h5>
          <button type="button" class="btn-close" aria-label="Cerrar" @click="showModalRechazo = false"></button>
        </div>

        <div class="mb-3">
          <p class="small text-muted mb-2">
            Solicitud #{{ egresoSeleccionado?.id }}: <strong>{{ egresoSeleccionado?.concepto }}</strong> por Bs {{ egresoSeleccionado?.monto }}
          </p>
          <label class="form-label small fw-semibold" for="egreso-motivo-rechazo">Motivo del Rechazo (Obligatorio):</label>
          <textarea
            id="egreso-motivo-rechazo"
            class="form-control form-control-sm"
            rows="3"
            v-model="motivoRechazoInput"
            required
            placeholder="Escribe la razón por la cual no se autoriza este gasto..."
          ></textarea>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4">
          <button type="button" class="btn btn-secondary btn-sm" @click="showModalRechazo = false">Cancelar</button>
          <button type="button" class="btn btn-danger btn-sm" :disabled="!motivoRechazoInput.trim() || loadingRechazo" @click="handleRechazar">
            <span v-if="loadingRechazo" class="spinner-border spinner-border-sm me-1"></span>
            Confirmar Rechazo
          </button>
        </div>
      </div>
    </div>

    <!-- Modal Registrar Ejecución de Egreso (HU-24) -->
    <div v-if="showModalEjecutar" class="modal-backdrop-custom">
      <div class="modal-dialog-custom shadow-lg">
        <div class="modal-header border-bottom pb-2 mb-3 d-flex justify-content-between align-items-center">
          <h5 class="modal-title fw-bold text-primary">
            <i class="bi bi-cash-coin me-2"></i>Registrar Ejecución de Egreso
          </h5>
          <button type="button" class="btn-close" aria-label="Cerrar" @click="showModalEjecutar = false"></button>
        </div>

        <div class="mb-3 p-3 bg-light rounded-3">
          <div class="fw-semibold text-dark">{{ egresoAEjecutar?.concepto }}</div>
          <div class="text-muted" style="font-size: 1rem;">Beneficiario: {{ egresoAEjecutar?.beneficiario }}</div>
          <div class="text-muted" style="font-size: 1rem;">Monto solicitado: <strong>Bs {{ Number(egresoAEjecutar?.monto || 0).toFixed(2) }}</strong></div>
        </div>

        <form @submit.prevent="handleEjecutar">
          <div class="mb-3">
            <label class="form-label small fw-semibold" for="ejecucion-monto-real">Monto Real (Bs) *</label>
            <input
              id="ejecucion-monto-real"
              type="number"
              step="0.01"
              inputmode="decimal"
              class="form-control form-control-sm"
              v-model="formEjecucion.monto_real"
              required
              min="0.01"
            />
          </div>

          <div class="mb-3" v-if="montoDifiere">
            <label class="form-label small fw-semibold" for="ejecucion-justificativo">Justificativo de la Diferencia *</label>
            <textarea
              id="ejecucion-justificativo"
              class="form-control form-control-sm"
              rows="3"
              v-model="formEjecucion.justificativo"
              required
              placeholder="Explica la razón de la diferencia con el monto solicitado..."
            ></textarea>
            <small class="text-muted d-block mt-1" style="font-size: 1rem;">Explica por qué el monto real es distinto del solicitado.</small>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold" for="ejecucion-comprobante">Comprobante de Ejecución (PDF o imagen) *</label>
            <input
              id="ejecucion-comprobante"
              type="file"
              class="form-control form-control-sm"
              @change="onFileEjecucionChange"
              accept=".pdf,.png,.jpg,.jpeg"
              required
            />
            <small class="text-muted d-block mt-1" style="font-size: 1rem;">Factura definitiva, recibo de desembolso o comprobante de pago.</small>
          </div>

          <div v-if="modalEjecucionError" class="alert alert-danger py-2 mb-3" role="alert">
            <i class="bi bi-exclamation-circle me-1" aria-hidden="true"></i>{{ modalEjecucionError }}
          </div>

          <div class="d-flex justify-content-end gap-2 mt-4">
            <button type="button" class="btn btn-secondary btn-sm" @click="showModalEjecutar = false">Cancelar</button>
            <button type="submit" class="btn btn-primary btn-sm" :disabled="loadingEjecucion">
              <span v-if="loadingEjecucion" class="spinner-border spinner-border-sm me-1"></span>
              Confirmar ejecución
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue';
import { useAuthStore, api } from '@/stores/auth';
import { confirmar } from '@/composables/useConfirm';
import { avisar } from '@/composables/useAviso';
import { abrirArchivo } from '@/composables/useArchivo';
import { FECHA_MINIMA, abrirSelectorFecha, formatFecha, hoyLocal } from '@/composables/useFechas';
import EstadoVacio from '@/components/EstadoVacio.vue';

const auth = useAuthStore();
const egresos = ref<any[]>([]);
const saldoData = ref<any>({});
const filtroEstado = ref('');
const loadingEgresos = ref(true);
const errorEgresos = ref('');

const showModalSolicitud = ref(false);
const showModalRechazo = ref(false);
const showModalEjecutar = ref(false);
const egresoSeleccionado = ref<any>(null);
const egresoAEjecutar = ref<any>(null);
const motivoRechazoInput = ref('');
const modalEgresoError = ref('');
const modalEjecucionError = ref('');

const loadingSolicitud = ref(false);
const loadingRechazo = ref(false);
const loadingEjecucion = ref(false);

const formEgreso = ref({
  fecha: hoyLocal(),
  concepto: '',
  monto: '',
  beneficiario: '',
});
const archivoComprobante = ref<File | null>(null);

const formEjecucion = ref({
  monto_real: '',
  justificativo: '',
});
const archivoComprobanteEjecucion = ref<File | null>(null);

const montoDifiere = computed(() => {
  if (!egresoAEjecutar.value) return false;
  const solicitado = Number(egresoAEjecutar.value.monto);
  const real = Number(formEjecucion.value.monto_real);
  if (Number.isNaN(real)) return false;
  return Math.abs(solicitado - real) >= 0.005;
});

const abrirComprobante = (id: number) => {
  abrirArchivo(`/api/finanzas/egresos/${id}/comprobante`);
};

const abrirComprobanteEjecucion = (id: number) => {
  abrirArchivo(`/api/finanzas/egresos/${id}/comprobante-ejecucion`);
};

const totalColumnas = computed(() => {
  let cols = 6;
  if (filtroEstado.value === '') cols++;
  if (auth.isPresidente || auth.isSecretarioHacienda) cols++;
  return cols;
});

const estadoBadgeClass = (estado: string) => {
  switch (estado) {
    case 'pendiente': return 'bg-warning text-dark';
    case 'autorizado': return 'bg-info text-dark';
    case 'ejecutado': return 'bg-success text-white';
    case 'rechazado': return 'bg-danger text-white';
    default: return 'bg-secondary text-white';
  }
};

const estadoLabel = (estado: string) => {
  switch (estado) {
    case 'pendiente': return 'Pendiente';
    case 'autorizado': return 'Autorizado';
    case 'ejecutado': return 'Ejecutado';
    case 'rechazado': return 'Rechazado';
    default: return estado;
  }
};

const estadoTooltip = (estado: string) => {
  switch (estado) {
    case 'pendiente': return 'Pendiente de autorización';
    case 'autorizado': return 'Autorizado, pendiente de ejecución';
    case 'ejecutado': return 'Gasto ejecutado por Hacienda';
    case 'rechazado': return 'Solicitud rechazada';
    default: return estado;
  }
};

const fetchSaldo = async () => {
  try {
    const res = await api.get('/api/finanzas/saldo');
    saldoData.value = res.data;
  } catch (err) {
    console.error(err);
  }
};

const fetchEgresos = async () => {
  loadingEgresos.value = true;
  errorEgresos.value = '';
  try {
    const res = await api.get('/api/finanzas/egresos', {
      params: { estado: filtroEstado.value || undefined },
    });
    egresos.value = res.data;
  } catch (err: any) {
    console.error(err);
    errorEgresos.value = err.response?.data?.message || 'Error al conectar para obtener las solicitudes de egreso.';
  } finally {
    loadingEgresos.value = false;
  }
};

const openNuevaSolicitudModal = () => {
  modalEgresoError.value = '';
  formEgreso.value = {
    fecha: hoyLocal(),
    concepto: '',
    monto: '',
    beneficiario: '',
  };
  archivoComprobante.value = null;
  showModalSolicitud.value = true;
};

const onFileChange = (e: any) => {
  if (e.target.files && e.target.files[0]) {
    archivoComprobante.value = e.target.files[0];
  }
};

const handleGuardarSolicitud = async () => {
  modalEgresoError.value = '';
  if (!archivoComprobante.value) {
    modalEgresoError.value = 'Debe adjuntar el comprobante o factura de respaldo.';
    return;
  }

  const formData = new FormData();
  formData.append('fecha', formEgreso.value.fecha);
  formData.append('concepto', formEgreso.value.concepto);
  formData.append('monto', formEgreso.value.monto);
  formData.append('beneficiario', formEgreso.value.beneficiario);
  formData.append('comprobante', archivoComprobante.value);

  loadingSolicitud.value = true;
  try {
    await api.post('/api/finanzas/egresos', formData, {
      headers: { 'Content-Type': 'multipart/form-data' },
    });
    showModalSolicitud.value = false;
    fetchEgresos();
    fetchSaldo();
  } catch (err: any) {
    modalEgresoError.value = err.response?.data?.message || 'Error al guardar la solicitud de egreso.';
  } finally {
    loadingSolicitud.value = false;
  }
};

const handleAutorizar = async (egreso: any) => {
  const monto = Number(egreso.monto).toFixed(2);
  if (!await confirmar({
    titulo: '¿Autorizar este egreso?',
    mensaje: `Bs ${monto} para ${egreso.beneficiario}. Con la autorización, Hacienda podrá ejecutarlo. El saldo baja cuando Hacienda registre la ejecución.`,
    textoConfirmar: 'Autorizar egreso',
  })) return;

  try {
    await api.post(`/api/finanzas/egresos/${egreso.id}/autorizar`);
    fetchEgresos();
    fetchSaldo();
    avisar('Egreso autorizado.');
  } catch (err: any) {
    avisar(err.response?.data?.message || 'Error al autorizar el egreso.', 'error');
  }
};

const openRechazoModal = (egreso: any) => {
  egresoSeleccionado.value = egreso;
  motivoRechazoInput.value = '';
  showModalRechazo.value = true;
};

const handleRechazar = async () => {
  if (!egresoSeleccionado.value) return;
  loadingRechazo.value = true;
  try {
    await api.post(`/api/finanzas/egresos/${egresoSeleccionado.value.id}/rechazar`, {
      motivo_rechazo: motivoRechazoInput.value,
    });
    showModalRechazo.value = false;
    fetchEgresos();
    fetchSaldo();
    avisar('Egreso rechazado.');
  } catch (err: any) {
    avisar(err.response?.data?.message || 'Error al rechazar el egreso.', 'error');
  } finally {
    loadingRechazo.value = false;
  }
};

const openEjecutarModal = (egreso: any) => {
  egresoAEjecutar.value = egreso;
  formEjecucion.value = {
    monto_real: String(Number(egreso.monto).toFixed(2)),
    justificativo: '',
  };
  archivoComprobanteEjecucion.value = null;
  modalEjecucionError.value = '';
  showModalEjecutar.value = true;
};

const onFileEjecucionChange = (e: any) => {
  if (e.target.files && e.target.files[0]) {
    archivoComprobanteEjecucion.value = e.target.files[0];
  }
};

const handleEjecutar = async () => {
  modalEjecucionError.value = '';
  if (!egresoAEjecutar.value) return;

  if (!archivoComprobanteEjecucion.value) {
    modalEjecucionError.value = 'Debe adjuntar el comprobante de ejecución.';
    return;
  }

  if (montoDifiere.value && !formEjecucion.value.justificativo.trim()) {
    modalEjecucionError.value = 'Debe justificar la diferencia entre el monto solicitado y el monto real.';
    return;
  }

  const formData = new FormData();
  formData.append('monto_real', formEjecucion.value.monto_real);
  formData.append('comprobante_ejecucion', archivoComprobanteEjecucion.value);
  if (formEjecucion.value.justificativo && formEjecucion.value.justificativo.trim()) {
    formData.append('justificativo', formEjecucion.value.justificativo.trim());
  }

  loadingEjecucion.value = true;
  try {
    await api.post(`/api/finanzas/egresos/${egresoAEjecutar.value.id}/ejecutar`, formData, {
      headers: { 'Content-Type': 'multipart/form-data' },
    });
    showModalEjecutar.value = false;
    fetchEgresos();
    fetchSaldo();
  } catch (err: any) {
    if (err.response?.status === 422 && err.response?.data?.errors) {
      const errors = err.response.data.errors;
      const firstKey = Object.keys(errors)[0];
      modalEjecucionError.value = errors[firstKey][0] || err.response.data.message || 'Error de validación.';
    } else {
      modalEjecucionError.value = err.response?.data?.message || 'Error al registrar la ejecución del egreso.';
    }
  } finally {
    loadingEjecucion.value = false;
  }
};

onMounted(() => {
  fetchSaldo();
  fetchEgresos();
});
</script>

<style scoped>
.bg-navy {
  background-color: var(--color-primary) !important;
}
.text-warning-dark {
  color: #b45309 !important;
}
.btn-navy {
  background-color: var(--color-primary);
  color: white;
}
.badge {
  font-size: 0.875rem !important;
}
.metric-card {
  transition: transform 0.15s ease, box-shadow 0.15s ease;
  min-height: 124px;
}
.metric-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08) !important;
}
.metric-label {
  font-size: 0.76rem;
  letter-spacing: 0.4px;
  text-transform: uppercase;
  font-weight: 700;
}
.metric-value {
  font-size: 1.35rem;
  font-weight: 800;
  line-height: 1.2;
}
.metric-desc {
  font-size: 0.78rem;
  line-height: 1.35;
}
</style>

