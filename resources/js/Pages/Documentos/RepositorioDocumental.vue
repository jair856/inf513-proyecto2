<template>
  <div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
      <div>
        <h4 class="fw-bold text-navy mb-1"><i class="bi bi-folder2-open me-2"></i>Repositorio Documental Institucional</h4>
        <p class="text-muted small mb-0">Actas, resoluciones y reportes financieros oficiales organizados con etiquetas.</p>
      </div>

      <button
        v-if="!auth.isDocenteAfiliado"
        class="btn btn-primary btn-sm"
        @click="openUploadModal"
      >
        <i class="bi bi-cloud-arrow-up-fill me-1"></i>Publicar Documento
      </button>
    </div>

    <!-- Buscador y Filtros -->
    <div class="card shadow-sm border-0 rounded-3 mb-4">
      <div class="card-body p-3">
        <div class="row g-2">
          <div class="col-md-5">
            <div class="input-group input-group-sm">
              <span class="input-group-text"><i class="bi bi-search"></i></span>
              <input
                type="text"
                class="form-control"
                aria-label="Buscar documentos por palabra clave, título o etiqueta"
                placeholder="Buscar por palabra clave, título o etiqueta..."
                v-model="filtroQuery"
                @input="fetchDocumentos"
              />
            </div>
          </div>
          <div class="col-md-3">
            <div class="input-group input-group-sm">
              <span class="input-group-text bg-light text-muted border-end-0">
                <i class="bi bi-funnel"></i>
              </span>
              <select class="form-select form-select-sm border-start-0" aria-label="Filtrar por tipo de documento" v-model="filtroTipo" @change="fetchDocumentos">
                <option value="">Todos los Tipos</option>
                <option value="acta">Actas</option>
                <option value="resolucion">Resoluciones</option>
                <option value="balance">Reportes Financieros</option>
              </select>
            </div>
          </div>
          <div class="col-md-2">
            <input
              type="number"
              class="form-control form-control-sm text-center"
              aria-label="Filtrar por gestión"
              placeholder="Gestión"
              v-model="filtroGestion"
              @change="fetchDocumentos"
            />
          </div>
          <div class="col-md-2 text-end">
            <button class="btn btn-outline-secondary btn-sm w-100" @click="resetFiltros" title="Limpiar">
              <i class="bi bi-arrow-counterclockwise me-1"></i>Limpiar
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Alerta de Error de Carga -->
    <div v-if="errorDocs" class="alert alert-danger d-flex align-items-center justify-content-between p-3 rounded-3 mb-4">
      <div class="d-flex align-items-center gap-2">
        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
        <span>{{ errorDocs }}</span>
      </div>
      <button class="btn btn-outline-danger btn-sm" @click="fetchDocumentos">
        <i class="bi bi-arrow-clockwise me-1"></i>Reintentar
      </button>
    </div>

    <!-- Listado de Documentos -->
    <div class="card shadow-sm border-0 rounded-3">
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0 tabla-tarjetas">
            <thead class="table-light">
              <tr>
                <th class="ps-3">Tipo</th>
                <th>Título del Documento</th>
                <th>Fecha / Gestión</th>
                <th>Etiquetas</th>
                <th>Condición</th>
                <th class="text-center px-2" style="width: 120px; white-space: nowrap;">Acciones</th>
              </tr>
            </thead>
            <tbody>
              <!-- ESTADO DE CARGA -->
              <tr v-if="loadingDocs">
                <td colspan="6" class="text-center py-5">
                  <div class="spinner-border text-primary spinner-border-sm me-2" role="status"></div>
                  <span class="text-muted small">Cargando repositorio documental...</span>
                </td>
              </tr>

              <!-- DATOS -->
              <tr v-else-if="documentos.length > 0" v-for="doc in documentos" :key="doc.id">
                <td class="ps-3" data-label="Tipo">
                  <span class="badge" :class="tipoBadgeClass(doc.tipo)">
                    {{ tipoLabel(doc.tipo) }}
                  </span>
                </td>
                <td data-label="Título del Documento">
                  <div>
                  <div class="fw-semibold text-dark">{{ doc.titulo }}</div>
                  <small class="text-muted">Publicado por: {{ doc.autor?.name || 'Asociación' }}</small>
                  </div>
                </td>
                <td class="small" data-label="Fecha / Gestión"><div>{{ formatFecha(doc.fecha) }} <span class="badge bg-light text-dark border">{{ doc.gestion }}</span></div></td>
                <td data-label="Etiquetas">
                  <div>
                  <span v-if="parseEtiquetas(doc.etiquetas).length === 0" class="text-muted">-</span>
                  <span
                    v-for="etiqueta in parseEtiquetas(doc.etiquetas)"
                    :key="etiqueta"
                    class="badge bg-light text-secondary border me-1 small"
                  >
                    #{{ etiqueta }}
                  </span>
                  </div>
                </td>
                <td data-label="Condición">
                  <span v-if="doc.es_reservado" class="badge bg-danger">
                    <i class="bi bi-lock-fill me-1"></i>Reservado
                  </span>
                  <span v-else class="badge bg-success">
                    <i class="bi bi-globe me-1"></i>Público
                  </span>
                </td>
                <td class="text-center px-2 celda-acciones text-nowrap">
                  <div class="d-inline-flex flex-row flex-sm-column align-items-center justify-content-start justify-content-sm-center gap-2 gap-sm-2">
                    <button
                      type="button"
                      class="btn btn-outline-danger btn-sm px-3 py-1 d-inline-flex align-items-center justify-content-center rounded-2"
                      style="font-size: 0.81rem; min-height: 29px; min-width: 102px; width: 102px;"
                      @click="abrirDocumento(doc.id)"
                      title="Ver documento en PDF"
                    >
                      <i class="bi bi-file-earmark-pdf me-1"></i>Ver PDF
                    </button>

                    <!-- Botón Restringir Reservado (Solo Presidente) -->
                    <button
                      v-if="auth.isPresidente"
                      class="btn btn-sm px-3 py-1 d-inline-flex align-items-center justify-content-center rounded-2"
                      style="font-size: 0.81rem; min-height: 29px; min-width: 102px; width: 102px;"
                      :class="doc.es_reservado ? 'btn-outline-success' : 'btn-outline-danger'"
                      :title="doc.es_reservado ? 'Quitar condición de reservado' : 'Marcar como reservado'"
                      @click="openReservadoModal(doc)"
                    >
                      <i class="bi me-1" :class="doc.es_reservado ? 'bi-unlock' : 'bi-lock'"></i>
                      {{ doc.es_reservado ? 'Liberar' : 'Reservar' }}
                    </button>
                  </div>
                </td>
              </tr>

              <!-- ESTADO VACÍO -->
              <tr v-else>
                <td colspan="6" class="p-0 border-0">
                  <EstadoVacio
                    icono="bi-folder2-open"
                    titulo="Sin documentos encontrados"
                    mensaje="No se encontraron actas, resoluciones ni reportes financieros con los filtros ingresados."
                    :texto-boton="!auth.isDocenteAfiliado ? 'Publicar Documento' : ''"
                    icono-boton="bi-cloud-arrow-up"
                    @accion="openUploadModal"
                  />
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Modal Publicar Documento -->
    <div v-if="showUploadModal" class="modal-backdrop-custom">
      <div class="modal-dialog-custom shadow-lg">
        <div class="modal-header border-bottom pb-2 mb-3 d-flex justify-content-between align-items-center">
          <h5 class="modal-title fw-bold text-primary">Publicar Documento Institucional</h5>
          <button type="button" class="btn-close" aria-label="Cerrar" @click="showUploadModal = false"></button>
        </div>

        <form @submit.prevent="handleUpload">
          <div class="mb-3">
            <label for="repositorio-titulo" class="form-label small fw-semibold">Título del Documento *</label>
            <input id="repositorio-titulo" type="text" class="form-control form-control-sm" v-model="formDoc.titulo" required placeholder="Ej: Acta de Asamblea General 02/2026" />
          </div>

          <div class="mb-3">
            <span class="form-label small fw-semibold d-block mb-1">Tipo de Documento *</span>
            <div class="row g-1 g-sm-2" role="group" aria-label="Tipo de Documento">
              <div v-if="auth.isSecretarioGeneral || auth.isPresidente" :class="auth.isPresidente ? 'col-4' : 'col-6'">
                <button
                  type="button"
                  class="btn w-100 h-100 py-1.5 px-1 d-flex flex-column align-items-center justify-content-center text-center"
                  style="font-size: 0.74rem; min-height: 48px;"
                  :class="formDoc.tipo === 'acta' ? 'btn-primary' : 'btn-outline-secondary'"
                  @click="formDoc.tipo = 'acta'"
                >
                  <i class="bi bi-file-earmark-text mb-0.5" aria-hidden="true"></i>
                  <span>Acta</span>
                </button>
              </div>
              <div v-if="auth.isSecretarioGeneral || auth.isPresidente" :class="auth.isPresidente ? 'col-4' : 'col-6'">
                <button
                  type="button"
                  class="btn w-100 h-100 py-1.5 px-1 d-flex flex-column align-items-center justify-content-center text-center"
                  style="font-size: 0.74rem; min-height: 48px;"
                  :class="formDoc.tipo === 'resolucion' ? 'btn-primary' : 'btn-outline-secondary'"
                  @click="formDoc.tipo = 'resolucion'"
                >
                  <i class="bi bi-file-earmark-check mb-0.5" aria-hidden="true"></i>
                  <span>Resolución</span>
                </button>
              </div>
              <div v-if="auth.isSecretarioHacienda || auth.isPresidente" :class="auth.isPresidente ? 'col-4' : 'col-12'">
                <button
                  type="button"
                  class="btn w-100 h-100 py-1.5 px-1 d-flex flex-column align-items-center justify-content-center text-center"
                  style="font-size: 0.74rem; min-height: 48px;"
                  :class="formDoc.tipo === 'balance' ? 'btn-primary' : 'btn-outline-secondary'"
                  @click="formDoc.tipo = 'balance'"
                >
                  <i class="bi bi-file-earmark-bar-graph mb-0.5" aria-hidden="true"></i>
                  <span style="line-height: 1.15;">
                    <span>Reporte</span><br class="d-inline d-sm-none" /><span class="d-none d-sm-inline">&nbsp;</span><span>Financiero</span>
                  </span>
                </button>
              </div>
            </div>
          </div>

          <div class="row g-2 mb-3">
            <div class="col-md-6">
              <label for="repositorio-gestion" class="form-label small fw-semibold">Gestión *</label>
              <input id="repositorio-gestion" type="number" class="form-control form-control-sm text-center" placeholder="Gestión (ej: 2026)" v-model="formDoc.gestion" required />
            </div>
            <div class="col-md-6">
              <label for="repositorio-fecha" class="form-label small fw-semibold">Fecha del Documento *</label>
              <input id="repositorio-fecha" type="date" class="form-control form-control-sm" v-model="formDoc.fecha" required :min="FECHA_MINIMA" :max="hoyLocal()" @click="abrirSelectorFecha" />
            </div>
          </div>

          <div class="mb-3">
            <label for="repositorio-etiquetas" class="form-label small fw-semibold">Etiquetas (separadas por comas)</label>
            <input id="repositorio-etiquetas" type="text" class="form-control form-control-sm" v-model="formDoc.etiquetas" placeholder="Ej: asamblea, elecciones, estatuto" />
          </div>

          <div class="mb-3">
            <label for="repositorio-archivo" class="form-label small fw-semibold">Archivo en Formato PDF *</label>
            <input id="repositorio-archivo" type="file" class="form-control form-control-sm" @change="onDocFileChange" accept=".pdf" required />
          </div>

          <div v-if="modalUploadError" class="alert alert-danger py-2 mb-3" role="alert">
            <i class="bi bi-exclamation-circle me-1" aria-hidden="true"></i>{{ modalUploadError }}
          </div>

          <div class="d-flex justify-content-end gap-2 mt-4">
            <button type="button" class="btn btn-secondary btn-sm" @click="showUploadModal = false">Cancelar</button>
            <button type="submit" class="btn btn-primary btn-sm" :disabled="loadingUpload">
              <span v-if="loadingUpload" class="spinner-border spinner-border-sm me-1"></span>
              Confirmar y Publicar
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Modal Condición Reservado -->
    <div v-if="showReservadoModal" class="modal-backdrop-custom">
      <div class="modal-dialog-custom shadow-lg">
        <div class="modal-header border-bottom pb-2 mb-3 d-flex justify-content-between align-items-center">
          <h5 class="modal-title fw-bold text-danger"><i class="bi bi-shield-lock me-2"></i>Condición de Documento Reservado</h5>
          <button type="button" class="btn-close" aria-label="Cerrar" @click="showReservadoModal = false"></button>
        </div>

        <div class="mb-3">
          <p class="small text-muted mb-2">Documento: <strong>{{ docSeleccionado?.titulo }}</strong></p>

          <div class="form-check form-switch mb-3">
            <input class="form-check-input" type="checkbox" id="checkReservado" v-model="esReservadoInput" />
            <label class="form-check-label fw-semibold small" for="checkReservado">
              Marcar como Documento Reservado (No visible para Docentes Afiliados)
            </label>
          </div>

          <div v-if="esReservadoInput" class="p-3 bg-light rounded-3 mb-2" role="group" aria-labelledby="repositorio-cargos-habilitados-label">
            <span id="repositorio-cargos-habilitados-label" class="form-label small fw-semibold d-block mb-1">Cargos expresamente habilitados para consultar:</span>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" value="secretario_general" v-model="cargosHabilitadosInput" id="cGeneral" />
              <label class="form-check-label small" for="cGeneral">Secretario/a General</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" value="secretario_hacienda" v-model="cargosHabilitadosInput" id="cHacienda" />
              <label class="form-check-label small" for="cHacienda">Secretario/a de Hacienda</label>
            </div>
            <small class="text-muted d-block mt-2">Presidente siempre tiene acceso a todos los documentos reservados.</small>
          </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4">
          <button type="button" class="btn btn-secondary btn-sm" @click="showReservadoModal = false">Cancelar</button>
          <button type="button" class="btn btn-primary btn-sm" @click="handleGuardarReservado" :disabled="loadingReservado">
            <span v-if="loadingReservado" class="spinner-border spinner-border-sm me-1"></span>
            Guardar Condición
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { useAuthStore, api } from '@/stores/auth';
import { avisar } from '@/composables/useAviso';
import { abrirArchivo } from '@/composables/useArchivo';
import { FECHA_MINIMA, abrirSelectorFecha, formatFecha, hoyLocal } from '@/composables/useFechas';
import EstadoVacio from '@/components/EstadoVacio.vue';

