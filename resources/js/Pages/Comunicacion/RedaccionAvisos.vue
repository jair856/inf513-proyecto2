<template>
  <div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
      <div>
        <h4 class="fw-bold text-navy mb-1"><i class="bi bi-megaphone me-2"></i>Redacción de Comunicados y Convocatorias</h4>
        <p class="text-muted small mb-0">Emisión de avisos institucionales para aprobación de Presidente.</p>
      </div>

      <button class="btn btn-primary btn-sm" @click="openNuevoModal">
        <i class="bi bi-pencil-square me-1"></i>Nuevo Comunicado o Convocatoria
      </button>
    </div>

    <!-- Alerta de Error de Carga -->
    <div v-if="errorAvisos" class="alert alert-danger d-flex align-items-center justify-content-between p-3 rounded-3 mb-4">
      <div class="d-flex align-items-center gap-2">
        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
        <span>{{ errorAvisos }}</span>
      </div>
      <button class="btn btn-outline-danger btn-sm" @click="fetchAvisos">
        <i class="bi bi-arrow-clockwise me-1"></i>Reintentar
      </button>
    </div>

    <!-- Lista de Avisos de Secretaría General -->
    <div class="card shadow-sm border-0 rounded-3">
      <div class="card-header bg-white py-3 border-bottom">
        <h6 class="fw-bold text-secondary mb-0">Bandeja de Redacción y Estado de Avisos</h6>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0 tabla-tarjetas">
            <thead class="table-light">
              <tr>
                <th class="ps-3">Tipo</th>
                <th>Título</th>
                <th>Fecha Evento / Publicación</th>
                <th>Estado</th>
                <th>Observación de Presidente</th>
                <th class="text-end pe-3">Acciones</th>
              </tr>
            </thead>
            <tbody>
              <!-- ESTADO DE CARGA -->
              <tr v-if="loadingAvisos">
                <td colspan="6" class="text-center py-5">
                  <div class="spinner-border text-primary spinner-border-sm me-2" role="status"></div>
                  <span class="text-muted small">Cargando comunicados y convocatorias...</span>
                </td>
              </tr>

              <!-- DATOS -->
              <tr v-else-if="avisos.length > 0" v-for="a in avisos" :key="a.id">
                <td class="ps-3" data-label="Tipo">
                  <span class="badge" :class="getTipoBadgeClass(a.tipo)">
                    {{ getTipoLabel(a.tipo) }}
                  </span>
                </td>
                <td data-label="Título">
                  <div>
                  <div class="fw-semibold small text-dark">{{ a.titulo }}</div>
                  <div class="text-muted small text-truncate" style="max-width: 350px;">{{ a.contenido }}</div>
                  </div>
                </td>
                <td class="small" data-label="Fecha Evento / Publicación">
                  <span v-if="a.fecha_efectiva || a.fecha_evento || a.fecha_publicacion">
                    <i class="bi bi-calendar3 me-1"></i>{{ formatDate(a.fecha_efectiva || a.fecha_evento || a.fecha_publicacion) }}
                  </span>
                  <span v-else class="text-muted">-</span>
                </td>
                <td data-label="Estado">
                  <span class="badge" :class="estadoBadgeClass(a.estado)">
                    {{ estadoLabel(a.estado) }}
                  </span>
                </td>
                <td class="small" data-label="Observación de Presidente">
                  <div v-if="a.observacion" class="alert alert-danger py-1 px-2 mb-0 small">
                    <i class="bi bi-exclamation-circle me-1"></i>{{ a.observacion }}
                  </div>
                  <span v-else class="text-muted">-</span>
                </td>
                <td class="text-end pe-3 celda-acciones">
                  <button
                    v-if="a.estado === 'borrador' || a.estado === 'devuelto'"
                    class="btn btn-outline-primary btn-sm px-2"
                    title="Editar y enviar a aprobación"
                    @click="openEditarModal(a)"
                  >
                    <i class="bi bi-pencil me-1"></i>Editar
                  </button>
                  <span v-else class="text-muted small"><i class="bi bi-check2-all me-1"></i>Enviado</span>
                </td>
              </tr>

              <!-- ESTADO VACÍO -->
              <tr v-else>
                <td colspan="6" class="p-0 border-0">
                  <EstadoVacio
                    icono="bi-megaphone"
                    titulo="Sin avisos redactados"
                    mensaje="No hay avisos o comunicados registrados todavía en el sistema."
                    texto-boton="Redactar Primer Aviso"
                    icono-boton="bi-plus-circle"
                    @accion="openNuevoModal"
                  />
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Modal Redactar / Editar Aviso -->
    <div v-if="showModal" class="modal-backdrop-custom">
      <div class="modal-dialog-custom modal-lg shadow-lg">
        <div class="modal-header border-bottom pb-2 mb-3 d-flex justify-content-between align-items-center">
          <h5 class="modal-title fw-bold text-primary">
            {{ editandoId ? 'Editar Aviso Devuelto o Borrador' : 'Redactar Nuevo Aviso Oficial' }}
          </h5>
          <button type="button" class="btn-close" aria-label="Cerrar" @click="showModal = false"></button>
        </div>

        <div v-if="formAviso.observacion" class="alert alert-warning py-2 small mb-3">
          <strong>Observación de Presidente:</strong> {{ formAviso.observacion }}
        </div>

        <form @submit.prevent="handleGuardar">
          <div class="mb-3">
            <label class="form-label small fw-semibold d-block">Tipo de Publicación</label>
            <div class="btn-group btn-group-sm w-100" role="group" aria-label="Tipo de Publicación">
              <button
                type="button"
                class="btn py-2"
                :class="formAviso.tipo === 'comunicado' ? 'btn-primary' : 'btn-outline-secondary'"
                :disabled="!!editandoId"
                @click="formAviso.tipo = 'comunicado'"
              >
                <i class="bi bi-megaphone me-1" aria-hidden="true"></i>Comunicado
              </button>
              <button
                type="button"
                class="btn py-2"
                :class="formAviso.tipo === 'convocatoria' ? 'btn-primary' : 'btn-outline-secondary'"
                :disabled="!!editandoId"
                @click="formAviso.tipo = 'convocatoria'"
              >
                <i class="bi bi-people me-1" aria-hidden="true"></i>Convocatoria
              </button>
              <button
                type="button"
                class="btn py-2"
                :class="formAviso.tipo === 'actividad' ? 'btn-primary' : 'btn-outline-secondary'"
                :disabled="!!editandoId"
                @click="formAviso.tipo = 'actividad'"
              >
                <i class="bi bi-calendar-event me-1" aria-hidden="true"></i>Actividad
              </button>
            </div>
          </div>

          <div class="mb-3">
            <label for="redaccion-titulo" class="form-label small fw-semibold">Título del Aviso *</label>
            <input id="redaccion-titulo" type="text" class="form-control form-control-sm" v-model="formAviso.titulo" required placeholder="Título claro y oficial" />
          </div>

          <div class="mb-3">
            <label for="redaccion-contenido" class="form-label small fw-semibold">Contenido Principal *</label>
            <textarea id="redaccion-contenido" class="form-control form-control-sm" rows="3" v-model="formAviso.contenido" required placeholder="Texto informativo de la publicación..."></textarea>
          </div>

          <!-- Campos específicos para Convocatoria a Asamblea -->
          <div v-if="formAviso.tipo === 'convocatoria'" class="p-3 bg-light rounded-3 mb-3 border">
            <h6 class="fw-bold small text-primary mb-2"><i class="bi bi-people-fill me-1"></i>Datos de la Convocatoria a Asamblea</h6>
            <div class="row g-2 mb-2">
              <div class="col-md-4">
                <label for="redaccion-fecha-evento" class="form-label small fw-semibold">Fecha del Evento *</label>
                <input id="redaccion-fecha-evento" type="date" class="form-control form-control-sm" v-model="formAviso.fecha_evento" required :min="FECHA_MINIMA" @click="abrirSelectorFecha" />
              </div>
              <div class="col-md-4">
                <label for="redaccion-hora-evento" class="form-label small fw-semibold">Hora de Inicio *</label>
                <input id="redaccion-hora-evento" type="text" class="form-control form-control-sm" v-model="formAviso.hora_evento" required placeholder="Ej: 18:30 hrs" />
              </div>
              <div class="col-md-4">
                <label for="redaccion-lugar-evento" class="form-label small fw-semibold">Lugar de Reunión *</label>
                <input id="redaccion-lugar-evento" type="text" class="form-control form-control-sm" v-model="formAviso.lugar_evento" required placeholder="Ej: Auditorio FICH" />
              </div>
            </div>

            <div class="mb-0">
              <label for="redaccion-orden-del-dia" class="form-label small fw-semibold">Orden del Día *</label>
              <textarea id="redaccion-orden-del-dia" class="form-control form-control-sm" rows="3" v-model="formAviso.orden_del_dia" required placeholder="1. Control de asistencia...&#10;2. Informe de gestión...&#10;3. Varios..."></textarea>
            </div>
          </div>

          <!-- Campos específicos para Actividad Institucional -->
          <div v-else-if="formAviso.tipo === 'actividad'" class="p-3 bg-light rounded-3 mb-3 border">
            <h6 class="fw-bold small text-success mb-2"><i class="bi bi-calendar-check me-1"></i>Datos de la Actividad Institucional / Gremial</h6>
            <div class="row g-2 mb-0">
              <div class="col-md-4">
                <label for="redaccion-actividad-fecha" class="form-label small fw-semibold">Fecha de la Actividad *</label>
                <input id="redaccion-actividad-fecha" type="date" class="form-control form-control-sm" v-model="formAviso.fecha_evento" required :min="FECHA_MINIMA" @click="abrirSelectorFecha" />
              </div>
              <div class="col-md-4">
                <label for="redaccion-actividad-hora" class="form-label small fw-semibold">Hora (Opcional)</label>
                <input id="redaccion-actividad-hora" type="text" class="form-control form-control-sm" v-model="formAviso.hora_evento" placeholder="Ej: 10:00 hrs" />
              </div>
              <div class="col-md-4">
                <label for="redaccion-actividad-lugar" class="form-label small fw-semibold">Lugar / Ubicación</label>
                <input id="redaccion-actividad-lugar" type="text" class="form-control form-control-sm" v-model="formAviso.lugar_evento" placeholder="Ej: Campus FICH - Cancha Polifuncional" />
              </div>
            </div>
          </div>

          <!-- Campos para Comunicado / Aviso Oficial -->
          <div v-else class="p-3 bg-light rounded-3 mb-3 border">
            <div class="row g-2 mb-0">
              <div class="col-md-6">
                <label for="redaccion-fecha-programada" class="form-label small fw-semibold">Fecha Programada / Efectiva (Opcional)</label>
                <input id="redaccion-fecha-programada" type="date" class="form-control form-control-sm" v-model="formAviso.fecha_evento" :min="FECHA_MINIMA" @click="abrirSelectorFecha" />
                <span class="small text-muted">Si se deja vacío, se publicará con la fecha del día en que el Presidente lo apruebe.</span>
              </div>
            </div>
          </div>

          <div class="alert alert-info py-2 small mb-0">
            <i class="bi bi-info-circle me-1"></i>
            Ninguna publicación se difunde sin la aprobación de Presidente. Una vez aprobada, figurará automáticamente en el <strong>Calendario Institucional</strong> y en el portal general para todos los docentes.
          </div>

          <div class="d-flex justify-content-end gap-2 mt-4">
            <button type="button" class="btn btn-secondary btn-sm" @click="showModal = false">Cancelar</button>
            <button
              v-if="!editandoId"
              type="button"
              class="btn btn-outline-secondary btn-sm"
              @click="handleGuardarBorrador"
              :disabled="loading"
            >
              Guardar como Borrador
            </button>
            <button type="submit" class="btn btn-primary btn-sm" :disabled="loading">
              <span v-if="loading" class="spinner-border spinner-border-sm me-1"></span>
              Enviar a Aprobación
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { api } from '@/stores/auth';
import { avisar } from '@/composables/useAviso';
import { FECHA_MINIMA, abrirSelectorFecha } from '@/composables/useFechas';
import EstadoVacio from '@/components/EstadoVacio.vue';

