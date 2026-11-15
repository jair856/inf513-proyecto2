<template>
  <div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
      <div>
        <h4 class="fw-bold text-navy mb-1"><i class="bi bi-inbox-fill me-2"></i>Bandeja de Trámites y Reclamos</h4>
        <p class="text-muted small mb-0">Atención y resolución oficial de trámites gremiales (HU-51, HU-52, HU-53).</p>
      </div>

      <div class="d-flex gap-2">
        <select class="form-select form-select-sm" v-model="filtroTipo" @change="fetchBandeja">
          <option value="">Todos los Tipos</option>
          <option value="certificacion_gremial">Certificaciones Gremiales</option>
          <option value="reclamo_daf">Reclamos ante la DAF</option>
        </select>
        <select class="form-select form-select-sm" v-model="filtroEstado" @change="fetchBandeja">
          <option value="">Todos los Estados</option>
          <option value="recibido">Recibidos (Nuevos)</option>
          <option value="en_revision">En Revisión</option>
          <option value="resuelto">Resueltos</option>
          <option value="rechazado">Rechazados</option>
        </select>
      </div>
    </div>

    <!-- Alerta de Error de Carga -->
    <div v-if="errorBandeja" class="alert alert-danger d-flex align-items-center justify-content-between p-3 rounded-3 mb-4">
      <div class="d-flex align-items-center gap-2">
        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
        <span>{{ errorBandeja }}</span>
      </div>
      <button class="btn btn-outline-danger btn-sm" @click="fetchBandeja">
        <i class="bi bi-arrow-clockwise me-1"></i>Reintentar
      </button>
    </div>

    <!-- Tabla Bandeja (Ordenada por antigüedad - HU-51) -->
    <div class="card shadow-sm border-0 rounded-3">
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th class="ps-3">N° Seguimiento</th>
                <th>Docente Solicitante</th>
                <th>Tipo de Trámite</th>
                <th>Motivo / Meses</th>
                <th>Fecha Ingreso</th>
                <th>Estado</th>
                <th class="text-end pe-3">Acciones</th>
              </tr>
            </thead>
            <tbody>
              <!-- ESTADO DE CARGA -->
              <tr v-if="loadingBandeja">
                <td colspan="7" class="text-center py-5">
                  <div class="spinner-border text-primary spinner-border-sm me-2" role="status"></div>
                  <span class="text-muted small">Cargando bandeja de trámites...</span>
                </td>
              </tr>

              <!-- DATOS -->
              <tr v-else-if="tramites.length > 0" v-for="t in tramites" :key="t.id">
                <td class="ps-3 font-monospace small fw-bold text-primary">{{ t.numero_seguimiento }}</td>
                <td>
                  <div class="fw-semibold small text-dark">{{ t.docente?.nombres }} {{ t.docente?.apellidos }}</div>
                  <small class="text-muted">{{ t.docente?.carrera }}</small>
                </td>
                <td>
                  <span class="badge" :class="t.tipo === 'certificacion_gremial' ? 'bg-primary' : 'bg-warning text-dark'">
                    {{ t.tipo === 'certificacion_gremial' ? 'Certificación' : 'Reclamo DAF' }}
                  </span>
                  <div v-if="t.tipo_certificacion" class="small text-muted">{{ t.tipo_certificacion }}</div>
                </td>
                <td class="small" style="max-width: 250px;">
                  <div>{{ t.motivo }}</div>
                  <div v-if="t.meses_reclamados && t.meses_reclamados.length > 0" class="mt-1">
                    <span v-for="m in t.meses_reclamados" :key="m.mes" class="badge bg-light text-dark border me-1">
                      Mes {{ m.mes }}/{{ m.gestion }}
                    </span>
                  </div>
                  <div v-if="t.archivo_respaldo" class="mt-1">
                    <button type="button" class="btn btn-link p-0 small text-decoration-none" @click="abrirRespaldo(t.id)">
                      <i class="bi bi-paperclip me-1"></i>Ver Respaldo
                    </button>
                  </div>
                </td>
                <td class="small text-muted">{{ formatDate(t.created_at) }}</td>
                <td>
                  <span class="badge" :class="estadoBadgeClass(t.estado)">
                    {{ estadoLabel(t.estado) }}
                  </span>
                </td>
                <td class="text-end pe-3">
                  <!-- Si está en trámite -->
                  <template v-if="t.estado === 'recibido' || t.estado === 'en_revision'">
                    <button v-if="auth.isSecretarioGeneral" class="btn btn-outline-primary btn-sm me-1 py-0 px-2" @click="atenderTramite(t)">
                      <i class="bi bi-check-circle me-1"></i>Atender / Resolver
                    </button>
                    <button v-if="t.estado === 'recibido' && auth.isPresidente" class="btn btn-outline-primary btn-sm me-1 py-0 px-2" @click="iniciarRevision(t)">
                      <i class="bi bi-play-circle me-1"></i>Iniciar revisión
                    </button>
                    <button class="btn btn-outline-danger btn-sm py-0 px-2" @click="openRechazoModal(t)">
                      <i class="bi bi-x-circle me-1"></i>Rechazar
                    </button>
                  </template>
                  <!-- Si ya está resuelto -->
                  <template v-else-if="t.estado === 'resuelto'">
                    <button type="button" v-if="t.archivo_resolucion" class="btn btn-outline-success btn-sm py-0 px-2 me-1" @click="abrirResolucion(t.id)">
                      <i class="bi bi-file-earmark-pdf me-1"></i>PDF
                    </button>
                    <span v-else class="badge bg-light text-success border">Resuelto</span>
                  </template>
                  <span v-else class="badge bg-light text-danger border">Rechazado</span>
                </td>
              </tr>

              <!-- ESTADO VACÍO -->
              <tr v-else>
                <td colspan="7" class="text-center py-4 text-muted small">
                  No hay trámites pendientes en la bandeja con los filtros actuales.
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Modal Resolver Certificación (HU-52) -->
    <div v-if="showResolverCertModal" class="modal-backdrop-custom">
      <div class="modal-dialog-custom shadow-lg">
        <div class="modal-header border-bottom pb-2 mb-3 d-flex justify-content-between align-items-center">
          <h5 class="modal-title fw-bold text-primary"><i class="bi bi-check-circle-fill me-2"></i>Resolver Certificación Gremial</h5>
          <button type="button" class="btn-close" @click="showResolverCertModal = false"></button>
        </div>

        <form @submit.prevent="handleResolverCert">
          <div class="mb-3">
            <p class="small text-muted mb-1">Docente: <strong>{{ tramiteSeleccionado?.docente?.nombres }} {{ tramiteSeleccionado?.docente?.apellidos }}</strong></p>
            <p class="small text-muted mb-2">Trámite: <strong>{{ tramiteSeleccionado?.numero_seguimiento }}</strong> ({{ tramiteSeleccionado?.tipo_certificacion }})</p>

            <label class="form-label small fw-semibold">Adjuntar Certificación Oficial Firmada (PDF Obligatorio - HU-52) *</label>
            <input type="file" class="form-control form-control-sm" @change="onCertFileChange" accept=".pdf" required />
            <small class="text-muted" style="font-size: 0.72rem;">El docente podrá descargar este archivo directamente desde su portal.</small>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold">Mensaje o Respuesta para el Afiliado:</label>
            <textarea class="form-control form-control-sm" rows="2" v-model="respuestaInput" placeholder="Certificación gremial emitida satisfactoriamente."></textarea>
          </div>

          <div class="alert alert-info py-2 small mb-0">
            <i class="bi bi-bell-fill me-1"></i>
            Al resolver, el estado cambiará a <strong>Resuelto</strong> y se notificará de inmediato al docente en el portal y por correo electrónico (HU-55).
          </div>

          <div class="d-flex justify-content-end gap-2 mt-4">
            <button type="button" class="btn btn-secondary btn-sm" @click="showResolverCertModal = false">Cancelar</button>
            <button type="submit" class="btn btn-success btn-sm" :disabled="loadingResolucion || !archivoResolucion">
              <span v-if="loadingResolucion" class="spinner-border spinner-border-sm me-1"></span>
              Emitir y Notificar
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Modal Resolver Reclamo DAF (HU-53) -->
    <div v-if="showResolverReclamoModal" class="modal-backdrop-custom">
      <div class="modal-dialog-custom shadow-lg">
        <div class="modal-header border-bottom pb-2 mb-3 d-flex justify-content-between align-items-center">
          <h5 class="modal-title fw-bold text-primary"><i class="bi bi-check-circle-fill me-2"></i>Resolver Reclamo ante la DAF</h5>
          <button type="button" class="btn-close" @click="showResolverReclamoModal = false"></button>
        </div>

        <form @submit.prevent="handleResolverReclamo">
          <div class="mb-3">
            <p class="small text-muted mb-1">Docente: <strong>{{ tramiteSeleccionado?.docente?.nombres }} {{ tramiteSeleccionado?.docente?.apellidos }}</strong></p>
            <p class="small text-muted mb-3">Reclamo: <strong>{{ tramiteSeleccionado?.numero_seguimiento }}</strong></p>

            <label class="form-label small fw-semibold">Resultado de la Gestión ante la DAF (HU-53) *:</label>
            <div class="d-flex gap-3 mb-3">
              <div class="form-check">
                <input class="form-check-input" type="radio" value="corregido" v-model="resultadoReclamoInput" id="rCorregido" required />
                <label class="form-check-label small fw-semibold text-success" for="rCorregido">
                  Favorable / Descuento Corregido
                </label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" value="no_procede" v-model="resultadoReclamoInput" id="rNoProcede" required />
                <label class="form-check-label small fw-semibold text-danger" for="rNoProcede">
                  No Procede
                </label>
              </div>
            </div>

            <label class="form-label small fw-semibold">Respuesta Explicativa para el Docente *:</label>
            <textarea
              class="form-control form-control-sm"
              rows="3"
              v-model="respuestaInput"
              required
              placeholder="Detalla qué acción o respuesta se obtuvo con la Dirección Administrativa Financiera..."
            ></textarea>
          </div>

          <div class="alert alert-info py-2 small mb-0">
            <i class="bi bi-bell-fill me-1"></i>
            El docente recibirá la notificación con el resultado en su portal y en su correo registrado (HU-55).
          </div>

          <div class="d-flex justify-content-end gap-2 mt-4">
            <button type="button" class="btn btn-secondary btn-sm" @click="showResolverReclamoModal = false">Cancelar</button>
            <button type="submit" class="btn btn-primary btn-sm" :disabled="loadingResolucion || !respuestaInput.trim()">
              <span v-if="loadingResolucion" class="spinner-border spinner-border-sm me-1"></span>
              Registrar Resolución
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Modal Rechazar Trámite -->
    <div v-if="showRechazoModal" class="modal-backdrop-custom">
      <div class="modal-dialog-custom shadow-lg">
        <div class="modal-header border-bottom pb-2 mb-3 d-flex justify-content-between align-items-center">
          <h5 class="modal-title fw-bold text-danger">Rechazar Trámite</h5>
          <button type="button" class="btn-close" @click="showRechazoModal = false"></button>
        </div>

        <div class="mb-3">
          <p class="small text-muted mb-2">Trámite #{{ tramiteSeleccionado?.numero_seguimiento }}</p>
          <label class="form-label small fw-semibold">Motivo del Rechazo *:</label>
          <textarea class="form-control form-control-sm" rows="3" v-model="motivoRechazoInput" required placeholder="Ingresa la razón del rechazo..."></textarea>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4">
          <button type="button" class="btn btn-secondary btn-sm" @click="showRechazoModal = false">Cancelar</button>
          <button type="button" class="btn btn-danger btn-sm" :disabled="loadingResolucion || !motivoRechazoInput.trim()" @click="handleRechazar">
            <span v-if="loadingResolucion" class="spinner-border spinner-border-sm me-1"></span>
            Confirmar Rechazo
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { useAuthStore, api } from '@/stores/auth';
import { abrirArchivo } from '@/composables/useArchivo';

