<template>
  <div>
    <!-- Encabezado de Página -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
      <div>
        <h4 class="fw-bold text-navy mb-1">
          <i class="bi bi-hdd-network-fill me-2 text-primary"></i>Copias de Seguridad (Backups)
        </h4>
        <p class="text-muted small mb-0">Gestión de respaldos manuales del sistema y de la base de datos.</p>
      </div>
      <div>
        <button class="btn btn-navy shadow-sm d-flex align-items-center gap-2" @click="showModal = true">
          <i class="bi bi-cloud-arrow-down-fill"></i>
          <span>Generar Copia Manual</span>
        </button>
      </div>
    </div>

    <!-- Tarjetas de Métricas Ejecutivas -->
    <div class="row g-3 mb-4">
      <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white">
          <div class="d-flex align-items-center gap-3">
            <div class="stat-icon-box bg-blue-subtle text-primary">
              <i class="bi bi-database-check fs-4"></i>
            </div>
            <div>
              <div class="text-muted fw-semibold">TOTAL DE RESPALDOS</div>
              <div class="fs-4 fw-bold text-navy">{{ backups.length }}</div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white">
          <div class="d-flex align-items-center gap-3">
            <div class="stat-icon-box bg-success-subtle text-success">
              <i class="bi bi-hdd-stack-fill fs-4"></i>
            </div>
            <div>
              <div class="text-muted fw-semibold">ESTADO DE LA BASE DE DATOS</div>
              <div class="fs-6 fw-bold text-success d-flex align-items-center gap-1">
                <i class="bi bi-circle-fill" style="font-size: 8px;"></i> PostgreSQL (Activo)
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white">
          <div class="d-flex align-items-center gap-3">
            <div class="stat-icon-box bg-warning-subtle text-warning-emphasis">
              <i class="bi bi-clock-history fs-4"></i>
            </div>
            <div>
              <div class="text-muted fw-semibold">ÚLTIMO RESPALDO</div>
              <div class="fw-bold text-navy">
                {{ backups.length > 0 ? formatDate(backups[0].created_at) : 'Sin respaldos previos' }}
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Historial de Copias de Seguridad (SEG-D2) -->
    <div class="card shadow-sm border-0 rounded-3 bg-white overflow-hidden">
      <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
        <h6 class="fw-bold text-navy mb-0">
          <i class="bi bi-journal-text me-2 text-secondary"></i>Historial de Copias Realizadas
        </h6>
        <span class="badge bg-light text-secondary border small fw-normal">Formato .ZIP / SQL</span>
      </div>

      <!-- Alerta de Error de Carga -->
      <div v-if="errorBackups" class="alert alert-danger d-flex align-items-center justify-content-between p-3 rounded-3 mb-4">
        <div class="d-flex align-items-center gap-2">
          <i class="bi bi-exclamation-triangle-fill fs-5"></i>
          <span>{{ errorBackups }}</span>
        </div>
        <button class="btn btn-outline-danger btn-sm" @click="cargarBackups">
          <i class="bi bi-arrow-clockwise me-1"></i>Reintentar
        </button>
      </div>

      <div v-if="errorDescarga" class="alert alert-danger py-2 small mb-3" role="alert">
        {{ errorDescarga }}
      </div>

      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0 tabla-tarjetas">
            <thead class="table-light text-secondary text-uppercase">
              <tr>
                <th class="ps-4 py-3">Fecha y Hora</th>
                <th>Tipo</th>
                <th>Alcance / Período</th>
                <th>Nombre del Archivo</th>
                <th>Tamaño</th>
                <th>Estado</th>
                <th>Responsable</th>
                <th class="text-end pe-4">Acción</th>
              </tr>
            </thead>
            <tbody>
              <!-- ESTADO DE CARGA -->
              <tr v-if="loadingBackups">
                <td colspan="8" class="text-center py-5">
                  <div class="spinner-border text-primary spinner-border-sm me-2" role="status"></div>
                  <span class="text-muted">Cargando registros de copias de seguridad...</span>
                </td>
              </tr>

              <!-- DATOS -->
              <tr v-else-if="backups.length > 0" v-for="b in backups" :key="b.id">
                <td class="ps-4 fw-medium text-dark" data-label="Fecha y Hora">{{ formatDate(b.created_at) }}</td>
                <td data-label="Tipo">
                  <span
                    class="badge rounded-pill fw-medium px-2 py-1 badge-text"
                    :class="b.tipo === 'manual' ? 'bg-primary-subtle text-primary border border-primary-subtle' : 'bg-info-subtle text-info border border-info-subtle'"
                  >
                    {{ b.tipo === 'manual' ? 'Manual' : 'Automática' }}
                  </span>
                </td>
                <td class="text-capitalize fw-semibold text-secondary" data-label="Alcance / Período">{{ b.alcance }}</td>
                <td class="font-monospace text-muted" data-label="Nombre del Archivo"><span>{{ b.nombre_archivo }}</span></td>
                <td class="fw-semibold" data-label="Tamaño">{{ formatBytes(b.tamano_bytes) }}</td>
                <td data-label="Estado">
                  <span
                    class="badge rounded-pill fw-medium px-2 py-1 badge-text"
                    :class="b.estado === 'exitoso' ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle'"
                  >
                    {{ b.estado === 'exitoso' ? 'Exitoso' : 'Fallido' }}
                  </span>
                </td>
                <td class="text-muted" data-label="Responsable">{{ b.responsable?.name || 'Sistema (Automático)' }}</td>
                <td class="text-end pe-4 celda-acciones">
                  <button
                    v-if="b.estado === 'exitoso'"
                    type="button"
                    :disabled="descargandoBackupId === b.id"
                    class="btn btn-sm btn-outline-primary rounded-pill px-3"
                    @click="descargarBackup(b)"
                    title="Descargar archivo .zip"
                  >
                    <span v-if="descargandoBackupId === b.id" class="spinner-border spinner-border-sm me-1"></span>
                    <i v-else class="bi bi-download me-1"></i>{{ descargandoBackupId === b.id ? 'Descargando…' : 'Descargar' }}
                  </button>
                  <span v-else class="text-danger" :title="b.error_mensaje">Error</span>
                </td>
              </tr>

              <!-- ESTADO VACÍO -->
              <tr v-else>
                <td colspan="8" class="text-center py-5 text-muted">
                  <i class="bi bi-inbox fs-2 d-block mb-2 text-secondary opacity-50"></i>
                  No hay copias de seguridad registradas todavía. Puedes generar una con el botón superior.
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Modal Generar Respaldo Manual -->
    <div v-if="showModal" class="modal-backdrop-custom">
      <div class="modal-dialog-custom shadow-lg">
        <div class="modal-header border-bottom pb-2 mb-3 d-flex justify-content-between align-items-center">
          <h5 class="modal-title fw-bold text-navy">
            <i class="bi bi-cloud-arrow-down-fill text-primary me-2"></i>Generar Copia de Seguridad
          </h5>
          <button type="button" class="btn-close" aria-label="Cerrar" @click="showModal = false"></button>
        </div>

        <div v-if="errorMsg" class="alert alert-danger py-2 small mb-3">
          {{ errorMsg }}
        </div>

        <form @submit.prevent="handleGenerar">
          <div class="mb-3">
            <label class="form-label fw-semibold text-secondary" for="backup-alcance">Alcance o Periodicidad del Respaldo:</label>
            <select id="backup-alcance" class="form-select bg-light" v-model="formBackup.alcance" required>
              <option value="diario">Diario (Día en curso)</option>
              <option value="mensual">Mensual</option>
              <option value="semestral">Semestral</option>
              <option value="anual">Anual</option>
              <option value="gestion">Por Gestión Completa (Mandato de la directiva)</option>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold text-danger" for="backup-ci">
              <i class="bi bi-shield-lock me-1"></i>Confirmar CI de Presidente:
            </label>
            <input
              type="password"
              id="backup-ci"
              class="form-control bg-light"
              v-model="formBackup.password"
              required
              placeholder="Ingresa tu CI para autorizar"
            />
            <div class="form-text text-muted small">
              Por norma de seguridad, la descarga o volcado de base de datos requiere tu CI de autenticación.
            </div>
          </div>

          <div class="d-flex justify-content-end gap-2 mt-4 pt-2 border-top">
            <button type="button" class="btn btn-light btn-sm" @click="showModal = false">Cancelar</button>
            <button type="submit" class="btn btn-navy btn-sm" :disabled="loading">
              <span v-if="loading" class="spinner-border spinner-border-sm me-1"></span>
              Generar y Descargar Respaldo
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