const avisos = ref<any[]>([]);
const loadingAvisos = ref(true);
const errorAvisos = ref('');
const showModal = ref(false);
const editandoId = ref<number | null>(null);
const loading = ref(false);

const formAviso = ref({
  tipo: 'comunicado',
  titulo: '',
  contenido: '',
  fecha_evento: '',
  hora_evento: '',
  lugar_evento: '',
  orden_del_dia: '',
  observacion: '',
});

const estadoBadgeClass = (estado: string) => {
  switch (estado) {
    case 'borrador': return 'bg-secondary text-white';
    case 'pendiente_aprobacion': return 'bg-warning text-dark';
    case 'devuelto': return 'bg-danger text-white';
    case 'publicado': return 'bg-success text-white';
    default: return 'bg-light text-dark';
  }
};

const estadoLabel = (estado: string) => {
  switch (estado) {
    case 'borrador': return 'Borrador';
    case 'pendiente_aprobacion': return 'Pendiente de Aprobación';
    case 'devuelto': return 'Devuelto con Observaciones';
    case 'publicado': return 'Publicado Oficialmente';
    default: return estado;
  }
};

const fetchAvisos = async () => {
  loadingAvisos.value = true;
  errorAvisos.value = '';
  try {
    const res = await api.get('/api/avisos');
    avisos.value = res.data;
  } catch (err: any) {
    console.error(err);
    errorAvisos.value = err.response?.data?.message || 'Error al conectar para obtener los avisos.';
  } finally {
    loadingAvisos.value = false;
  }
};