const auth = useAuthStore();
const tramites = ref<any[]>([]);
const loadingBandeja = ref(true);
const errorBandeja = ref('');
const filtroTipo = ref('');
const filtroEstado = ref('');

const showResolverCertModal = ref(false);
const showResolverReclamoModal = ref(false);
const showRechazoModal = ref(false);

const tramiteSeleccionado = ref<any>(null);
const archivoResolucion = ref<File | null>(null);
const resultadoReclamoInput = ref<'corregido' | 'no_procede'>('corregido');
const respuestaInput = ref('');
const motivoRechazoInput = ref('');

const loadingResolucion = ref(false);

const abrirRespaldo = (id: number) => {
  abrirArchivo(`/api/tramites/${id}/respaldo`);
};

const abrirResolucion = (id: number) => {
  abrirArchivo(`/api/tramites/${id}/resolucion`);
};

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

const fetchBandeja = async () => {
  loadingBandeja.value = true;
  errorBandeja.value = '';
  try {
    const res = await api.get('/api/tramites/bandeja', {
      params: {
        tipo: filtroTipo.value || undefined,
        estado: filtroEstado.value || undefined,
      },
    });
    tramites.value = res.data;
  } catch (err: any) {
    console.error(err);
    errorBandeja.value = err.response?.data?.message || 'Error al conectar para obtener los trámites.';
  } finally {
    loadingBandeja.value = false;
  }
};