const backups = ref<any[]>([]);
const loadingBackups = ref(true);
const errorBackups = ref('');
const showModal = ref(false);
const loading = ref(false);
const errorMsg = ref('');
const errorDescarga = ref('');
const descargandoBackupId = ref<number | null>(null);

const formBackup = ref({
  alcance: 'mensual',
  password: '',
});

const cargarBackups = async () => {
  loadingBackups.value = true;
  errorBackups.value = '';
  try {
    const res = await api.get('/api/backups');
    backups.value = res.data;
  } catch (err: any) {
    console.error('Error al cargar backups:', err);
    errorBackups.value = err.response?.data?.message || 'Error al conectar para obtener las copias de seguridad.';
  } finally {
    loadingBackups.value = false;
  }
};

const handleGenerar = async () => {
  errorMsg.value = '';
  loading.value = true;
  try {
    const res = await api.post('/api/backups/generar-manual', formBackup.value);
    showModal.value = false;
    formBackup.value.password = '';
    await cargarBackups();
    alert(`Copia generada exitosamente: ${res.data.backup.nombre_archivo}`);
  } catch (err: any) {
    errorMsg.value = err.response?.data?.message || 'Error al generar la copia de seguridad.';
  } finally {
    loading.value = false;
  }
};

const mensajeErrorDescarga = async (error: any): Promise<string> => {
  let message = error.response?.data?.message;

  if (error.response?.data instanceof Blob) {
    try {
      const body = JSON.parse(await error.response.data.text());
      message = body.message;
    } catch {
      // Usar el mensaje genérico en español si la respuesta no es JSON.
    }
  }

  if (error.response?.status === 401) {
    return 'Tu sesión ya no está activa. Inicia sesión nuevamente.';
  }

  return message || 'No se pudo descargar la copia de seguridad. Intenta nuevamente.';
};

