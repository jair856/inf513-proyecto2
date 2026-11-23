<template>
  <div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h4 class="fw-bold text-navy mb-1"><i class="bi bi-shield-check me-2"></i>Aprobación de Comunicados y Convocatorias</h4>
        <p class="text-muted small mb-0">Revisión, aprobación oficial y devolución de avisos pendientes.</p>
      </div>

      <button class="btn btn-outline-secondary btn-sm" @click="fetchPendientes">
        <i class="bi bi-arrow-clockwise me-1"></i>Actualizar
      </button>
    </div>

    <!-- Alerta de Error de Carga -->
    <div v-if="errorPendientes" class="alert alert-danger d-flex align-items-center justify-content-between p-3 rounded-3 mb-4">
      <div class="d-flex align-items-center gap-2">
        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
        <span>{{ errorPendientes }}</span>
      </div>
      <button class="btn btn-outline-danger btn-sm" @click="fetchPendientes">
        <i class="bi bi-arrow-clockwise me-1"></i>Reintentar
      </button>
    </div>

    <!-- Lista de Pendientes -->
    <div class="row g-3">
      <!-- ESTADO DE CARGA -->
      <div v-if="loadingPendientes" class="col-12">
        <div class="card shadow-sm border-0 rounded-3 p-5 text-center text-muted">
          <div class="spinner-border text-primary spinner-border-sm me-2" role="status"></div>
          <span>Cargando avisos pendientes de aprobación...</span>
        </div>
      </div>

      <!-- DATOS -->
      <template v-else-if="pendientes.length > 0">
        <div v-for="a in pendientes" :key="a.id" class="col-md-6">
          <div class="card shadow-sm border-0 rounded-3 h-100">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
              <span class="badge" :class="getTipoBadgeClass(a.tipo)">
                {{ getTipoLabel(a.tipo) }}
              </span>
              <small class="text-muted">Redactado por: {{ a.redactor?.name || 'Secretaría General' }}</small>
            </div>

            <div class="card-body p-4">
              <h5 class="fw-bold text-navy mb-2">{{ a.titulo }}</h5>
              <p class="text-secondary small mb-3">{{ a.contenido }}</p>

              <!-- Datos de fecha, hora o lugar si los tiene -->
              <div v-if="a.fecha_evento || a.hora_evento || a.lugar_evento" class="p-3 bg-light rounded-3 mb-3 border">
                <div class="row g-2 small mb-0">
                  <div v-if="a.fecha_evento" class="col-sm-6"><strong><i class="bi bi-calendar3 me-1"></i>Fecha:</strong> {{ formatDate(a.fecha_evento) }}</div>
                  <div v-if="a.hora_evento" class="col-sm-6"><strong><i class="bi bi-clock me-1"></i>Hora:</strong> {{ a.hora_evento }}</div>
                  <div v-if="a.lugar_evento" class="col-12 mt-1"><strong><i class="bi bi-geo-alt me-1"></i>Lugar:</strong> {{ a.lugar_evento }}</div>
                </div>
                <div v-if="a.orden_del_dia" class="small pt-2 mt-2 border-top">
                  <strong>Orden del Día:</strong>
                  <pre class="mb-0 mt-1 font-sans text-secondary" style="white-space: pre-line;">{{ a.orden_del_dia }}</pre>
                </div>
              </div>

              <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                <button class="btn btn-outline-danger btn-sm" @click="openDevolverModal(a)">
                  <i class="bi bi-arrow-return-left me-1"></i>Devolver con Observaciones
                </button>
                <button class="btn btn-success btn-sm" @click="handleAprobar(a)">
                  <i class="bi bi-check2-circle me-1"></i>Aprobar y Publicar
                </button>
              </div>
            </div>
          </div>
        </div>
      </template>

      <!-- ESTADO VACÍO -->
      <div v-else class="col-12">
        <div class="card shadow-sm border-0 rounded-3">
          <EstadoVacio
            icono="bi-check2-all"
            titulo="Al día: sin avisos pendientes"
            mensaje="Todos los comunicados y convocatorias redactados han sido revisados y procesados."
          />
        </div>
      </div>
    </div>

    <!-- Modal Devolver con Observaciones (HU-45) -->
    <div v-if="showDevolverModal" class="modal-backdrop-custom">
      <div class="modal-dialog-custom shadow-lg">
        <div class="modal-header border-bottom pb-2 mb-3 d-flex justify-content-between align-items-center">
          <h5 class="modal-title fw-bold text-danger">Devolver Aviso a Secretaría General</h5>
          <button type="button" class="btn-close" aria-label="Cerrar" @click="showDevolverModal = false"></button>
        </div>

        <div class="mb-3">
          <p class="small text-muted mb-2">Aviso: <strong>{{ avisoSeleccionado?.titulo }}</strong></p>
          <label for="avisos-pendientes-observaciones" class="form-label small fw-semibold">Observaciones y Correcciones Requeridas *:</label>
          <textarea
            id="avisos-pendientes-observaciones"
            class="form-control form-control-sm"
            rows="3"
            v-model="observacionInput"
            required
            placeholder="Indica con claridad qué debe ajustarse o corregirse antes de su aprobación..."
          ></textarea>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4">
          <button type="button" class="btn btn-secondary btn-sm" @click="showDevolverModal = false">Cancelar</button>
          <button type="button" class="btn btn-danger btn-sm" :disabled="!observacionInput.trim() || loadingDevolver" @click="handleDevolver">
            <span v-if="loadingDevolver" class="spinner-border spinner-border-sm me-1"></span>
            Confirmar Devolución
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { api } from '@/stores/auth';
import { confirmar } from '@/composables/useConfirm';
import { avisar } from '@/composables/useAviso';
import EstadoVacio from '@/components/EstadoVacio.vue';

