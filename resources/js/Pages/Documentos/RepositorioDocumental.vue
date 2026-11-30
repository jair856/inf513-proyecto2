<template>
    <div class="container-fluid">
        <div
            class="d-flex justify-content-between align-items-center mb-4 gap-2 flex-wrap"
        >
            <div>
                <h4 class="fw-bold text-navy mb-1">
                    <i class="bi bi-folder2-open me-2"></i>Repositorio
                    Documental Institucional
                </h4>
                <p class="text-muted small mb-0">
                    Actas, resoluciones y reportes financieros oficiales
                    organizados con etiquetas.
                </p>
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
        <div class="card shadow-sm rounded-3 mb-4 border-0">
            <div class="card-body p-3">
                <div class="row g-2">
                    <div class="col-md-5">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text"
                                ><i class="bi bi-search"></i
                            ></span>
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
                            <span
                                class="input-group-text bg-light text-muted border-end-0"
                            >
                                <i class="bi bi-funnel"></i>
                            </span>
                            <select
                                class="form-select form-select-sm border-start-0"
                                aria-label="Filtrar por tipo de documento"
                                v-model="filtroTipo"
                                @change="fetchDocumentos"
                            >
                                <option value="">Todos los Tipos</option>
                                <option value="acta">Actas</option>
                                <option value="resolucion">Resoluciones</option>
                                <option value="balance">
                                    Reportes Financieros
                                </option>
                                <option value="otro">Otros</option>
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
                        <button
                            class="btn btn-outline-secondary btn-sm w-100"
                            @click="resetFiltros"
                            title="Limpiar"
                        >
                            <i class="bi bi-arrow-counterclockwise me-1"></i
                            >Limpiar
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Alerta de Error de Carga -->
        <div
            v-if="errorDocs"
            class="alert alert-danger d-flex align-items-center justify-content-between p-3 rounded-3 mb-4"
        >
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                <span>{{ errorDocs }}</span>
            </div>
            <button
                class="btn btn-outline-danger btn-sm"
                @click="fetchDocumentos"
            >
                <i class="bi bi-arrow-clockwise me-1"></i>Reintentar
            </button>
        </div>

        <!-- Listado de Documentos -->
        <div class="card shadow-sm rounded-3 border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table
                        class="table-hover mb-0 tabla-tarjetas table align-middle"
                    >
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Tipo</th>
                                <th>Título del Documento</th>
                                <th>Fecha / Gestión</th>
                                <th>Etiquetas</th>
                                <th>Condición</th>
                                <th
                                    class="px-2 text-center"
                                    style="
                                        width: 158px;
                                        min-width: 158px;
                                        white-space: nowrap;
                                    "
                                >
                                    Acciones
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- ESTADO DE CARGA -->
                            <tr v-if="loadingDocs">
                                <td colspan="6" class="py-5 text-center">
                                    <div
                                        class="spinner-border text-primary spinner-border-sm me-2"
                                        role="status"
                                    ></div>
                                    <span class="text-muted small"
                                        >Cargando repositorio
                                        documental...</span
                                    >
                                </td>
                            </tr>

                            <!-- DATOS -->
                            <tr
                                v-else-if="documentos.length > 0"
                                v-for="doc in documentos"
                                :key="doc.id"
                            >
                                <td class="ps-3" data-label="Tipo">
                                    <span
                                        class="badge"
                                        :class="tipoBadgeClass(doc.tipo)"
                                    >
                                        {{ tipoLabel(doc.tipo) }}
                                    </span>
                                </td>
                                <td data-label="Título del Documento">
                                    <div>
                                        <div class="fw-semibold text-dark">
                                            {{ doc.titulo }}
                                        </div>
                                        <small class="text-muted"
                                            >Publicado por:
                                            {{
                                                doc.autor?.name || 'Asociación'
                                            }}</small
                                        >
                                    </div>
                                </td>
                                <td class="small" data-label="Fecha / Gestión">
                                    <div>
                                        {{ formatFecha(doc.fecha) }}
                                        <span
                                            class="badge bg-light text-dark border"
                                            >{{ doc.gestion }}</span
                                        >
                                    </div>
                                </td>
                                <td data-label="Etiquetas">
                                    <div>
                                        <span
                                            v-if="
                                                parseEtiquetas(doc.etiquetas)
                                                    .length === 0
                                            "
                                            class="text-muted"
                                            >-</span
                                        >
                                        <span
                                            v-for="etiqueta in parseEtiquetas(
                                                doc.etiquetas,
                                            )"
                                            :key="etiqueta"
                                            class="badge bg-light text-secondary me-1 small border"
                                        >
                                            #{{ etiqueta }}
                                        </span>
                                    </div>
                                </td>
                                <td data-label="Condición">
                                    <span
                                        v-if="doc.es_reservado"
                                        class="badge bg-danger"
                                    >
                                        <i class="bi bi-lock-fill me-1"></i
                                        >Reservado
                                    </span>
                                    <span v-else class="badge bg-success">
                                        <i class="bi bi-globe me-1"></i>Público
                                    </span>
                                </td>
                                <td
                                    class="px-2 celda-acciones text-center text-nowrap"
                                    style="width: 158px; min-width: 158px"
                                >
                                    <div
                                        class="d-flex flex-sm-column align-items-center justify-content-center celda-acciones-doc flex-row"
                                        style="gap: 6px"
                                    >
                                        <button
                                            type="button"
                                            class="btn btn-outline-primary btn-sm d-inline-flex align-items-center justify-content-center rounded-2 btn-doc-accion text-nowrap"
                                            @click="abrirDocumento(doc.id)"
                                            title="Ver o descargar documento"
                                        >
                                            <i
                                                class="bi"
                                                :class="
                                                    iconoArchivo(
                                                        doc.archivo_path,
                                                    )
                                                "
                                                aria-hidden="true"
                                            ></i>
                                            <span>Ver Documento</span>
                                        </button>

                                        <!-- Botón Restringir Reservado (Personal Directivo) -->
                                        <button
                                            v-if="!auth.isDocenteAfiliado"
                                            class="btn btn-sm d-inline-flex align-items-center justify-content-center rounded-2 btn-doc-accion text-nowrap"
                                            :class="
                                                doc.es_reservado
                                                    ? 'btn-outline-success'
                                                    : 'btn-outline-danger'
                                            "
                                            :title="
                                                doc.es_reservado
                                                    ? 'Quitar condición de reservado'
                                                    : 'Marcar como reservado'
                                            "
                                            @click="
                                                toggleCondicionDocumento(doc)
                                            "
                                        >
                                            <i
                                                class="bi"
                                                :class="
                                                    doc.es_reservado
                                                        ? 'bi-unlock'
                                                        : 'bi-lock'
                                                "
                                                aria-hidden="true"
                                            ></i>
                                            <span>{{
                                                doc.es_reservado
                                                    ? 'Liberar'
                                                    : 'Reservar'
                                            }}</span>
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
                                        :texto-boton="
                                            !auth.isDocenteAfiliado
                                                ? 'Publicar Documento'
                                                : ''
                                        "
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
                <div
                    class="modal-header border-bottom pb-2 mb-3 d-flex justify-content-between align-items-center"
                >
                    <h5 class="modal-title fw-bold text-primary">
                        Publicar Documento Institucional
                    </h5>
                    <button
                        type="button"
                        class="btn-close"
                        aria-label="Cerrar"
                        @click="showUploadModal = false"
                    ></button>
                </div>

                <form @submit.prevent="handleUpload">
                    <div class="mb-3">
                        <label
                            for="repositorio-titulo"
                            class="form-label small fw-semibold"
                            >Título del Documento</label
                        >
                        <input
                            id="repositorio-titulo"
                            type="text"
                            class="form-control form-control-sm"
                            v-model="formDoc.titulo"
                            required
                            placeholder="Ej: Acta de Asamblea General 02/2026"
                        />
                    </div>

                    <div class="mb-3">
                        <span class="form-label small fw-semibold d-block mb-1"
                            >Tipo de Documento</span
                        >
                        <div
                            class="row g-1 g-sm-2"
                            role="group"
                            aria-label="Tipo de Documento"
                        >
                            <div class="col-3">
                                <button
                                    type="button"
                                    class="btn w-100 h-100 py-1.5 px-1 d-flex flex-column align-items-center justify-content-center text-center"
                                    style="font-size: 0.74rem; min-height: 48px"
                                    :class="
                                        formDoc.tipo === 'acta'
                                            ? 'btn-primary text-white'
                                            : 'btn-outline-secondary'
                                    "
                                    @click="formDoc.tipo = 'acta'"
                                >
                                    <i
                                        class="bi bi-file-earmark-text mb-0.5"
                                        aria-hidden="true"
                                    ></i>
                                    <span>Acta</span>
                                </button>
                            </div>
                            <div class="col-3">
                                <button
                                    type="button"
                                    class="btn w-100 h-100 py-1.5 px-1 d-flex flex-column align-items-center justify-content-center text-center"
                                    style="font-size: 0.74rem; min-height: 48px"
                                    :class="
                                        formDoc.tipo === 'resolucion'
                                            ? 'btn-primary text-white'
                                            : 'btn-outline-secondary'
                                    "
                                    @click="formDoc.tipo = 'resolucion'"
                                >
                                    <i
                                        class="bi bi-file-earmark-check mb-0.5"
                                        aria-hidden="true"
                                    ></i>
                                    <span>Resolución</span>
                                </button>
                            </div>
                            <div class="col-3">
                                <button
                                    type="button"
                                    class="btn w-100 h-100 py-1.5 px-1 d-flex flex-column align-items-center justify-content-center text-center"
                                    style="font-size: 0.74rem; min-height: 48px"
                                    :class="
                                        formDoc.tipo === 'balance'
                                            ? 'btn-primary text-white'
                                            : 'btn-outline-secondary'
                                    "
                                    @click="formDoc.tipo = 'balance'"
                                >
                                    <i
                                        class="bi bi-file-earmark-bar-graph mb-0.5"
                                        aria-hidden="true"
                                    ></i>
                                    <span style="line-height: 1.15">
                                        <span>Reporte</span
                                        ><br class="d-inline d-sm-none" /><span
                                            class="d-none d-sm-inline"
                                            >&nbsp;</span
                                        ><span>Financiero</span>
                                    </span>
                                </button>
                            </div>
                            <div class="col-3">
                                <button
                                    type="button"
                                    class="btn w-100 h-100 py-1.5 px-1 d-flex flex-column align-items-center justify-content-center text-center"
                                    style="font-size: 0.74rem; min-height: 48px"
                                    :class="
                                        formDoc.tipo === 'otro'
                                            ? 'btn-primary text-white'
                                            : 'btn-outline-secondary'
                                    "
                                    @click="formDoc.tipo = 'otro'"
                                >
                                    <i
                                        class="bi bi-file-earmark mb-0.5"
                                        aria-hidden="true"
                                    ></i>
                                    <span>Otro</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label
                                for="repositorio-gestion"
                                class="form-label small fw-semibold"
                                >Gestión</label
                            >
                            <input
                                id="repositorio-gestion"
                                type="number"
                                class="form-control form-control-sm bg-light text-muted text-center"
                                placeholder="Gestión (ej: 2026)"
                                v-model="formDoc.gestion"
                                readonly
                                tabindex="-1"
                                style="
                                    cursor: not-allowed;
                                    pointer-events: none;
                                "
                                required
                            />
                        </div>
                        <div class="col-md-6">
                            <label
                                for="repositorio-fecha"
                                class="form-label small fw-semibold"
                                >Fecha del Documento</label
                            >
                            <input
                                id="repositorio-fecha"
                                type="date"
                                class="form-control form-control-sm bg-light text-muted"
                                v-model="formDoc.fecha"
                                readonly
                                tabindex="-1"
                                style="
                                    cursor: not-allowed;
                                    pointer-events: none;
                                "
                                required
                            />
                        </div>
                    </div>

                    <div class="mb-3">
                        <label
                            for="repositorio-etiquetas"
                            class="form-label small fw-semibold"
                            >Etiquetas (separadas por comas)</label
                        >
                        <input
                            id="repositorio-etiquetas"
                            type="text"
                            class="form-control form-control-sm"
                            v-model="formDoc.etiquetas"
                            placeholder="Ej: asamblea, elecciones, estatuto"
                        />
                    </div>

                    <div class="mb-3">
                        <label
                            for="repositorio-archivo"
                            class="form-label small fw-semibold"
                            >Archivo del Documento (PDF, Word, Excel,
                            etc.)</label
                        >
                        <input
                            id="repositorio-archivo"
                            type="file"
                            class="form-control form-control-sm"
                            @change="onDocFileChange"
                            accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.odt,.ods,.odp,.txt,.csv,.rtf,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet"
                            required
                        />
                    </div>

                    <div class="mb-3">
                        <span class="form-label small fw-semibold d-block mb-1"
                            >Visibilidad del Documento</span
                        >
                        <div
                            class="row g-2"
                            role="group"
                            aria-label="Visibilidad del Documento"
                        >
                            <div class="col-sm-6 col-12">
                                <button
                                    type="button"
                                    class="btn w-100 py-2 px-3 d-flex align-items-center justify-content-center gap-2 rounded-2 text-center"
                                    style="font-size: 0.82rem; min-height: 42px"
                                    :class="
                                        !formDoc.es_reservado
                                            ? 'btn-primary text-white shadow-sm'
                                            : 'btn-outline-secondary'
                                    "
                                    @click="formDoc.es_reservado = false"
                                >
                                    <i
                                        class="bi bi-people-fill"
                                        aria-hidden="true"
                                    ></i>
                                    <span>Publicar para docentes</span>
                                </button>
                            </div>
                            <div class="col-sm-6 col-12">
                                <button
                                    type="button"
                                    class="btn w-100 py-2 px-3 d-flex align-items-center justify-content-center gap-2 rounded-2 text-center"
                                    style="font-size: 0.82rem; min-height: 42px"
                                    :class="
                                        formDoc.es_reservado
                                            ? 'btn-primary text-white shadow-sm'
                                            : 'btn-outline-secondary'
                                    "
                                    @click="formDoc.es_reservado = true"
                                >
                                    <i
                                        class="bi bi-shield-lock-fill"
                                        aria-hidden="true"
                                    ></i>
                                    <span>Reservar para directiva</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div
                        v-if="modalUploadError"
                        class="alert alert-danger py-2 mb-3"
                        role="alert"
                    >
                        <i
                            class="bi bi-exclamation-circle me-1"
                            aria-hidden="true"
                        ></i
                        >{{ modalUploadError }}
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <button
                            type="button"
                            class="btn btn-secondary btn-sm"
                            @click="showUploadModal = false"
                        >
                            Cancelar
                        </button>
                        <button
                            type="submit"
                            class="btn btn-primary btn-sm"
                            :disabled="loadingUpload"
                        >
                            <span
                                v-if="loadingUpload"
                                class="spinner-border spinner-border-sm me-1"
                            ></span>
                            Confirmar y Publicar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue';