const iniciarRevision = async (tramite: any) => {
  try {
    await api.post(`/api/tramites/${tramite.id}/iniciar-revision`);
    await fetchBandeja();
  } catch (err: any) {
    alert(err.response?.data?.message || 'Error al iniciar la revisión del trámite.');
  }
};

const atenderTramite = async (tramite: any) => {
  tramiteSeleccionado.value = tramite;
  respuestaInput.value = '';

  // Al abrir el trámite nuevo, cambia a «En revisión» (HU-51)
  if (tramite.estado === 'recibido') {
    try {
      await api.post(`/api/tramites/${tramite.id}/iniciar-revision`);
      tramite.estado = 'en_revision';
    } catch {}
  }

  if (tramite.tipo === 'certificacion_gremial') {
    archivoResolucion.value = null;
    showResolverCertModal.value = true;
  } else {
    resultadoReclamoInput.value = 'corregido';
    showResolverReclamoModal.value = true;
  }
};

const onCertFileChange = (e: any) => {
  if (e.target.files && e.target.files[0]) {
    archivoResolucion.value = e.target.files[0];
  }
};

const handleResolverCert = async () => {
  if (!tramiteSeleccionado.value || !archivoResolucion.value) return;

  const formData = new FormData();
  formData.append('archivo_resolucion', archivoResolucion.value);
  formData.append('respuesta', respuestaInput.value);

  loadingResolucion.value = true;
  try {
    await api.post(`/api/tramites/${tramiteSeleccionado.value.id}/resolver-certificacion`, formData, {
      headers: { 'Content-Type': 'multipart/form-data' },
    });
    alert('Certificación resuelta y notificada al docente.');
    showResolverCertModal.value = false;
    fetchBandeja();
  } catch (err: any) {
    alert(err.response?.data?.message || 'Error al resolver la certificación.');
  } finally {
    loadingResolucion.value = false;
  }
};

