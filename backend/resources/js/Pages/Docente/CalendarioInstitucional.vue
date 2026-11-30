<template>
    <div class="container-fluid">
        <div
            class="d-flex justify-content-between align-items-center mb-4 gap-2 flex-wrap"
        >
            <div>
                <h4 class="fw-bold text-navy mb-1">
                    <i class="bi bi-calendar3 me-2"></i>Calendario
                    Institucional: Convocatorias, Actividades y Avisos
                </h4>
                <p class="text-muted small mb-0">
                    Convocatorias a asambleas, actividades gremiales y avisos
                    oficiales redactados por Secretaría General y aprobados por
                    Presidencia.
                </p>
            </div>

            <!-- Controles de Mes y Año -->
            <div class="d-flex align-items-center gap-2">
                <button
                    class="btn btn-outline-secondary btn-sm"
                    @click="cambiarMes(-1)"
                    title="Mes anterior"
                    aria-label="Mes anterior"
                >
                    <i class="bi bi-chevron-left"></i>
                </button>
                <span class="fw-bold text-navy px-2"
                    >{{ nombresMeses[mesActual - 1] }} {{ anoActual }}</span
                >
                <button
                    class="btn btn-outline-secondary btn-sm"
                    @click="cambiarMes(1)"
                    title="Mes siguiente"
                    aria-label="Mes siguiente"
                >
                    <i class="bi bi-chevron-right"></i>
                </button>
            </div>
        </div>

        <!-- Filtros de Tipo de Publicación -->
        <div class="d-flex align-items-center gap-2 mb-4 flex-wrap">
            <button
                class="btn btn-sm"
                :class="
                    filtroTipo === 'todos'
                        ? 'btn-navy text-white fw-semibold'
                        : 'btn-outline-secondary'
                "
                @click="filtroTipo = 'todos'"
            >
                <i class="bi bi-grid-fill me-1"></i>Todos ({{
                    itemsFiltradosCount.todos
                }})
            </button>
            <button
                class="btn btn-sm"
                :class="
                    filtroTipo === 'convocatoria'
                        ? 'btn-primary text-white fw-semibold'
                        : 'btn-outline-primary'
                "
                @click="filtroTipo = 'convocatoria'"
            >
                <i class="bi bi-people-fill me-1"></i>Convocatorias ({{
                    itemsFiltradosCount.convocatoria
                }})
            </button>
            <button
                class="btn btn-sm"
                :class="
                    filtroTipo === 'actividad'
                        ? 'btn-success text-white fw-semibold'
                        : 'btn-outline-success'
                "
                @click="filtroTipo = 'actividad'"
            >
                <i class="bi bi-calendar-check-fill me-1"></i>Actividades ({{
                    itemsFiltradosCount.actividad
                }})
            </button>
            <button
                class="btn btn-sm"
                :class="
                    filtroTipo === 'comunicado'
                        ? 'btn-warning text-dark fw-semibold'
                        : 'btn-outline-warning text-dark'
                "
                @click="filtroTipo = 'comunicado'"
            >
                <i class="bi bi-megaphone-fill me-1"></i>Avisos y Comunicados
                ({{ itemsFiltradosCount.comunicado }})
            </button>
        </div>

        <!-- Alerta de Error de Carga -->
        <div
            v-if="errorCalendario"
            class="alert alert-danger d-flex align-items-center justify-content-between p-3 rounded-3 mb-4"
        >
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                <span>{{ errorCalendario }}</span>
            </div>
            <button
                class="btn btn-outline-danger btn-sm"
                @click="fetchCalendario"
            >
                <i class="bi bi-arrow-clockwise me-1"></i>Reintentar
            </button>
        </div>

        <!-- Lista de Publicaciones Oficiales del Mes -->
        <div class="row g-3">
            <!-- ESTADO DE CARGA -->
            <div v-if="loadingCalendario" class="col-12">
                <div
                    class="card shadow-sm rounded-3 p-5 text-muted border-0 text-center"
                >
                    <div
                        class="spinner-border text-primary spinner-border-sm me-2"
                        role="status"
                    ></div>
                    <span
                        >Cargando convocatorias, actividades y avisos del
                        mes...</span
                    >
                </div>
            </div>

            <!-- DATOS -->
            <template v-else-if="itemsVisibles.length > 0">
                <div
                    v-for="item in itemsVisibles"
                    :key="item.id"
                    class="col-md-6 col-lg-4"
                >
                    <div
                        class="card shadow-sm rounded-3 h-100 border-top d-flex flex-column border-0 border-4"
                        :class="getCardBorderClass(item.tipo)"
                    >
                        <div
                            class="card-body p-4 d-flex flex-column flex-grow-1"
                        >
                            <!-- Categoría -->
                            <div class="mb-2">
                                <span
                                    class="badge"
                                    :class="getBadgeClass(item.tipo)"
                                >
                                    <i
                                        :class="getBadgeIcon(item.tipo)"
                                        class="me-1"
                                    ></i
                                    >{{ getTipoLabel(item.tipo) }}
                                </span>
                            </div>

                            <!-- Título y Fecha Completa -->
                            <h5 class="fw-bold text-navy mb-2">
                                {{ item.titulo }}
                            </h5>
                            <div class="text-muted small mb-3">
                                <i class="bi bi-calendar-event me-1"></i
                                >{{
                                    formatFullDate(
                                        item.fecha_efectiva ||
                                            item.fecha_evento ||
                                            item.fecha_publicacion,
                                    )
                                }}
                            </div>

                            <!-- Botón Ver Detalle -->
                            <div class="pt-3 border-top mt-auto">
                                <button
                                    type="button"
                                    class="btn btn-outline-primary btn-sm w-100 d-flex align-items-center justify-content-center gap-1.5 fw-semibold py-2"
                                    @click="abrirDetalle(item)"
                                >
                                    <i class="bi bi-eye" aria-hidden="true"></i>
                                    <span>Ver Detalle</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </template>

            <!-- ESTADO VACÍO -->
            <div v-else class="col-12">
                <div class="card shadow-sm rounded-3 border-0">
                    <EstadoVacio
                        icono="bi-calendar-x"
                        titulo="Sin publicaciones programadas"
                        :mensaje="`No se registran convocatorias, actividades ni avisos aprobados en ${nombresMeses[mesActual - 1]} de ${anoActual}.`"
                    />
                </div>
            </div>
        </div>

        <!-- MODAL DE DETALLE COMPLETO -->
        <div
            v-if="itemSeleccionado"
            class="modal-backdrop-custom"
            @click.self="itemSeleccionado = null"
        >
            <div class="modal-dialog-custom shadow-lg" style="max-width: 620px">
                <div
                    class="modal-header border-bottom pb-2 mb-3 d-flex justify-content-between align-items-start"
                >
                    <div class="pe-3">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span
                                class="badge"
                                :class="getBadgeClass(itemSeleccionado.tipo)"
                            >
                                <i
                                    :class="getBadgeIcon(itemSeleccionado.tipo)"
                                    class="me-1"
                                ></i
                                >{{ getTipoLabel(itemSeleccionado.tipo) }}
                            </span>
                            <span
                                class="fw-bold fs-6"
                                :class="
                                    getDateColorClass(itemSeleccionado.tipo)
                                "
                            >
                                {{
                                    formatDay(
                                        itemSeleccionado.fecha_efectiva ||
                                            itemSeleccionado.fecha_evento ||
                                            itemSeleccionado.fecha_publicacion,
                                    )
                                }}
                            </span>
                        </div>
                        <h5 class="modal-title fw-bold text-navy mb-0">
                            {{ itemSeleccionado.titulo }}
                        </h5>
                    </div>
                    <button
                        type="button"
                        class="btn-close"
                        aria-label="Cerrar"
                        @click="itemSeleccionado = null"
                    ></button>
                </div>

                <div class="modal-body p-0">
                    <!-- Fecha completa -->
                    <div class="text-muted small mb-3">
                        <i class="bi bi-calendar-event me-1"></i
                        >{{
                            formatFullDate(
                                itemSeleccionado.fecha_efectiva ||
                                    itemSeleccionado.fecha_evento ||
                                    itemSeleccionado.fecha_publicacion,
                            )
                        }}
                    </div>

                    <!-- Contenido Completo -->
                    <div
                        class="text-secondary mb-3"
                        style="line-height: 1.6; white-space: pre-line"
                    >
                        {{ itemSeleccionado.contenido }}
                    </div>

                    <!-- Horario y Lugar (si existen) -->
                    <div
                        v-if="
                            itemSeleccionado.hora_evento ||
                            itemSeleccionado.lugar_evento
                        "
                        class="bg-light p-3 rounded-3 small mb-3 border"
                    >
                        <div
                            v-if="itemSeleccionado.hora_evento"
                            class="mb-1 text-secondary"
                        >
                            <i class="bi bi-clock text-primary me-2"></i
                            ><strong>Hora:</strong>
                            {{ itemSeleccionado.hora_evento }}
                        </div>
                        <div
                            v-if="itemSeleccionado.lugar_evento"
                            class="text-secondary"
                        >
                            <i class="bi bi-geo-alt text-danger me-2"></i
                            ><strong>Lugar:</strong>
                            {{ itemSeleccionado.lugar_evento }}
                        </div>
                    </div>

                    <!-- Orden del Día (si existe) -->
                    <div v-if="itemSeleccionado.orden_del_dia" class="mb-3">
                        <strong class="small text-secondary d-block mb-1">
                            <i class="bi bi-list-ol me-1 text-primary"></i>Orden
                            del Día:
                        </strong>
                        <div
                            class="small text-dark font-sans bg-light p-3 rounded-3 border"
                            style="white-space: pre-line; line-height: 1.6"
                        >
                            {{ itemSeleccionado.orden_del_dia }}
                        </div>
                    </div>
                </div>

                <div
                    class="modal-footer border-top pt-3 mt-3 d-flex justify-content-end"
                >
                    <button
                        type="button"
                        class="btn btn-secondary btn-sm px-4"
                        @click="itemSeleccionado = null"
                    >
                        Cerrar
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue';
import EstadoVacio from '@/components/EstadoVacio.vue';
import { api } from '@/stores/auth';