const openNuevoModal = () => {
  editandoId.value = null;
  formAviso.value = {
    tipo: 'comunicado',
    titulo: '',
    contenido: '',
    fecha_evento: '',
    hora_evento: '',
    lugar_evento: '',
    orden_del_dia: '',
    observacion: '',
  };
  showModal.value = true;
};

const openEditarModal = (aviso: any) => {
  editandoId.value = aviso.id;
  formAviso.value = {
    tipo: aviso.tipo,
    titulo: aviso.titulo,
    contenido: aviso.contenido,
    fecha_evento: aviso.fecha_evento || '',
    hora_evento: aviso.hora_evento || '',
    lugar_evento: aviso.lugar_evento || '',
    orden_del_dia: aviso.orden_del_dia || '',
    observacion: aviso.observacion || '',
  };
  showModal.value = true;
};

const handleGuardar = async () => {
  loading.value = true;
  try {
    if (editandoId.value) {
      await api.put(`/api/avisos/${editandoId.value}`, {
        ...formAviso.value,
        enviar_aprobacion: true,
      });
      avisar('Aviso actualizado y enviado a aprobación.');
    } else {
      await api.post('/api/avisos', {
        ...formAviso.value,
        guardar_como_borrador: false,
      });
      avisar('Aviso enviado para aprobación de Presidente.');
    }
    showModal.value = false;
    fetchAvisos();
  } catch (err: any) {
    avisar(err.response?.data?.message || 'Error al guardar el aviso.', 'error');
  } finally {
    loading.value = false;
  }
};

const handleGuardarBorrador = async () => {
  loading.value = true;
  try {
    await api.post('/api/avisos', {
      ...formAviso.value,
      guardar_como_borrador: true,
    });
    avisar('Borrador guardado.');
    showModal.value = false;
    fetchAvisos();
  } catch (err: any) {
    avisar(err.response?.data?.message || 'Error al guardar borrador.', 'error');
  } finally {
    loading.value = false;
  }
};

const getTipoLabel = (tipo: string) => {
  switch (tipo) {
    case 'convocatoria': return 'Convocatoria';
    case 'actividad': return 'Actividad';
    default: return 'Comunicado';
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

onMounted(fetchAvisos);
</script>