const auth = useAuthStore();
const documentos = ref<any[]>([]);
const loadingDocs = ref(true);
const errorDocs = ref('');

const filtroQuery = ref('');
const filtroTipo = ref('');
const filtroGestion = ref('');

const showUploadModal = ref(false);
const showReservadoModal = ref(false);
const docSeleccionado = ref<any>(null);
const esReservadoInput = ref(false);
const cargosHabilitadosInput = ref<string[]>([]);

const loadingUpload = ref(false);
const loadingReservado = ref(false);
const modalUploadError = ref('');

const abrirDocumento = (id: number) => {
  abrirArchivo(`/api/documentos/${id}/archivo`);
};

const formDoc = ref({
  titulo: '',
  tipo: 'acta',
  fecha: hoyLocal(),
  gestion: new Date().getFullYear(),
  etiquetas: '',
});
const docFile = ref<File | null>(null);

const tipoBadgeClass = (tipo: string) => {
  switch (tipo) {
    case 'acta': return 'bg-primary';
    case 'resolucion': return 'bg-dark';
    case 'balance': return 'bg-success';
    default: return 'bg-secondary';
  }
};

const tipoLabel = (tipo: string) => {
  switch (tipo) {
    case 'acta': return 'Acta';
    case 'resolucion': return 'Resolución';
    case 'balance': return 'Reporte Financiero';
    default: return tipo;
  }
};