import EstadoVacio from '@/components/EstadoVacio.vue';
import { abrirArchivo } from '@/composables/useArchivo';
import { avisar } from '@/composables/useAviso';
import { confirmar } from '@/composables/useConfirm';
import { formatFecha, hoyLocal } from '@/composables/useFechas';
import { useAuthStore, api } from '@/stores/auth';

const auth = useAuthStore();
const documentos = ref<any[]>([]);
const loadingDocs = ref(true);
const errorDocs = ref('');

const filtroQuery = ref('');
const filtroTipo = ref('');
const filtroGestion = ref('');

const showUploadModal = ref(false);
const loadingUpload = ref(false);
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
    es_reservado: false,
});
const docFile = ref<File | null>(null);

const tipoBadgeClass = (tipo: string) => {
    switch (tipo) {
        case 'acta':
            return 'bg-primary';
        case 'resolucion':
            return 'bg-dark';
        case 'balance':
            return 'bg-success';
        case 'otro':
            return 'bg-secondary';
        default:
            return 'bg-secondary';
    }
};

const tipoLabel = (tipo: string) => {
    switch (tipo) {
        case 'acta':
            return 'Acta';
        case 'resolucion':
            return 'Resolución';
        case 'balance':
            return 'Reporte Financiero';
        case 'otro':
            return 'Otro';
        default:
            return tipo;
    }
};

