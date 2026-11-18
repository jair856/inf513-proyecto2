<template>
  <div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
      <div>
        <h4 class="fw-bold text-navy mb-1"><i class="bi bi-wallet2 me-2"></i>Consulta de Mis Aportes</h4>
        <p class="text-muted small mb-0">Detalle mensual de descuentos realizados por la planilla DAF (HU-17, CU-10).</p>
      </div>

      <div class="d-flex align-items-center gap-2">
        <label class="small text-secondary fw-semibold">Gestión:</label>
        <select class="form-select form-select-sm" style="width: 100px;" v-model="gestionSeleccionada" @change="fetchMisAportes">
          <option :value="2026">2026</option>
          <option :value="2025">2025</option>
          <option :value="2024">2024</option>
        </select>
      </div>
    </div>

    <!-- Resumen del Afiliado -->
    <div class="row g-3 mb-4">
      <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white">
          <small class="text-muted fw-semibold">Docente Titular:</small>
          <div class="fs-5 fw-bold text-navy">{{ reporteData.docente?.nombres }} {{ reporteData.docente?.apellidos }}</div>
          <small class="text-muted">Código: {{ reporteData.docente?.codigo_docente }}</small>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white">
          <small class="text-muted fw-semibold">Carrera / Área:</small>
          <div class="fs-5 fw-bold text-dark">{{ reporteData.docente?.carrera }}</div>
          <small class="text-muted">Facultad Integral del Chaco</small>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-navy text-white">
          <small class="text-gold-light fw-semibold">Total Aportado en la Gestión:</small>
          <div class="fs-4 fw-bold text-gold">Bs {{ Number(reporteData.total_aportado || 0).toFixed(2) }}</div>
          <small class="text-white-50">Cuota fija: 100 Bs/mes</small>
        </div>
      </div>
    </div>

    <!-- Alerta de Error de Carga -->
    <div v-if="errorAportes" class="alert alert-danger d-flex align-items-center justify-content-between p-3 rounded-3 mb-4">
      <div class="d-flex align-items-center gap-2">
        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
        <span>{{ errorAportes }}</span>
      </div>
      <button class="btn btn-outline-danger btn-sm" @click="fetchMisAportes">
        <i class="bi bi-arrow-clockwise me-1"></i>Reintentar
      </button>
    </div>

    <!-- Tabla Mensual de Aportes -->
    <div class="card shadow-sm border-0 rounded-3">
      <div class="card-header bg-white py-3 border-bottom">
        <h6 class="fw-bold text-secondary mb-0">Detalle Mes a Mes - Gestión {{ gestionSeleccionada }}</h6>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0 tabla-tarjetas">
            <thead class="table-light">
              <tr>
                <th class="ps-3">Mes</th>
                <th>Monto Descontado</th>
                <th>Estado del Aporte</th>
                <th>Fecha de Conciliación</th>
                <th class="text-end pe-3">Reclamo</th>
              </tr>
            </thead>
            <tbody>
              <!-- ESTADO DE CARGA -->
              <tr v-if="loadingAportes">
                <td colspan="5" class="text-center py-5">
                  <div class="spinner-border text-primary spinner-border-sm me-2" role="status"></div>
                  <span class="text-muted small">Consultando historial de aportes...</span>
                </td>
              </tr>

              <!-- DATOS -->
              <tr v-else-if="reporteData.meses && reporteData.meses.length > 0" v-for="m in reporteData.meses" :key="m.mes">
                <td class="ps-3 fw-semibold" data-label="Mes">{{ m.nombre_mes }}</td>
                <td class="fw-bold" :class="m.monto > 0 ? 'text-success' : 'text-muted'" data-label="Monto Descontado">
                  Bs {{ Number(m.monto).toFixed(2) }}
                </td>
                <td data-label="Estado del Aporte">
                  <span class="badge" :class="estadoBadge(m.estado)">
                    {{ estadoTexto(m.estado) }}
                  </span>
                </td>
                <td class="small text-muted" data-label="Fecha de Conciliación">{{ m.fecha_digitacion ? formatDate(m.fecha_digitacion) : '-' }}</td>
                <td class="text-end pe-3 celda-acciones">
                  <router-link
                    v-if="m.estado !== 'conciliado'"
                    :to="`/mis-tramites?nuevo_reclamo=1&mes=${m.mes}`"
                    class="btn btn-outline-warning btn-sm px-2 text-dark"
                    title="Registrar reclamo ante la DAF por omisión"
                  >
                    <i class="bi bi-exclamation-diamond me-1"></i>Reclamar
                  </router-link>
                  <span v-else class="text-success small"><i class="bi bi-check-all me-1"></i>Al día</span>
                </td>
              </tr>

              <!-- ESTADO VACÍO -->
              <tr v-else>
                <td colspan="5" class="text-center py-4 text-muted small">
                  No se registraron datos de aportes para esta gestión.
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
import { ref, onMounted } from 'vue';
import { api } from '@/stores/auth';

const gestionSeleccionada = ref(new Date().getFullYear());
const reporteData = ref<any>({});
const loadingAportes = ref(true);
const errorAportes = ref('');

const fetchMisAportes = async () => {
  loadingAportes.value = true;
  errorAportes.value = '';
  try {
    const res = await api.get('/api/finanzas/mis-aportes', {
      params: { gestion: gestionSeleccionada.value },
    });
    reporteData.value = res.data;
  } catch (err: any) {
    console.error(err);
    errorAportes.value = err.response?.data?.message || 'Error al conectar para consultar los aportes.';
  } finally {
    loadingAportes.value = false;
  }
};

const estadoBadge = (estado: string) => {
  switch (estado) {
    case 'conciliado': return 'bg-success text-white';
    case 'pendiente': return 'bg-warning text-dark';
    default: return 'bg-light text-muted border';
  }
};

const estadoTexto = (estado: string) => {
  switch (estado) {
    case 'conciliado': return 'Conciliado en Planilla DAF';
    case 'pendiente': return 'Pendiente de Cierre';
    default: return 'No registrado en Planilla';
  }
};

const formatDate = (dateStr: string) => {
  if (!dateStr) return '';
  const d = new Date(dateStr);
  return d.toLocaleDateString('es-BO');
};

onMounted(fetchMisAportes);
</script>

<style scoped>
.bg-navy {
  background-color: #1e3a5f !important;
}
.text-gold {
  color: #c9a84c !important;
}
.text-gold-light {
  color: #f0c75e !important;
}
</style>

