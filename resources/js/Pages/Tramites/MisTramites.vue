<template>
  <div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
      <div>
        <h4 class="fw-bold text-navy mb-1"><i class="bi bi-journal-text me-2"></i>Mis Trámites Gremiales</h4>
        <p class="text-muted small mb-0">Solicitudes de certificación y reclamos de descuentos ante la DAF (HU-48, HU-49, HU-50).</p>
      </div>

      <div class="d-flex gap-2">
        <button class="btn btn-outline-primary btn-sm" @click="openCertModal">
          <i class="bi bi-file-earmark-text me-1"></i>Solicitar Certificación Gremial
        </button>
        <button class="btn btn-primary btn-sm" @click="openReclamoModal">
          <i class="bi bi-exclamation-octagon-fill me-1"></i>Registrar Reclamo DAF
        </button>
      </div>
    </div>

    <!-- Alerta de Error de Carga -->
    <div v-if="errorTramites" class="alert alert-danger d-flex align-items-center justify-content-between p-3 rounded-3 mb-4">
      <div class="d-flex align-items-center gap-2">
        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
        <span>{{ errorTramites }}</span>
      </div>
      <button class="btn btn-outline-danger btn-sm" @click="fetchTramites">
        <i class="bi bi-arrow-clockwise me-1"></i>Reintentar
      </button>
    </div>

    <!-- Tabla de Mis Trámites -->
    <div class="card shadow-sm border-0 rounded-3">
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0 tabla-tarjetas">
            <thead class="table-light">
              <tr>
                <th class="ps-3">N° Seguimiento</th>
                <th>Tipo de Trámite</th>
                <th>Motivo / Solicitud</th>
                <th>Fecha Ingreso</th>
                <th>Estado Actual</th>
                <th>Respuesta / Documento</th>
              </tr>
            </thead>
            <tbody>
              <!-- ESTADO DE CARGA -->
              <tr v-if="loadingTramites">
                <td colspan="6" class="text-center py-5">
                  <div class="spinner-border text-primary spinner-border-sm me-2" role="status"></div>
                  <span class="text-muted small">Cargando trámites gremiales...</span>
                </td>
              </tr>

              <!-- DATOS -->
              <tr v-else-if="tramites.length > 0" v-for="t in tramites" :key="t.id">
                <td class="ps-3 font-monospace small fw-bold text-primary" data-label="N° Seguimiento">{{ t.numero_seguimiento }}</td>
                <td data-label="Tipo de Trámite">
                  <div>
                  <span class="badge" :class="t.tipo === 'certificacion_gremial' ? 'bg-primary' : 'bg-warning text-dark'">
                    {{ t.tipo === 'certificacion_gremial' ? 'Certificación Gremial' : 'Reclamo DAF' }}
                  </span>
                  <div v-if="t.tipo_certificacion" class="small text-muted">{{ t.tipo_certificacion }}</div>
                  </div>
                </td>
                <td class="small" data-label="Motivo / Solicitud">
                  <div>
                  <div>{{ t.motivo }}</div>
                  <div v-if="t.meses_reclamados && t.meses_reclamados.length > 0" class="text-muted small mt-1">
                    Meses reclamados:
                    <span v-for="m in t.meses_reclamados" :key="m.mes" class="badge bg-light text-dark border me-1">
                      Mes {{ m.mes }}/{{ m.gestion }}
                    </span>
                  </div>
                  </div>
                </td>
                <td class="small text-muted" data-label="Fecha Ingreso">{{ formatDate(t.created_at) }}</td>
                <td data-label="Estado Actual">
                  <span class="badge" :class="estadoBadgeClass(t.estado)">
                    {{ estadoLabel(t.estado) }}
                  </span>
                </td>
                <td class="small celda-acciones">
                  <!-- Si está resuelto y tiene archivo de resolución -->
                  <div v-if="t.archivo_resolucion">
                    <button type="button" class="btn btn-outline-success btn-sm px-2" @click="abrirResolucion(t.id)">
                      <i class="bi bi-file-earmark-pdf me-1"></i>Descargar Certificación
                    </button>
                  </div>
                  <!-- Si es reclamo resuelto -->
                  <div v-else-if="t.respuesta">
                    <div class="fw-semibold" :class="t.resultado_reclamo === 'corregido' ? 'text-success' : 'text-danger'">
                      Resultado: {{ t.resultado_reclamo === 'corregido' ? 'Favorable / Corregido' : 'No Procede' }}
                    </div>
                    <small class="text-muted fst-italic">"{{ t.respuesta }}"</small>
                  </div>
                  <span v-else class="text-muted fst-italic">En trámite...</span>
                </td>
              </tr>

              <!-- ESTADO VACÍO -->
              <tr v-else>
                <td colspan="6" class="text-center py-4 text-muted small">
                  No has registrado solicitudes de trámite ni reclamos todavía.
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Modal Solicitar Certificación Gremial (HU-48, CU-21) -->
    <div v-if="showCertModal" class="modal-backdrop-custom">
      <div class="modal-dialog-custom shadow-lg">
        <div class="modal-header border-bottom pb-2 mb-3 d-flex justify-content-between align-items-center">
          <h5 class="modal-title fw-bold text-primary">Solicitar Certificación Gremial</h5>
          <button type="button" class="btn-close" @click="showCertModal = false"></button>
        </div>

        <form @submit.prevent="handleEnviarCert">
          <div class="mb-3">
            <label class="form-label small fw-semibold">Tipo de Certificación Requerida *</label>
            <select class="form-select form-select-sm" v-model="formCert.tipo_certificacion" required>
              <option value="Certificado de Afiliación Gremial">Certificado de Afiliación Gremial</option>
              <option value="Certificado de Antigüedad Sindical">Certificado de Antigüedad Sindical</option>
              <option value="Constancia para Concurso Docente">Constancia para Concurso Docente</option>
              <option value="Otro tipo de certificación institucional">Otro tipo de certificación institucional</option>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold">Motivo y Justificación de la Solicitud *</label>
            <textarea class="form-control form-control-sm" rows="3" v-model="formCert.motivo" required placeholder="Describe para qué institución o trámite requieres la certificación..."></textarea>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold">Documento de Respaldo (opcional - PDF/imagen)</label>
            <input type="file" class="form-control form-control-sm" @change="onCertFileChange" accept=".pdf,.png,.jpg" />
          </div>

          <div class="d-flex justify-content-end gap-2 mt-4">
            <button type="button" class="btn btn-secondary btn-sm" @click="showCertModal = false">Cancelar</button>
            <button type="submit" class="btn btn-primary btn-sm" :disabled="loadingCert">
              <span v-if="loadingCert" class="spinner-border spinner-border-sm me-1"></span>
              Enviar Solicitud
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Modal Registrar Reclamo DAF (HU-49, CU-22) -->
    <div v-if="showReclamoModal" class="modal-backdrop-custom">
      <div class="modal-dialog-custom shadow-lg">
        <div class="modal-header border-bottom pb-2 mb-3 d-flex justify-content-between align-items-center">
          <h5 class="modal-title fw-bold text-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i>Registrar Reclamo ante la DAF</h5>
          <button type="button" class="btn-close" @click="showReclamoModal = false"></button>
        </div>

        <form @submit.prevent="handleEnviarReclamo">
          <div class="mb-3">
            <label class="form-label small fw-semibold">Seleccionar los Meses Afectados por la Omisión o Error *:</label>
            <div class="row g-2 p-2 bg-light rounded border">
              <div v-for="(mesNombre, idx) in meses" :key="idx" class="col-4">
                <div class="form-check form-check-inline small">
                  <input
                    class="form-check-input"
                    type="checkbox"
                    :value="idx + 1"
                    v-model="mesesSeleccionados"
                    :id="`checkMes${idx}`"
                  />
                  <label class="form-check-label" :for="`checkMes${idx}`">{{ mesNombre }}</label>
                </div>
              </div>
            </div>
            <small class="text-muted" style="font-size: 0.72rem;">Selecciona uno o varios meses del historial (HU-49).</small>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold">Descripción del Reclamo *</label>
            <textarea
              class="form-control form-control-sm"
              rows="3"
              v-model="formReclamo.motivo"
              required
              placeholder="Explica detalladamente la omisión del descuento o error en la papeleta..."
            ></textarea>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold">Boleta de Pago o Respaldo (opcional - PDF/imagen)</label>
            <input type="file" class="form-control form-control-sm" @change="onReclamoFileChange" accept=".pdf,.png,.jpg" />
          </div>

          <div class="d-flex justify-content-end gap-2 mt-4">
            <button type="button" class="btn btn-secondary btn-sm" @click="showReclamoModal = false">Cancelar</button>
            <button type="submit" class="btn btn-danger btn-sm" :disabled="loadingReclamo || mesesSeleccionados.length === 0">
              <span v-if="loadingReclamo" class="spinner-border spinner-border-sm me-1"></span>
              Registrar Reclamo
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { useRoute } from 'vue-router';
import { api } from '@/stores/auth';
import { abrirArchivo } from '@/composables/useArchivo';