const parseEtiquetas = (etiquetas?: string) => {
    if (!etiquetas) {
        return [];
    }

    return etiquetas
        .split(',')
        .map((e) => e.trim())
        .filter((e) => e.length > 0);
};

const getExtension = (path?: string) => {
    if (!path) {
        return '';
    }

    const clean = path.split('?')[0].split('#')[0];

    return clean.split('.').pop()?.toLowerCase() || '';
};

const iconoArchivo = (path?: string) => {
    const ext = getExtension(path);

    switch (ext) {
        case 'pdf':
            return 'bi-file-earmark-pdf';
        case 'doc':
        case 'docx':
            return 'bi-file-earmark-word';
        case 'xls':
        case 'xlsx':
        case 'csv':
        case 'ods':
            return 'bi-file-earmark-excel';
        case 'ppt':
        case 'pptx':
        case 'odp':
            return 'bi-file-earmark-slides';
        default:
            return 'bi-file-earmark-text';
    }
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
        errorDocs.value =
            err.response?.data?.message ||
            'Error al conectar para obtener los documentos.';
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
        tipo: 'acta',
        fecha: hoyLocal(),
        gestion: new Date().getFullYear(),
        etiquetas: '',
        es_reservado: false,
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
        modalUploadError.value =
            'Debe seleccionar un archivo para el documento.';

        return;
    }

    const formData = new FormData();
    formData.append('titulo', formDoc.value.titulo);
    formData.append('tipo', formDoc.value.tipo);
    formData.append('fecha', formDoc.value.fecha);
    formData.append('gestion', String(formDoc.value.gestion));
    formData.append('etiquetas', formDoc.value.etiquetas);
    formData.append('archivo', docFile.value);
    formData.append('es_reservado', formDoc.value.es_reservado ? '1' : '0');

    loadingUpload.value = true;

    try {
        await api.post('/api/documentos', formData, {
            headers: { 'Content-Type': 'multipart/form-data' },
        });
        avisar('Documento publicado con éxito.');
        showUploadModal.value = false;
        fetchDocumentos();
    } catch (err: any) {
        avisar(
            err.response?.data?.message || 'Error al publicar el documento.',
            'error',
        );
    } finally {
        loadingUpload.value = false;
    }
};

