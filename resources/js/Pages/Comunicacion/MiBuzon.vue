<template>
  <div class="container-fluid buzon-page">
    <div class="mb-4">
      <h4 class="fw-bold text-navy mb-1"><i class="bi bi-chat-square-text me-2" aria-hidden="true"></i>Mi Buzón</h4>
      <p class="text-muted mb-0">Envíe sugerencias, reclamos o felicitaciones. Su mensaje lo verán el Presidente y las Secretarías, con su nombre.</p>
    </div>

    <div v-if="mensajeExito" class="alert alert-success" role="status" aria-live="polite">
      <i class="bi bi-check-circle-fill me-2" aria-hidden="true"></i>{{ mensajeExito }}
    </div>

    <section aria-labelledby="mis-mensajes-titulo">
      <div class="d-flex justify-content-end mb-3">
        <button type="button" class="btn btn-primary" @click="abrirModal">
          <i class="bi bi-plus-lg me-2" aria-hidden="true"></i>Nuevo mensaje
        </button>
      </div>
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h5 id="mis-mensajes-titulo" class="fw-bold text-navy mb-0">Mis mensajes</h5>
        <span class="badge bg-light text-secondary border">{{ mensajes.length }} mensajes</span>
      </div>

      <div v-if="errorCarga" class="alert alert-danger d-flex align-items-center justify-content-between gap-3" role="alert">
        <span><i class="bi bi-exclamation-triangle-fill me-2" aria-hidden="true"></i>{{ errorCarga }}</span>
        <button type="button" class="btn btn-outline-danger" @click="cargarMensajes">Reintentar</button>
      </div>

      <div v-if="cargando" class="card border-0 shadow-sm p-4 text-center text-muted" role="status">
        <span class="spinner-border text-primary mx-auto mb-2" aria-hidden="true"></span>
        Cargando sus mensajes…
      </div>
      <div v-else-if="!mensajes.length && !errorCarga" class="card border-0 shadow-sm rounded-3">
        <EstadoVacio
          icono="bi-chat-left-dots"
          titulo="Sin mensajes enviados"
          mensaje="Todavía no ha enviado sugerencias, reclamos ni consultas a la directiva."
          texto-boton="Escribir nuevo mensaje"
          icono-boton="bi-pencil-square"
          @accion="abrirModal"
        />
      </div>
      <div v-else class="d-grid gap-3">
        <article v-for="mensaje in mensajes" :key="mensaje.id" class="card border-0 shadow-sm rounded-3">
          <div class="card-body p-3 p-md-4">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
              <span class="badge bg-light text-dark border">{{ tipoLabel(mensaje.tipo) }}</span>
              <span class="badge status-badge" :class="estadoBadgeClass(mensaje.estado)">{{ estadoLabel(mensaje.estado) }}</span>
              <time class="small text-muted ms-md-auto">{{ formatDate(mensaje.created_at) }}</time>
            </div>
            <h6 class="fw-bold text-navy">{{ mensaje.asunto }}</h6>
            <p class="text-break message-copy mb-0">{{ mensaje.mensaje }}</p>

            <div v-if="mensaje.respuesta || mensaje.fecha_estimada || mensaje.fecha_respuesta" class="mt-3 pt-3 border-top">
              <h6 class="fw-semibold text-secondary mb-2">Respuesta de la directiva</h6>
              <p v-if="mensaje.respuesta" class="text-break message-copy mb-2">{{ mensaje.respuesta }}</p>
              <p v-if="mensaje.fecha_estimada" class="small text-muted mb-1">Fecha estimada: {{ formatDate(mensaje.fecha_estimada) }}</p>
              <p v-if="mensaje.fecha_respuesta" class="small text-muted mb-0">Respondido el: {{ formatDate(mensaje.fecha_respuesta) }}</p>
            </div>
          </div>
        </article>
      </div>
    </section>

    <div v-if="mostrarModal" class="modal-backdrop-custom buzon-modal">
      <div class="modal-dialog-custom shadow-lg">
        <div class="modal-header border-bottom pb-2 mb-3 d-flex justify-content-between align-items-center">
          <h5 class="modal-title fw-bold text-primary">Nuevo mensaje</h5>
          <button type="button" class="btn-close" aria-label="Cerrar" @click="cerrarModal"></button>
        </div>

        <form @submit.prevent="enviarMensaje">
          <div class="mb-3">
            <span class="form-label fw-semibold d-block mb-1">Tipo de mensaje</span>
            <div class="row g-1 g-sm-2" role="group" aria-label="Tipo de mensaje">
              <div class="col-4">
                <button
                  type="button"
                  class="btn w-100 py-1.5 px-1 text-center"
                  style="font-size: 0.8rem; min-height: 34px;"
                  :class="formulario.tipo === 'sugerencia' ? 'btn-primary' : 'btn-outline-secondary'"
                  @click="formulario.tipo = 'sugerencia'"
                >
                  Sugerencia
                </button>
              </div>
              <div class="col-4">
                <button
                  type="button"
                  class="btn w-100 py-1.5 px-1 text-center"
                  style="font-size: 0.8rem; min-height: 34px;"
                  :class="formulario.tipo === 'reclamo' ? 'btn-primary' : 'btn-outline-secondary'"
                  @click="formulario.tipo = 'reclamo'"
                >
                  Reclamo
                </button>
              </div>
              <div class="col-4">
                <button
                  type="button"
                  class="btn w-100 py-1.5 px-1 text-center"
                  style="font-size: 0.8rem; min-height: 34px;"
                  :class="formulario.tipo === 'felicitacion' ? 'btn-primary' : 'btn-outline-secondary'"
                  @click="formulario.tipo = 'felicitacion'"
                >
                  Felicitación
                </button>
              </div>
            </div>
          </div>

          <div class="mb-3">
            <label for="buzon-asunto" class="form-label fw-semibold">Asunto</label>
            <input id="buzon-asunto" v-model="formulario.asunto" class="form-control" type="text" maxlength="150" required />
          </div>

          <div class="mb-3">
            <label for="buzon-mensaje" class="form-label fw-semibold">Mensaje</label>
            <textarea id="buzon-mensaje" v-model="formulario.mensaje" class="form-control" rows="5" minlength="10" maxlength="2000" required></textarea>
            <div class="form-text">Mínimo 10 y máximo 2000 caracteres.</div>
          </div>

          <div v-if="errorEnvio" class="alert alert-danger mb-3" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2" aria-hidden="true"></i>{{ errorEnvio }}
            <ul v-if="erroresValidacion.length" class="mb-0 mt-2">
              <li v-for="(error, index) in erroresValidacion" :key="index">{{ error }}</li>
            </ul>
          </div>

          <div class="d-flex justify-content-end flex-wrap gap-2 mt-4 pt-3 border-top">
            <button type="button" class="btn btn-secondary" @click="cerrarModal">Cancelar</button>
            <button type="submit" class="btn btn-primary" :disabled="enviando">
              <span v-if="enviando" class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>
              <i v-else class="bi bi-send me-2" aria-hidden="true"></i>
              {{ enviando ? 'Enviando mensaje…' : 'Enviar mensaje' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed, onMounted, reactive, shallowRef } from 'vue';
import { api } from '@/stores/auth';
import EstadoVacio from '@/components/EstadoVacio.vue';

interface MensajeBuzon {
  id: number;
  tipo: string;
  asunto: string;
  mensaje: string;
  estado: string;
  respuesta: string | null;
  fecha_estimada: string | null;
  fecha_respuesta: string | null;
  created_at: string;
}

const mensajes = shallowRef<MensajeBuzon[]>([]);
const cargando = shallowRef(true);
const enviando = shallowRef(false);
const errorCarga = shallowRef('');
const errorEnvio = shallowRef('');
const mensajeExito = shallowRef('');
const erroresServidor = shallowRef<Record<string, string[]>>({});
const mostrarModal = shallowRef(false);
const formulario = reactive({ tipo: 'sugerencia', asunto: '', mensaje: '' });
const erroresValidacion = computed(() => Object.values(erroresServidor.value).flat());

const tipoLabel = (tipo: string): string => ({
  sugerencia: 'Sugerencia',
  reclamo: 'Reclamo',
  felicitacion: 'Felicitación',
}[tipo] || tipo);

const estadoLabel = (estado: string): string => ({
  pendiente: 'Pendiente',
  en_proceso: 'En proceso',
  resuelto: 'Resuelto',
}[estado] || estado);

const estadoBadgeClass = (estado: string): string => ({
  pendiente: 'bg-warning text-dark',
  en_proceso: 'bg-info text-dark',
  resuelto: 'bg-success text-white',
}[estado] || 'bg-secondary text-white');

const formatDate = (value: string | null): string => {
  if (!value) return '';
  if (/^\d{4}-\d{2}-\d{2}$/.test(value)) {
    return new Date(`${value}T12:00:00`).toLocaleDateString('es-BO');
  }
  return new Date(value).toLocaleString('es-BO');
};

const cargarMensajes = async (): Promise<void> => {
  cargando.value = true;
  errorCarga.value = '';
  try {
    const response = await api.get('/api/buzon/mios');
    mensajes.value = response.data.mensajes || [];
  } catch (error: any) {
    errorCarga.value = error.response?.data?.message || 'No se pudieron cargar sus mensajes. Intente nuevamente.';
  } finally {
    cargando.value = false;
  }
};

const abrirModal = (): void => {
  errorEnvio.value = '';
  erroresServidor.value = {};
  mensajeExito.value = '';
  mostrarModal.value = true;
};

const cerrarModal = (): void => {
  errorEnvio.value = '';
  erroresServidor.value = {};
  mostrarModal.value = false;
};

const enviarMensaje = async (): Promise<void> => {
  enviando.value = true;
  errorEnvio.value = '';
  mensajeExito.value = '';
  erroresServidor.value = {};
  try {
    const response = await api.post('/api/buzon', formulario);
    mensajeExito.value = response.data.message;
    cerrarModal();
    formulario.tipo = 'sugerencia';
    formulario.asunto = '';
    formulario.mensaje = '';
    await cargarMensajes();
  } catch (error: any) {
    errorEnvio.value = error.response?.data?.message || 'No se pudo enviar el mensaje. Revise los datos e intente nuevamente.';
    if (error.response?.status === 422) {
      erroresServidor.value = error.response.data.errors || {};
    }
  } finally {
    enviando.value = false;
  }
};

onMounted(cargarMensajes);
</script>

<style scoped>
.buzon-page .btn,
.buzon-modal .btn {
  min-height: var(--control-h);
}

.buzon-page .btn-close,
.buzon-modal .btn-close {
  min-width: var(--control-h);
  min-height: var(--control-h);
}

.status-badge {
  font-size: 14px;
}

.message-copy {
  white-space: pre-line;
}
</style>