const handleResolverReclamo = async () => {
  if (!tramiteSeleccionado.value) return;

  loadingResolucion.value = true;
  try {
    await api.post(`/api/tramites/${tramiteSeleccionado.value.id}/resolver-reclamo`, {
      resultado_reclamo: resultadoReclamoInput.value,
      respuesta: respuestaInput.value,
    });
    alert('Reclamo resuelto y notificado al docente.');
    showResolverReclamoModal.value = false;
    fetchBandeja();
  } catch (err: any) {
    alert(err.response?.data?.message || 'Error al resolver el reclamo.');
  } finally {
    loadingResolucion.value = false;
  }
};

const openRechazoModal = (tramite: any) => {
  tramiteSeleccionado.value = tramite;
  motivoRechazoInput.value = '';
  showRechazoModal.value = true;
};

const handleRechazar = async () => {
  if (!tramiteSeleccionado.value) return;
  loadingResolucion.value = true;
  try {
    await api.post(`/api/tramites/${tramiteSeleccionado.value.id}/rechazar`, {
      respuesta: motivoRechazoInput.value,
    });
    alert('Trámite rechazado.');
    showRechazoModal.value = false;
    fetchBandeja();
  } catch (err: any) {
    alert(err.response?.data?.message || 'Error al rechazar trámite.');
  } finally {
    loadingResolucion.value = false;
  }
};

const formatDate = (dateStr: string) => {
  if (!dateStr) return '';
  const d = new Date(dateStr);
  return d.toLocaleDateString('es-BO');
};

onMounted(fetchBandeja);
</script>