const toggleCondicionDocumento = async (doc: any) => {
    const nuevoEstado = !doc.es_reservado;
    const ok = await confirmar({
        titulo: nuevoEstado ? 'Reservar Documento' : 'Liberar Documento',
        mensaje: nuevoEstado
            ? `¿Desea cambiar la condición a reservado? Solo será visible para la directiva.`
            : `¿Desea liberar este documento? Será visible públicamente para todos los docentes afiliados.`,
        textoConfirmar: 'Sí',
        textoCancelar: 'No',
        peligro: nuevoEstado,
    });

    if (!ok) {
        return;
    }

    try {
        await api.post(`/api/documentos/${doc.id}/toggle-reservado`, {
            es_reservado: nuevoEstado,
            cargos_habilitados: nuevoEstado
                ? ['secretario_general', 'secretario_hacienda']
                : null,
        });
        avisar(
            nuevoEstado
                ? 'Documento marcado como reservado.'
                : 'Documento liberado públicamente.',
        );
        fetchDocumentos();
    } catch (err: any) {
        avisar(
            err.response?.data?.message ||
                'Error al cambiar la condición del documento.',
            'error',
        );
    }
};

onMounted(fetchDocumentos);
</script>

<style scoped>
@media (max-width: 575.98px) {
    .tabla-tarjetas td.celda-acciones .celda-acciones-doc {
        display: flex !important;
        flex-direction: row !important;
        flex-wrap: wrap !important;
        width: 100% !important;
        max-width: 100% !important;
        gap: 8px !important;
    }

    .tabla-tarjetas td.celda-acciones .celda-acciones-doc .btn.btn-doc-accion {
        flex: 1 1 auto !important;
        width: auto !important;
        min-width: 0 !important;
        padding: 6px 12px !important;
        gap: 5px !important;
        font-size: 0.79rem !important;
        min-height: 32px !important;
    }
}

@media (min-width: 576px) {
    .btn-doc-accion {
        width: 138px !important;
        min-width: 138px !important;
        min-height: 29px !important;
        padding: 4px 12px !important;
        gap: 5px !important;
        font-size: 0.79rem !important;
    }
}
</style>