const route = useRoute();
const tramites = ref<any[]>([]);
const loadingTramites = ref(true);
const errorTramites = ref('');

const meses = [
  'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
  'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
];

const showCertModal = ref(false);
const showReclamoModal = ref(false);

const loadingCert = ref(false);
const loadingReclamo = ref(false);

const formCert = ref({
  tipo_certificacion: 'Certificado de Afiliación Gremial',
  motivo: '',
});
const certFile = ref<File | null>(null);

const formReclamo = ref({
  motivo: '',
});
const mesesSeleccionados = ref<number[]>([]);
const reclamoFile = ref<File | null>(null);

const estadoBadgeClass = (estado: string) => {
  switch (estado) {
    case 'recibido': return 'bg-secondary text-white';
    case 'en_revision': return 'bg-warning text-dark';
    case 'resuelto': return 'bg-success text-white';
    case 'rechazado': return 'bg-danger text-white';
    default: return 'bg-light text-dark';
  }
};

const estadoLabel = (estado: string) => {
  switch (estado) {
    case 'recibido': return 'Recibido';
    case 'en_revision': return 'En Revisión';
    case 'resuelto': return 'Resuelto';
    case 'rechazado': return 'Rechazado';
    default: return estado;
  }
};

const fetchTramites = async () => {
  loadingTramites.value = true;
  errorTramites.value = '';
  try {
    const res = await api.get('/api/tramites/mis-tramites');
    tramites.value = res.data;
  } catch (err: any) {
    console.error(err);
    errorTramites.value = err.response?.data?.message || 'Error al conectar para obtener tus trámites.';
  } finally {
    loadingTramites.value = false;
  }
};