const descargarBackup = async (backup: any): Promise<void> => {
  errorDescarga.value = '';
  descargandoBackupId.value = backup.id;

  try {
    const response = await api.get(`/api/backups/${backup.id}/descargar`, {
      responseType: 'blob',
    });
    const objectUrl = URL.createObjectURL(response.data);
    const link = document.createElement('a');
    link.href = objectUrl;
    link.download = backup.nombre_archivo;
    document.body.appendChild(link);
    link.click();
    link.remove();
    window.setTimeout(() => URL.revokeObjectURL(objectUrl), 1000);
  } catch (error: any) {
    errorDescarga.value = await mensajeErrorDescarga(error);
  } finally {
    descargandoBackupId.value = null;
  }
};

const formatDate = (dateStr: string) => {
  if (!dateStr) return '';
  const d = new Date(dateStr);
  return d.toLocaleString('es-BO', {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  });
};

const formatBytes = (bytes: number) => {
  if (!bytes) return '0 B';
  const k = 1024;
  const sizes = ['B', 'KB', 'MB', 'GB'];
  const i = Math.floor(Math.log(bytes) / Math.log(k));
  return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
};

onMounted(() => {
  cargarBackups();
});
</script>

<style scoped>
.text-navy {
  color: #0f1e36 !important;
}

.bg-navy {
  background-color: #0f1e36 !important;
}

.btn-navy {
  background-color: #0f1e36;
  color: #ffffff;
  border: none;
  transition: all 0.2s ease;
}

.btn-navy:hover:not(:disabled) {
  background-color: #1e3a5f;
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