const nombresMeses = [
    'Enero',
    'Febrero',
    'Marzo',
    'Abril',
    'Mayo',
    'Junio',
    'Julio',
    'Agosto',
    'Septiembre',
    'Octubre',
    'Noviembre',
    'Diciembre',
];

const mesActual = ref(new Date().getMonth() + 1);
const anoActual = ref(new Date().getFullYear());
const convocatorias = ref<any[]>([]);
const filtroTipo = ref<'todos' | 'convocatoria' | 'actividad' | 'comunicado'>(
    'todos',
);
const loadingCalendario = ref(true);
const errorCalendario = ref('');
const itemSeleccionado = ref<any | null>(null);

const abrirDetalle = (item: any) => {
    itemSeleccionado.value = item;
};

const fetchCalendario = async () => {
    loadingCalendario.value = true;
    errorCalendario.value = '';

    try {
        const res = await api.get('/api/avisos/calendario', {
            params: {
                month: mesActual.value,
                year: anoActual.value,
            },
        });
        convocatorias.value = res.data.convocatorias || res.data.items || [];
    } catch (err: any) {
        console.error(err);
        errorCalendario.value =
            err.response?.data?.message ||
            'Error al conectar para obtener el calendario.';
    } finally {
        loadingCalendario.value = false;
    }
};

