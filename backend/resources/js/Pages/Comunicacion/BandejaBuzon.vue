<template>
    <div class="container-fluid buzon-page">
        <div
            class="d-flex justify-content-between align-items-center gap-2 mb-4 flex-wrap"
        >
            <div>
                <h4 class="fw-bold text-navy mb-1">
                    <i
                        class="bi bi-chat-square-text me-2"
                        aria-hidden="true"
                    ></i
                    >Buzón de Mensajes
                </h4>
                <p class="text-muted mb-0">
                    Revisión y respuesta a sugerencias y reclamos.
                </p>
            </div>
        </div>

        <section
            class="card shadow-sm rounded-3 mb-4 border-0"
            aria-label="Filtros del buzón"
        >
            <div class="card-body p-3">
                <div class="row g-2 g-sm-3 align-items-center">
                    <div class="col-md col-12">
                        <div class="input-group">
                            <span
                                class="input-group-text bg-light text-muted border-end-0"
                            >
                                <i class="bi bi-funnel"></i>
                            </span>
                            <select
                                id="buzon-filtro-estado"
                                v-model="filtroEstado"
                                class="form-select border-start-0"
                                @change="cargarMensajes"
                                aria-label="Filtrar por estado"
                            >
                                <option value="">Todos los estados</option>
                                <option value="pendiente">Pendiente</option>
                                <option value="en_proceso">En proceso</option>
                                <option value="resuelto">Resuelto</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md col-12">
                        <div class="input-group">
                            <span
                                class="input-group-text bg-light text-muted border-end-0"
                            >
                                <i class="bi bi-funnel"></i>
                            </span>
                            <select
                                id="buzon-filtro-tipo"
                                v-model="filtroTipo"
                                class="form-select border-start-0"
                                @change="cargarMensajes"
                                aria-label="Filtrar por tipo"
                            >
                                <option value="">Todos los tipos</option>
                                <option value="sugerencia">Sugerencia</option>
                                <option value="reclamo">Reclamo</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-auto ms-md-auto col-12">
                        <button
                            type="button"
                            class="btn btn-outline-secondary d-inline-flex align-items-center justify-content-center gap-1.5 px-3 w-100 w-md-auto"
                            style="min-height: 38px; white-space: nowrap"
                            :disabled="!filtroEstado && !filtroTipo"
                            @click="limpiarFiltros"
                            title="Limpiar"
                        >
                            <i class="bi bi-arrow-counterclockwise"></i>
                            <span>Limpiar</span>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <div
            v-if="errorCarga"
            class="alert alert-danger d-flex align-items-center justify-content-between gap-3"
            role="alert"
        >
            <span
                ><i
                    class="bi bi-exclamation-triangle-fill me-2"
                    aria-hidden="true"
                ></i
                >{{ errorCarga }}</span
            >
            <button
                type="button"
                class="btn btn-outline-danger"
                @click="cargarMensajes"
            >
                Reintentar
            </button>
        </div>

        <section
            class="card shadow-sm rounded-3 border-0"
            aria-label="Mensajes recibidos"
        >
            <div class="table-responsive">
                <table
                    class="table-hover mb-0 tabla-tarjetas table align-middle"
                >
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Fecha y Hora</th>
                            <th>Docente</th>
                            <th>Tipo</th>
                            <th>Asunto y Mensaje</th>
                            <th>Estado</th>
                            <th class="pe-3 text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template v-if="cargando">
                            <tr>
                                <td colspan="6" class="py-5 text-center">
                                    <span
                                        class="spinner-border text-primary spinner-border-sm me-2"
                                        aria-hidden="true"
                                    ></span>
                                    <span class="text-muted"
                                        >Cargando mensajes…</span
                                    >
                                </td>
                            </tr>
                        </template>
                        <template v-else-if="mensajes.length">
                            <tr v-for="mensaje in mensajes" :key="mensaje.id">
                                <td
                                    class="ps-3 small text-muted"
                                    data-label="Fecha y Hora"
                                >
                                    {{ formatDate(mensaje.created_at) }}
                                </td>
                                <td
                                    class="small fw-semibold"
                                    data-label="Docente"
                                >
                                    {{ mensaje.autor?.name || 'Docente' }}
                                </td>
                                <td data-label="Tipo">
                                    <span
                                        class="badge bg-light text-dark border"
                                        >{{ tipoLabel(mensaje.tipo) }}</span
                                    >
                                </td>
                                <td data-label="Asunto y Mensaje">
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-primary px-3 py-1 d-inline-flex align-items-center gap-1.5"
                                        style="
                                            min-height: 29px;
                                            font-size: 0.81rem;
                                        "
                                        :title="mensaje.asunto"
                                        @click="abrirModalDetalle(mensaje)"
                                    >
                                        <i
                                            class="bi bi-eye"
                                            aria-hidden="true"
                                        ></i>
                                        <span class="d-none d-sm-inline"
                                            >Ver asunto y mensaje</span
                                        >
                                        <span
                                            class="d-inline d-sm-none text-nowrap"
                                            >Ver mensaje</span
                                        >
                                    </button>
                                </td>
                                <td data-label="Estado">
                                    <span
                                        class="badge status-badge"
                                        :class="
                                            estadoBadgeClass(mensaje.estado)
                                        "
                                        >{{ estadoLabel(mensaje.estado) }}</span
                                    >
                                </td>
                                <td class="pe-3 celda-acciones text-end">
                                    <span
                                        v-if="mensaje.estado === 'resuelto'"
                                        class="text-success fw-semibold"
                                        >Atendido</span
                                    >
                                    <button
                                        v-else-if="
                                            auth.isPresidente ||
                                            auth.isSecretarioGeneral ||
                                            auth.isSecretarioHacienda
                                        "
                                        type="button"
                                        class="btn btn-sm btn-outline-primary px-3 py-1"
                                        style="
                                            min-height: 29px;
                                            font-size: 0.81rem;
                                        "
                                        @click="abrirModal(mensaje)"
                                    >
                                        Responder
                                    </button>
                                    <span v-else class="text-muted"
                                        >Solo lectura</span
                                    >
                                </td>
                            </tr>
                        </template>
                        <template v-else-if="errorCarga">
                            <tr>
                                <td
                                    colspan="6"
                                    class="py-5 text-muted text-center"
                                >
                                    No se pudo cargar la lista. Use Reintentar
                                    para volver a consultar.
                                </td>
                            </tr>
                        </template>
                        <template v-else>
                            <tr>
                                <td colspan="6" class="p-0 border-0">
                                    <EstadoVacio
                                        icono="bi-chat-left-text"
                                        titulo="Sin mensajes en el buzón"
                                        mensaje="No hay mensajes recibidos coincidentes con los filtros seleccionados."
                                        :texto-boton="
                                            filtroEstado || filtroTipo
                                                ? 'Limpiar'
                                                : ''
                                        "
                                        icono-boton="bi-arrow-counterclockwise"
                                        @accion="limpiarFiltros"
                                    />
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </section>

        <div v-if="mostrarModal" class="modal-backdrop-custom buzon-modal">
            <div class="modal-dialog-custom shadow-lg">
                <div
                    class="modal-header border-bottom pb-2 mb-3 d-flex justify-content-between align-items-center"
                >
                    <h5 class="modal-title fw-bold text-primary">
                        Responder mensaje
                    </h5>
                    <button
                        type="button"
                        class="btn-close"
                        aria-label="Cerrar"
                        @click="cerrarModal"
                    ></button>
                </div>

                <div class="mb-3">
                    <p class="fw-semibold text-navy mb-1">
                        {{ mensajeSeleccionado?.asunto }}
                    </p>
                    <p class="text-secondary text-break message-copy mb-0">
                        {{ mensajeSeleccionado?.mensaje }}
                    </p>
                </div>

                <div
                    v-if="errorRespuesta"
                    class="alert alert-danger"
                    role="alert"
                >
                    <i
                        class="bi bi-exclamation-triangle-fill me-2"
                        aria-hidden="true"
                    ></i
                    >{{ errorRespuesta }}
                </div>

                <form @submit.prevent="enviarRespuesta">
                    <div class="mb-3">
                        <span class="form-label fw-semibold d-block mb-1"
                            >Estado</span
                        >
                        <div
                            class="btn-group w-100"
                            role="group"
                            aria-label="Estado de la respuesta"
                        >
                            <button
                                type="button"
                                class="btn py-2 fw-semibold"
                                :class="
                                    formulario.estado === 'en_proceso'
                                        ? 'btn-primary text-white'
                                        : 'btn-outline-secondary'
                                "
                                @click="formulario.estado = 'en_proceso'"
                            >
                                En proceso
                            </button>
                            <button
                                type="button"
                                class="btn py-2 fw-semibold"
                                :class="
                                    formulario.estado === 'resuelto'
                                        ? 'btn-primary text-white'
                                        : 'btn-outline-secondary'
                                "
                                @click="formulario.estado = 'resuelto'"
                            >
                                Resuelto
                            </button>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label
                            for="buzon-respuesta-texto"
                            class="form-label fw-semibold"
                            >Respuesta</label
                        >
                        <textarea
                            id="buzon-respuesta-texto"
                            v-model="formulario.respuesta"
                            class="form-control"
                            rows="4"
                            required
                        ></textarea>
                    </div>
                    <div class="mb-3">
                        <label
                            for="buzon-fecha-estimada"
                            class="form-label fw-semibold"
                            >Fecha estimada (opcional)</label
                        >
                        <input
                            id="buzon-fecha-estimada"
                            v-model="formulario.fecha_estimada"
                            class="form-control"
                            type="date"
                            :min="fechaMinima"
                            @click="abrirSelectorFecha"
                        />
                    </div>

                    <div
                        class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top flex-wrap"
                    >
                        <button
                            type="button"
                            class="btn btn-secondary"
                            @click="cerrarModal"
                        >
                            Cancelar
                        </button>
                        <button
                            type="submit"
                            class="btn btn-primary"
                            :disabled="enviandoRespuesta"
                        >
                            <span
                                v-if="enviandoRespuesta"
                                class="spinner-border spinner-border-sm me-2"
                                aria-hidden="true"
                            ></span>
                            <i
                                v-else
                                class="bi bi-send me-2"
                                aria-hidden="true"
                            ></i>
                            {{
                                enviandoRespuesta
                                    ? 'Enviando…'
                                    : 'Enviar respuesta'
                            }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Detalle: Ver Asunto y Mensaje -->
        <div
            v-if="mensajeDetalle"
            class="modal-backdrop-custom buzon-modal"
            role="dialog"
            aria-modal="true"
            aria-labelledby="modal-detalle-titulo"
        >
            <div class="modal-dialog-custom shadow-lg" style="max-width: 580px">
                <div
                    class="modal-header border-bottom pb-2 mb-3 d-flex justify-content-between align-items-center"
                >
                    <div class="d-flex align-items-center gap-2">
                        <h5
                            id="modal-detalle-titulo"
                            class="modal-title fw-bold text-navy mb-0"
                        >
                            Detalle del Mensaje
                        </h5>
                        <span
                            class="badge status-badge"
                            :class="estadoBadgeClass(mensajeDetalle.estado)"
                        >
                            {{ estadoLabel(mensajeDetalle.estado) }}
                        </span>
                    </div>
                    <button
                        type="button"
                        class="btn-close"
                        aria-label="Cerrar"
                        @click="cerrarModalDetalle"
                    ></button>
                </div>

                <div class="modal-body p-0">
                    <!-- Metadatos del Mensaje -->
                    <div class="bg-light p-3 rounded-3 mb-3 border">
                        <div class="row g-2 small">
                            <div class="col-sm-6">
                                <span class="text-muted d-block">Docente:</span>
                                <strong class="text-dark">{{
                                    mensajeDetalle.autor?.name || 'Docente'
                                }}</strong>
                            </div>
                            <div class="col-sm-6">
                                <span class="text-muted d-block"
                                    >Fecha de envío:</span
                                >
                                <span class="text-dark">{{
                                    formatDate(mensajeDetalle.created_at)
                                }}</span>
                            </div>
                            <div
                                class="mt-1 pt-2 border-top d-flex align-items-center gap-2 col-12"
                            >
                                <span class="text-muted">Tipo de mensaje:</span>
                                <span class="badge bg-white text-dark border">{{
                                    tipoLabel(mensajeDetalle.tipo)
                                }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Asunto -->
                    <div class="mb-3">
                        <span class="small text-muted fw-semibold d-block mb-1"
                            >Asunto:</span
                        >
                        <div
                            class="fw-bold text-navy p-2.5 bg-light rounded-2 border"
                        >
                            {{ mensajeDetalle.asunto }}
                        </div>
                    </div>

                    <!-- Mensaje -->
                    <div class="mb-3">
                        <span class="small text-muted fw-semibold d-block mb-1"
                            >Mensaje:</span
                        >
                        <div
                            class="p-3 bg-light rounded-3 text-dark message-copy border"
                            style="max-height: 220px; overflow-y: auto"
                        >
                            {{ mensajeDetalle.mensaje }}
                        </div>
                    </div>

                    <!-- Respuesta de la Directiva (si existe) -->
                    <div
                        v-if="
                            mensajeDetalle.respuesta ||
                            mensajeDetalle.fecha_estimada ||
                            mensajeDetalle.fecha_respuesta
                        "
                        class="mt-3 pt-3 border-top"
                    >
                        <div
                            class="d-flex align-items-center justify-content-between mb-2"
                        >
                            <span
                                class="fw-bold text-success d-flex align-items-center gap-1"
                            >
                                <i
                                    class="bi bi-reply-fill"
                                    aria-hidden="true"
                                ></i>
                                Respuesta de la directiva
                            </span>
                            <span
                                v-if="mensajeDetalle.fecha_respuesta"
                                class="small text-muted"
                            >
                                {{ formatDate(mensajeDetalle.fecha_respuesta) }}
                            </span>
                        </div>
                        <div
                            v-if="mensajeDetalle.respuesta"
                            class="p-3 bg-success-subtle border-success-subtle rounded-3 text-dark message-copy mb-2 border"
                            style="max-height: 180px; overflow-y: auto"
                        >
                            {{ mensajeDetalle.respuesta }}
                        </div>
                        <div
                            v-if="mensajeDetalle.fecha_estimada"
                            class="small text-muted"
                        >
                            <i
                                class="bi bi-calendar-event me-1"
                                aria-hidden="true"
                            ></i>
                            Fecha estimada de atención:
                            {{ formatDate(mensajeDetalle.fecha_estimada) }}
                        </div>
                    </div>
                </div>

                <div
                    class="modal-footer border-top pt-3 mt-3 d-flex justify-content-between align-items-center"
                >
                    <div>
                        <button
                            v-if="
                                mensajeDetalle.estado !== 'resuelto' &&
                                (auth.isPresidente ||
                                    auth.isSecretarioGeneral ||
                                    auth.isSecretarioHacienda)
                            "
                            type="button"
                            class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1"
                            @click="responderDesdeDetalle(mensajeDetalle)"
                        >
                            <i class="bi bi-reply" aria-hidden="true"></i>
                            Responder
                        </button>
                    </div>
                    <button
                        type="button"
                        class="btn btn-secondary btn-sm px-4"
                        @click="cerrarModalDetalle"
                    >
                        Cerrar
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { onMounted, reactive, shallowRef } from 'vue';
import EstadoVacio from '@/components/EstadoVacio.vue';
import { abrirSelectorFecha } from '@/composables/useFechas';
import { useAuthStore, api } from '@/stores/auth';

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
    autor?: { id: number; name: string };
    respondedor?: { id: number; name: string } | null;
}

const auth = useAuthStore();
const mensajes = shallowRef<MensajeBuzon[]>([]);
const cargando = shallowRef(true);
const enviandoRespuesta = shallowRef(false);
const errorCarga = shallowRef('');
const errorRespuesta = shallowRef('');
const filtroEstado = shallowRef('');
const filtroTipo = shallowRef('');
const mostrarModal = shallowRef(false);
const mensajeSeleccionado = shallowRef<MensajeBuzon | null>(null);
const mensajeDetalle = shallowRef<MensajeBuzon | null>(null);
const formulario = reactive({
    estado: 'en_proceso',
    respuesta: '',
    fecha_estimada: '',
});

const abrirModalDetalle = (mensaje: MensajeBuzon): void => {
    mensajeDetalle.value = mensaje;
};

const cerrarModalDetalle = (): void => {
    mensajeDetalle.value = null;
};

const responderDesdeDetalle = (mensaje: MensajeBuzon): void => {
    cerrarModalDetalle();
    abrirModal(mensaje);
};

const fechaMinima = (() => {
    const hoy = new Date();
    const mes = String(hoy.getMonth() + 1).padStart(2, '0');
    const dia = String(hoy.getDate()).padStart(2, '0');

    return `${hoy.getFullYear()}-${mes}-${dia}`;
})();

const tipoLabel = (tipo: string): string =>
    ({
        sugerencia: 'Sugerencia',
        reclamo: 'Reclamo',
        felicitacion: 'Felicitación',
    })[tipo] || tipo;

const estadoLabel = (estado: string): string =>
    ({
        pendiente: 'Pendiente',
        en_proceso: 'En proceso',
        resuelto: 'Resuelto',
    })[estado] || estado;

const estadoBadgeClass = (estado: string): string =>
    ({
        pendiente: 'bg-warning text-dark',
        en_proceso: 'bg-info text-dark',
        resuelto: 'bg-success text-white',
    })[estado] || 'bg-secondary text-white';

const formatDate = (value: string | null): string => {
    if (!value) {
        return '';
    }

    if (/^\d{4}-\d{2}-\d{2}$/.test(value)) {
        return new Date(`${value}T12:00:00`).toLocaleDateString('es-BO');
    }

    return new Date(value).toLocaleString('es-BO');
};

const limpiarFiltros = (): void => {
    filtroEstado.value = '';
    filtroTipo.value = '';
    cargarMensajes();
};

const cargarMensajes = async (): Promise<void> => {
    cargando.value = true;
    errorCarga.value = '';

    try {
        const response = await api.get('/api/buzon', {
            params: {
                estado: filtroEstado.value || undefined,
                tipo: filtroTipo.value || undefined,
            },
        });
        mensajes.value = response.data.mensajes || [];
    } catch (error: any) {
        errorCarga.value =
            error.response?.data?.message ||
            'No se pudieron cargar los mensajes. Intente nuevamente.';
    } finally {
        cargando.value = false;
    }
};

const abrirModal = (mensaje: MensajeBuzon): void => {
    mensajeSeleccionado.value = mensaje;
    formulario.estado = 'en_proceso';
    formulario.respuesta = '';
    formulario.fecha_estimada = '';
    errorRespuesta.value = '';
    mostrarModal.value = true;
};

const cerrarModal = (): void => {
    mostrarModal.value = false;
    mensajeSeleccionado.value = null;
    errorRespuesta.value = '';
};

const enviarRespuesta = async (): Promise<void> => {
    if (!mensajeSeleccionado.value) {
        return;
    }

    enviandoRespuesta.value = true;
    errorRespuesta.value = '';

    try {
        await api.post(`/api/buzon/${mensajeSeleccionado.value.id}/atender`, {
            estado: formulario.estado,
            respuesta: formulario.respuesta,
            fecha_estimada: formulario.fecha_estimada || null,
        });
        cerrarModal();
        await cargarMensajes();
    } catch (error: any) {
        errorRespuesta.value =
            error.response?.data?.message ||
            'No se pudo enviar la respuesta. Intente nuevamente.';
    } finally {
        enviandoRespuesta.value = false;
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

.message-clamp {
    display: -webkit-box;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 3;
    overflow: hidden;
}
</style>