const pendientes = ref<any[]>([]);
const loadingPendientes = ref(true);
const errorPendientes = ref('');
const showDevolverModal = ref(false);
const avisoSeleccionado = ref<any>(null);
const observacionInput = ref('');
const loadingDevolver = ref(false);

const fetchPendientes = async () => {
  loadingPendientes.value = true;
  errorPendientes.value = '';
  try {
    const res = await api.get('/api/avisos/pendientes');
    pendientes.value = res.data;
  } catch (err: any) {
    console.error(err);
    errorPendientes.value = err.response?.data?.message || 'Error al conectar para obtener los avisos pendientes.';
  } finally {
    loadingPendientes.value = false;
  }
};

const handleAprobar = async (aviso: any) => {
  if (!await confirmar({
    titulo: '¿Aprobar y publicar este aviso?',
    mensaje: `«${aviso.titulo}» quedará publicado para los docentes.`,
    textoConfirmar: 'Aprobar y publicar',
  })) return;

  try {
    await api.post(`/api/avisos/${aviso.id}/aprobar`);
    avisar('Aviso aprobado y publicado exitosamente.');
    fetchPendientes();
  } catch (err: any) {
    avisar(err.response?.data?.message || 'Error al aprobar el aviso.', 'error');
  }
};

const openDevolverModal = (aviso: any) => {
  avisoSeleccionado.value = aviso;
  observacionInput.value = '';
  showDevolverModal.value = true;
};

const handleDevolver = async () => {
  if (!avisoSeleccionado.value) return;
  loadingDevolver.value = true;
  try {
    await api.post(`/api/avisos/${avisoSeleccionado.value.id}/devolver`, {
      observacion: observacionInput.value,
    });
    avisar('Aviso devuelto a Secretaría General con observaciones.');
    showDevolverModal.value = false;
    fetchPendientes();
  } catch (err: any) {
    avisar(err.response?.data?.message || 'Error al devolver el aviso.', 'error');
  } finally {
    loadingDevolver.value = false;
  }
};

const getTipoLabel = (tipo: string) => {
  switch (tipo) {
    case 'convocatoria': return 'Convocatoria a Asamblea';
    case 'actividad': return 'Actividad Gremial';
    default: return 'Comunicado Oficial';
  }
};

const getTipoBadgeClass = (tipo: string) => {
  switch (tipo) {
    case 'convocatoria': return 'bg-primary text-white';
    case 'actividad': return 'bg-success text-white';
    default: return 'bg-warning text-dark';
  }
};

const formatDate = (dateStr: string) => {
  if (!dateStr) return '';
  const clean = dateStr.includes('T') ? dateStr.split('T')[0] : dateStr.substring(0, 10);
  const parts = clean.split('-');
  if (parts.length === 3) {
    return `${parts[2]}/${parts[1]}/${parts[0]}`;
  }
  return dateStr;
};

onMounted(fetchPendientes);
</script>