const itemsFiltradosCount = computed(() => {
    const list = convocatorias.value;

    return {
        todos: list.length,
        convocatoria: list.filter((i) => i.tipo === 'convocatoria').length,
        actividad: list.filter((i) => i.tipo === 'actividad').length,
        comunicado: list.filter(
            (i) => i.tipo === 'comunicado' || i.tipo === 'aviso',
        ).length,
    };
});

const itemsVisibles = computed(() => {
    let list = [...convocatorias.value];

    if (filtroTipo.value === 'comunicado') {
        list = list.filter(
            (i) => i.tipo === 'comunicado' || i.tipo === 'aviso',
        );
    } else if (filtroTipo.value !== 'todos') {
        list = list.filter((i) => i.tipo === filtroTipo.value);
    }

    // Los comunicados y avisos más recientes siempre se ubican primero (DESC)
    return list.sort((a, b) => {
        const fechaA = new Date(
            a.fecha_efectiva ||
                a.fecha_evento ||
                a.fecha_publicacion ||
                a.created_at ||
                0,
        ).getTime();
        const fechaB = new Date(
            b.fecha_efectiva ||
                b.fecha_evento ||
                b.fecha_publicacion ||
                b.created_at ||
                0,
        ).getTime();

        if (fechaB !== fechaA) {
            return fechaB - fechaA;
        }

        return (b.id || 0) - (a.id || 0);
    });
});