const parseEtiquetas = (etiquetas?: string) => {
  if (!etiquetas) return [];
  return etiquetas.split(',').map(e => e.trim()).filter(e => e.length > 0);
};

const fetchDocumentos = async () => {
  loadingDocs.value = true;
  errorDocs.value = '';
  try {
    const res = await api.get('/api/documentos', {
      params: {
        q: filtroQuery.value || undefined,
        tipo: filtroTipo.value || undefined,
        gestion: filtroGestion.value || undefined,
      },
    });
    documentos.value = res.data;
  } catch (err: any) {
    console.error(err);
    errorDocs.value = err.response?.data?.message || 'Error al conectar para obtener los documentos.';
  } finally {
    loadingDocs.value = false;
  }
};

const resetFiltros = () => {
  filtroQuery.value = '';
  filtroTipo.value = '';
  filtroGestion.value = '';
  fetchDocumentos();
};

const openUploadModal = () => {
  modalUploadError.value = '';
  formDoc.value = {
    titulo: '',
    tipo: auth.isSecretarioHacienda ? 'balance' : 'acta',
    fecha: hoyLocal(),
    gestion: new Date().getFullYear(),
    etiquetas: '',
  };
  docFile.value = null;
  showUploadModal.value = true;
};

const onDocFileChange = (e: any) => {
  if (e.target.files && e.target.files[0]) {
    docFile.value = e.target.files[0];
  }
};