const abrirResolucion = (id: number) => {
  abrirArchivo(`/api/tramites/${id}/resolucion`);
};

const openCertModal = () => {
  formCert.value = {
    tipo_certificacion: 'Certificado de Afiliación Gremial',
    motivo: '',
  };
  certFile.value = null;
  showCertModal.value = true;
};

const onCertFileChange = (e: any) => {
  if (e.target.files && e.target.files[0]) {
    certFile.value = e.target.files[0];
  }
};

const handleEnviarCert = async () => {
  const formData = new FormData();
  formData.append('tipo_certificacion', formCert.value.tipo_certificacion);
  formData.append('motivo', formCert.value.motivo);
  if (certFile.value) {
    formData.append('archivo_respaldo', certFile.value);
  }

  loadingCert.value = true;
  try {
    const res = await api.post('/api/tramites/certificacion', formData, {
      headers: { 'Content-Type': 'multipart/form-data' },
    });
    alert(res.data.message);
    showCertModal.value = false;
    fetchTramites();
  } catch (err: any) {
    alert(err.response?.data?.message || 'Error al solicitar certificación.');
  } finally {
    loadingCert.value = false;
  }
};

const openReclamoModal = () => {
  formReclamo.value = { motivo: '' };
  mesesSeleccionados.value = [];
  reclamoFile.value = null;

  if (route.query.mes) {
    mesesSeleccionados.value = [parseInt(route.query.mes as string)];
  }

  showReclamoModal.value = true;
};

const onReclamoFileChange = (e: any) => {
  if (e.target.files && e.target.files[0]) {
    reclamoFile.value = e.target.files[0];
  }
};

const handleEnviarReclamo = async () => {
  const gestion = new Date().getFullYear();
  const mesesPayload = mesesSeleccionados.value.map(m => ({ mes: m, gestion }));

  const formData = new FormData();
  formData.append('motivo', formReclamo.value.motivo);
  mesesPayload.forEach((mes, index) => {
    formData.append(`meses_reclamados[${index}][mes]`, String(mes.mes));
    formData.append(`meses_reclamados[${index}][gestion]`, String(mes.gestion));
  });
  if (reclamoFile.value) {
    formData.append('archivo_respaldo', reclamoFile.value);
  }

  loadingReclamo.value = true;
  try {
    const res = await api.post('/api/tramites/reclamo', formData, {
      headers: { 'Content-Type': 'multipart/form-data' },
    });
    alert(res.data.message);
    showReclamoModal.value = false;
    fetchTramites();
  } catch (err: any) {
    alert(err.response?.data?.message || 'Error al registrar reclamo.');
  } finally {
    loadingReclamo.value = false;
  }
};

const formatDate = (dateStr: string) => {
  if (!dateStr) return '';
  const d = new Date(dateStr);
  return d.toLocaleDateString('es-BO');
};

onMounted(() => {
  fetchTramites();
  if (route.query.nuevo_reclamo) {
    openReclamoModal();
  }
});
</script>