const cambiarMes = (delta: number) => {
    mesActual.value += delta;

    if (mesActual.value > 12) {
        mesActual.value = 1;
        anoActual.value++;
    } else if (mesActual.value < 1) {
        mesActual.value = 12;
        anoActual.value--;
    }

    fetchCalendario();
};

const formatDay = (dateStr?: string) => {
    if (!dateStr) {
        return '';
    }

    const cleanDate = dateStr.includes('T')
        ? dateStr.split('T')[0]
        : dateStr.substring(0, 10);
    const parts = cleanDate.split('-');

    if (parts.length === 3) {
        const y = Number.parseInt(parts[0], 10);
        const m = Number.parseInt(parts[1], 10) - 1;
        const d = Number.parseInt(parts[2], 10);
        const dateObj = new Date(y, m, d);

        return dateObj
            .toLocaleDateString('es-BO', { weekday: 'short', day: '2-digit' })
            .toUpperCase();
    }

    return cleanDate;
};

const formatFullDate = (dateStr?: string) => {
    if (!dateStr) {
        return 'Fecha por confirmar';
    }

    const cleanDate = dateStr.includes('T')
        ? dateStr.split('T')[0]
        : dateStr.substring(0, 10);
    const parts = cleanDate.split('-');

    if (parts.length === 3) {
        const y = Number.parseInt(parts[0], 10);
        const m = Number.parseInt(parts[1], 10) - 1;
        const d = Number.parseInt(parts[2], 10);
        const dateObj = new Date(y, m, d);

        return dateObj.toLocaleDateString('es-BO', {
            day: 'numeric',
            month: 'long',
            year: 'numeric',
        });
    }

    return cleanDate;
};

const getTipoLabel = (tipo: string) => {
    switch (tipo) {
        case 'convocatoria':
            return 'Convocatoria a Asamblea';
        case 'actividad':
            return 'Actividad Gremial';
        default:
            return 'Aviso / Comunicado Oficial';
    }
};

const getBadgeIcon = (tipo: string) => {
    switch (tipo) {
        case 'convocatoria':
            return 'bi-people-fill';
        case 'actividad':
            return 'bi-calendar-check-fill';
        default:
            return 'bi-megaphone-fill';
    }
};

const getBadgeClass = (tipo: string) => {
    switch (tipo) {
        case 'convocatoria':
            return 'bg-primary text-white';
        case 'actividad':
            return 'bg-success text-white';
        default:
            return 'bg-warning text-dark';
    }
};

const getCardBorderClass = (tipo: string) => {
    switch (tipo) {
        case 'convocatoria':
            return 'border-primary';
        case 'actividad':
            return 'border-success';
        default:
            return 'border-warning';
    }
};

const getDateColorClass = (tipo: string) => {
    switch (tipo) {
        case 'convocatoria':
            return 'text-primary';
        case 'actividad':
            return 'text-success';
        default:
            return 'text-warning-emphasis';
    }
};

onMounted(fetchCalendario);
</script>

<style scoped>
.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.btn-navy {
    background-color: var(--color-primary);
    border-color: var(--color-primary);
}
.btn-navy:hover {
    background-color: var(--color-primary-hover);
    color: #fff;
}
</style>