const handleUpload = async () => {
  modalUploadError.value = '';
  if (!docFile.value) {
    modalUploadError.value = 'Debe seleccionar un archivo PDF.';
    return;
  }

  const formData = new FormData();
  formData.append('titulo', formDoc.value.titulo);
  formData.append('tipo', formDoc.value.tipo);
  formData.append('fecha', formDoc.value.fecha);
  formData.append('gestion', String(formDoc.value.gestion));
  formData.append('etiquetas', formDoc.value.etiquetas);
  formData.append('archivo', docFile.value);

  loadingUpload.value = true;
  try {
    await api.post('/api/documentos', formData, {
      headers: { 'Content-Type': 'multipart/form-data' },
    });
    avisar('Documento publicado con éxito.');
    showUploadModal.value = false;
    fetchDocumentos();
  } catch (err: any) {
    avisar(err.response?.data?.message || 'Error al publicar el documento.', 'error');
  } finally {
    loadingUpload.value = false;
  }
};

const openReservadoModal = (doc: any) => {
  docSeleccionado.value = doc;
  esReservadoInput.value = !doc.es_reservado;
  cargosHabilitadosInput.value = doc.cargos_habilitados || ['secretario_general', 'secretario_hacienda'];
  showReservadoModal.value = true;
};

const handleGuardarReservado = async () => {
  if (!docSeleccionado.value) return;
  loadingReservado.value = true;
  try {
    await api.post(`/api/documentos/${docSeleccionado.value.id}/toggle-reservado`, {
      es_reservado: esReservadoInput.value,
      cargos_habilitados: cargosHabilitadosInput.value,
    });
    showReservadoModal.value = false;
    fetchDocumentos();
  } catch (err: any) {
    avisar(err.response?.data?.message || 'Error al actualizar condición.', 'error');
  } finally {
    loadingReservado.value = false;
  }
};

onMounted(fetchDocumentos);
</script>



