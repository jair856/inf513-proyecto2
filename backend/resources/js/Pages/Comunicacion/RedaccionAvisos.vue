<template>
    <div class="container-fluid">
        <div
            class="d-flex justify-content-between align-items-center mb-4 gap-2 flex-wrap"
        >
            <div>
                <h4 class="fw-bold text-navy mb-1">
                    <i class="bi bi-megaphone me-2"></i>Redacción de Comunicados
                    y Convocatorias
                </h4>
                <p class="text-muted small mb-0">
                    Emisión de avisos institucionales para aprobación de
                    Presidente.
                </p>
            </div>

            <button class="btn btn-primary btn-sm" @click="openNuevoModal">
                <i class="bi bi-pencil-square me-1"></i>Nuevo Comunicado o
                Convocatoria
            </button>
        </div>

        <!-- Alerta de Error de Carga -->
        <div
            v-if="errorAvisos"
            class="alert alert-danger d-flex align-items-center justify-content-between p-3 rounded-3 mb-4"
        >
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                <span>{{ errorAvisos }}</span>
            </div>
            <button class="btn btn-outline-danger btn-sm" @click="fetchAvisos">
                <i class="bi bi-arrow-clockwise me-1"></i>Reintentar
            </button>
        </div>

        <!-- Filtros de Avisos -->
        <div class="card shadow-sm rounded-3 mb-3 border-0">
            <div class="card-body p-2.5 p-sm-3">
                <div class="row g-2 align-items-center">
                    <!-- Búsqueda textual -->
                    <div class="col-md-5 col-lg-4 col-xl-4 col-12 flex-grow-1">
                        <div class="input-group input-group-sm">
                            <span
                                class="input-group-text bg-light text-muted border-end-0"
                                ><i class="bi bi-search"></i
                            ></span>
                            <input
                                id="filtro-buscar"
                                type="text"
                                class="form-control border-start-0"
                                v-model="filtroQuery"
                                placeholder="Buscar por título o contenido..."
                                aria-label="Buscar por título o contenido"
                                style="font-size: 0.82rem"
                            />
                            <button
                                v-if="filtroQuery"
                                class="btn btn-outline-secondary"
                                type="button"
                                @click="filtroQuery = ''"
                                title="Limpiar búsqueda"
                            >
                                <i class="bi bi-x"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Filtro Tipo -->
                    <div class="col-sm-6 col-md-2 col-xl-auto col-12">
                        <div class="input-group input-group-sm">
                            <span
                                class="input-group-text bg-light text-muted border-end-0"
                            >
                                <i class="bi bi-funnel"></i>
                            </span>
                            <select
                                id="filtro-tipo"
                                v-model="filtroTipo"
                                class="form-select form-select-sm border-start-0"
                                style="font-size: 0.82rem"
                                aria-label="Filtrar por tipo"
                            >
                                <option value="">Todos los tipos</option>
                                <option value="comunicado">Comunicado</option>
                                <option value="convocatoria">
                                    Convocatoria
                                </option>
                                <option value="actividad">Actividad</option>
                            </select>
                        </div>
                    </div>

                    <!-- Filtro Estado -->
                    <div class="col-sm-6 col-md-3 col-xl-auto col-12">
                        <div class="input-group input-group-sm">
                            <span
                                class="input-group-text bg-light text-muted border-end-0"
                            >
                                <i class="bi bi-funnel"></i>
                            </span>
                            <select
                                id="filtro-estado"
                                v-model="filtroEstado"
                                class="form-select form-select-sm border-start-0"
                                style="font-size: 0.82rem"
                                aria-label="Filtrar por estado"
                            >
                                <option value="">Todos los estados</option>
                                <option value="borrador">Borrador</option>
                                <option value="pendiente_aprobacion">
                                    Pendiente de Aprobación
                                </option>
                                <option value="publicado">
                                    Publicado Oficialmente
                                </option>
                                <option value="devuelto">
                                    Devuelto con Observaciones
                                </option>
                            </select>
                        </div>
                    </div>

                    <!-- Filtro Acción -->
                    <div class="col-sm-6 col-md-3 col-xl-auto col-12">
                        <div class="input-group input-group-sm">
                            <span
                                class="input-group-text bg-light text-muted border-end-0"
                            >
                                <i class="bi bi-funnel"></i>
                            </span>
                            <select
                                id="filtro-accion"
                                v-model="filtroAccion"
                                class="form-select form-select-sm border-start-0"
                                style="font-size: 0.82rem"
                                aria-label="Filtrar por acción"
                            >
                                <option value="">Todas las acciones</option>
                                <option value="editar">Requiere Edición</option>
                                <option value="solo_lectura">
                                    Solo Lectura / Enviado
                                </option>
                            </select>
                        </div>
                    </div>

                    <!-- Botón Limpiar Filtros -->
                    <div class="col-sm-auto ms-sm-auto col-12">
                        <button
                            type="button"
                            class="btn btn-outline-secondary btn-sm px-3 d-inline-flex align-items-center justify-content-center gap-1.5 w-100 w-sm-auto"
                            style="
                                min-height: 31px;
                                font-size: 0.82rem;
                                white-space: nowrap;
                            "
                            :disabled="!hayFiltrosActivos"
                            @click="limpiarFiltros"
                            title="Limpiar"
                        >
                            <i class="bi bi-arrow-counterclockwise"></i>
                            <span>Limpiar</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lista de Avisos de Secretaría General -->
        <div class="card shadow-sm rounded-3 border-0">
            <div
                class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center gap-2 flex-wrap"
            >
                <div class="d-flex align-items-center gap-2">
                    <h6 class="fw-bold text-secondary mb-0">
                        Bandeja de Redacción y Estado de Avisos
                    </h6>
                    <span
                        v-if="!loadingAvisos"
                        class="badge bg-light text-secondary border"
                    >
                        {{ avisosFiltrados.length }}
                        {{ avisosFiltrados.length === 1 ? 'aviso' : 'avisos' }}
                        <template v-if="hayFiltrosActivos">
                            (de {{ avisos.length }})</template
                        >
                    </span>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table
                        class="table-hover mb-0 tabla-tarjetas table align-middle"
                    >
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3" style="width: 110px">Tipo</th>
                                <th style="min-width: 220px">
                                    Título y Contenido
                                </th>
                                <th style="width: 140px; white-space: nowrap">
                                    Fecha Evento / Pub.
                                </th>
                                <th class="text-center" style="width: 135px">
                                    Estado
                                </th>
                                <th class="text-center" style="width: 155px">
                                    Observación
                                </th>
                                <th
                                    class="pe-3 text-center"
                                    style="width: 115px; white-space: nowrap"
                                >
                                    Acciones
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- ESTADO DE CARGA -->
                            <tr v-if="loadingAvisos">
                                <td colspan="6" class="py-5 text-center">
                                    <div
                                        class="spinner-border text-primary spinner-border-sm me-2"
                                        role="status"
                                    ></div>
                                    <span class="text-muted small"
                                        >Cargando comunicados y
                                        convocatorias...</span
                                    >
                                </td>
                            </tr>

                            <!-- DATOS -->
                            <tr
                                v-else-if="avisosFiltrados.length > 0"
                                v-for="a in avisosFiltrados"
                                :key="a.id"
                            >
                                <td
                                    class="ps-3"
                                    data-label="Tipo"
                                    style="white-space: nowrap"
                                >
                                    <span
                                        class="badge"
                                        :class="getTipoBadgeClass(a.tipo)"
                                    >
                                        {{ getTipoLabel(a.tipo) }}
                                    </span>
                                </td>
                                <td data-label="Título">
                                    <div
                                        class="d-flex flex-column align-items-end align-items-md-start"
                                    >
                                        <div
                                            class="fw-semibold text-dark small mb-1"
                                            style="word-break: break-word"
                                        >
                                            {{ a.titulo }}
                                        </div>
                                        <button
                                            type="button"
                                            class="btn btn-outline-primary btn-sm py-0.5 px-2 d-inline-flex align-items-center gap-1"
                                            style="
                                                font-size: 0.77rem;
                                                min-height: 26px;
                                                white-space: nowrap;
                                            "
                                            @click="avisoContenido = a"
                                            title="Ver contenido del aviso en ventana"
                                        >
                                            <i class="bi bi-eye"></i>
                                            <span>Ver contenido</span>
                                        </button>
                                    </div>
                                </td>
                                <td
                                    class="small"
                                    data-label="Fecha"
                                    style="white-space: nowrap"
                                >
                                    <span
                                        v-if="
                                            a.fecha_efectiva ||
                                            a.fecha_evento ||
                                            a.fecha_publicacion
                                        "
                                    >
                                        <i class="bi bi-calendar3 me-1"></i
                                        >{{
                                            formatDate(
                                                a.fecha_efectiva ||
                                                    a.fecha_evento ||
                                                    a.fecha_publicacion,
                                            )
                                        }}
                                    </span>
                                    <span v-else class="text-muted">-</span>
                                </td>
                                <td data-label="Estado" class="text-center">
                                    <span
                                        class="badge badge-estado text-center"
                                        :class="estadoBadgeClass(a.estado)"
                                    >
                                        <template
                                            v-if="a.estado === 'publicado'"
                                        >
                                            <span>Publicado</span
                                            ><br
                                                class="d-none d-md-inline"
                                            /><span class="d-inline d-md-none"
                                                >&nbsp;</span
                                            ><span>Oficialmente</span>
                                        </template>
                                        <template
                                            v-else-if="
                                                a.estado ===
                                                'pendiente_aprobacion'
                                            "
                                        >
                                            <span>Pendiente de</span
                                            ><br
                                                class="d-none d-md-inline"
                                            /><span class="d-inline d-md-none"
                                                >&nbsp;</span
                                            ><span>Aprobación</span>
                                        </template>
                                        <template
                                            v-else-if="a.estado === 'devuelto'"
                                        >
                                            <span>Devuelto con</span
                                            ><br
                                                class="d-none d-md-inline"
                                            /><span class="d-inline d-md-none"
                                                >&nbsp;</span
                                            ><span>Observaciones</span>
                                        </template>
                                        <template
                                            v-else-if="a.estado === 'borrador'"
                                        >
                                            <span>Borrador</span>
                                        </template>
                                        <template v-else>
                                            {{ estadoLabel(a.estado) }}
                                        </template>
                                    </span>
                                </td>
                                <td
                                    class="text-center"
                                    data-label="Observación"
                                >
                                    <button
                                        v-if="a.observacion"
                                        type="button"
                                        class="btn btn-outline-danger btn-sm py-0.5 px-2 d-inline-flex align-items-center gap-1"
                                        style="
                                            font-size: 0.77rem;
                                            min-height: 26px;
                                        "
                                        @click="avisoObservacion = a"
                                        title="Ver observación de Presidente en ventana"
                                    >
                                        <i
                                            class="bi bi-exclamation-circle-fill"
                                        ></i>
                                        <span>Ver observación</span>
                                    </button>
                                    <span v-else class="text-muted small"
                                        >-</span
                                    >
                                </td>
                                <td
                                    class="pe-3 celda-acciones text-center"
                                    data-label="Acciones"
                                    style="white-space: nowrap"
                                >
                                    <button
                                        v-if="
                                            a.estado === 'borrador' ||
                                            a.estado === 'devuelto'
                                        "
                                        class="btn btn-outline-primary btn-sm px-3 py-1"
                                        style="min-width: 96px"
                                        title="Editar y enviar a aprobación"
                                        @click="openEditarModal(a)"
                                    >
                                        <i class="bi bi-pencil me-1"></i>Editar
                                    </button>
                                    <span
                                        v-else
                                        class="badge bg-light text-secondary px-2 py-1.5 border"
                                        style="font-weight: 500"
                                    >
                                        <i
                                            class="bi bi-check2-all text-success me-1"
                                        ></i
                                        >Enviado
                                    </span>
                                </td>
                            </tr>

                            <!-- ESTADO VACÍO CUANDO NO HAY NINGÚN AVISO REGISTRADO -->
                            <tr v-else-if="avisos.length === 0">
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

                            <!-- ESTADO VACÍO CUANDO LOS FILTROS NO ARROJAN RESULTADOS -->
                            <tr v-else>
                                <td colspan="6" class="p-0 border-0">
                                    <EstadoVacio
                                        icono="bi-search"
                                        titulo="Sin resultados coincidentes"
                                        mensaje="No se encontraron comunicados o convocatorias que coincidan con los filtros aplicados."
                                        texto-boton="Limpiar"
                                        icono-boton="bi-arrow-counterclockwise"
                                        @accion="limpiarFiltros"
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
                <div
                    class="modal-header border-bottom pb-2 mb-3 d-flex justify-content-between align-items-center"
                >
                    <h5 class="modal-title fw-bold text-primary">
                        {{
                            editandoId
                                ? 'Editar Aviso Devuelto o Borrador'
                                : 'Redactar Nuevo Aviso Oficial'
                        }}
                    </h5>
                    <button
                        type="button"
                        class="btn-close"
                        aria-label="Cerrar"
                        @click="showModal = false"
                    ></button>
                </div>

                <div
                    v-if="formAviso.observacion"
                    class="alert alert-warning py-2 small mb-3"
                >
                    <strong>Observación de Presidente:</strong>
                    {{ formAviso.observacion }}
                </div>

                <form @submit.prevent="handleGuardar">
                    <div class="mb-2 mb-sm-3">
                        <span class="form-label small fw-semibold d-block mb-1"
                            >Tipo de Publicación</span
                        >
                        <div
                            class="row g-1 g-sm-2"
                            role="group"
                            aria-label="Tipo de Publicación"
                        >
                            <div class="col-4">
                                <button
                                    type="button"
                                    class="btn w-100 py-1.5 px-1 d-flex flex-column flex-sm-row align-items-center justify-content-center gap-1 text-center"
                                    style="font-size: 0.76rem; min-height: 34px"
                                    :class="
                                        formAviso.tipo === 'comunicado'
                                            ? 'btn-primary'
                                            : 'btn-outline-secondary'
                                    "
                                    :disabled="!!editandoId"
                                    @click="formAviso.tipo = 'comunicado'"
                                >
                                    <i
                                        class="bi bi-megaphone"
                                        aria-hidden="true"
                                    ></i>
                                    <span class="text-truncate"
                                        >Comunicado</span
                                    >
                                </button>
                            </div>
                            <div class="col-4">
                                <button
                                    type="button"
                                    class="btn w-100 py-1.5 px-1 d-flex flex-column flex-sm-row align-items-center justify-content-center gap-1 text-center"
                                    style="font-size: 0.76rem; min-height: 34px"
                                    :class="
                                        formAviso.tipo === 'convocatoria'
                                            ? 'btn-primary'
                                            : 'btn-outline-secondary'
                                    "
                                    :disabled="!!editandoId"
                                    @click="formAviso.tipo = 'convocatoria'"
                                >
                                    <i
                                        class="bi bi-people"
                                        aria-hidden="true"
                                    ></i>
                                    <span class="text-truncate"
                                        >Convocatoria</span
                                    >
                                </button>
                            </div>
                            <div class="col-4">
                                <button
                                    type="button"
                                    class="btn w-100 py-1.5 px-1 d-flex flex-column flex-sm-row align-items-center justify-content-center gap-1 text-center"
                                    style="font-size: 0.76rem; min-height: 34px"
                                    :class="
                                        formAviso.tipo === 'actividad'
                                            ? 'btn-primary'
                                            : 'btn-outline-secondary'
                                    "
                                    :disabled="!!editandoId"
                                    @click="formAviso.tipo = 'actividad'"
                                >
                                    <i
                                        class="bi bi-calendar-event"
                                        aria-hidden="true"
                                    ></i>
                                    <span class="text-truncate">Actividad</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="mb-2 mb-sm-3">
                        <label
                            for="redaccion-titulo"
                            class="form-label small fw-semibold mb-1"
                            >Título del Aviso</label
                        >
                        <input
                            id="redaccion-titulo"
                            type="text"
                            class="form-control form-control-sm"
                            v-model="formAviso.titulo"
                            required
                            placeholder="Título claro y oficial"
                        />
                    </div>

                    <div class="mb-2 mb-sm-3">
                        <label
                            for="redaccion-contenido"
                            class="form-label small fw-semibold mb-1"
                            >Contenido Principal</label
                        >
                        <textarea
                            id="redaccion-contenido"
                            class="form-control form-control-sm"
                            rows="2"
                            v-model="formAviso.contenido"
                            required
                            placeholder="Texto informativo de la publicación..."
                        ></textarea>
                    </div>

                    <!-- Campos específicos para Convocatoria a Asamblea -->
                    <div
                        v-if="formAviso.tipo === 'convocatoria'"
                        class="p-2 p-sm-3 bg-light rounded-3 mb-2 mb-sm-3 border"
                    >
                        <h6 class="fw-bold small text-primary mb-2">
                            <i class="bi bi-people-fill me-1"></i>Datos de la
                            Convocatoria a Asamblea
                        </h6>
                        <div class="row g-2 mb-2">
                            <div class="col-md-4">
                                <label
                                    for="redaccion-fecha-evento"
                                    class="form-label small fw-semibold"
                                    >Fecha del Evento</label
                                >
                                <input
                                    id="redaccion-fecha-evento"
                                    type="date"
                                    class="form-control form-control-sm"
                                    v-model="formAviso.fecha_evento"
                                    required
                                    :min="FECHA_MINIMA"
                                    @click="abrirSelectorFecha"
                                />
                            </div>
                            <div class="col-md-4">
                                <label
                                    for="redaccion-hora-evento"
                                    class="form-label small fw-semibold"
                                    >Hora de Inicio</label
                                >
                                <input
                                    id="redaccion-hora-evento"
                                    type="text"
                                    class="form-control form-control-sm"
                                    v-model="formAviso.hora_evento"
                                    required
                                    placeholder="Ej: 18:30 hrs"
                                />
                            </div>
                            <div class="col-md-4">
                                <label
                                    for="redaccion-lugar-evento"
                                    class="form-label small fw-semibold"
                                    >Lugar de Reunión</label
                                >
                                <input
                                    id="redaccion-lugar-evento"
                                    type="text"
                                    class="form-control form-control-sm"
                                    v-model="formAviso.lugar_evento"
                                    required
                                    placeholder="Ej: Auditorio FICH"
                                />
                            </div>
                        </div>

                        <div class="mb-0">
                            <label
                                for="redaccion-orden-del-dia"
                                class="form-label small fw-semibold"
                                >Orden del Día</label
                            >
                            <textarea
                                id="redaccion-orden-del-dia"
                                class="form-control form-control-sm"
                                rows="2"
                                v-model="formAviso.orden_del_dia"
                                required
                                placeholder="1. Control de asistencia...&#10;2. Informe de gestión...&#10;3. Varios..."
                            ></textarea>
                        </div>
                    </div>

                    <!-- Campos específicos para Actividad Institucional -->
                    <div
                        v-else-if="formAviso.tipo === 'actividad'"
                        class="p-2 p-sm-3 bg-light rounded-3 mb-2 mb-sm-3 border"
                    >
                        <h6 class="fw-bold small text-success mb-2">
                            <i class="bi bi-calendar-check me-1"></i>Datos de la
                            Actividad Institucional / Gremial
                        </h6>
                        <div class="row g-2 mb-0">
                            <div class="col-md-4">
                                <label
                                    for="redaccion-actividad-fecha"
                                    class="form-label small fw-semibold"
                                    >Fecha de la Actividad</label
                                >
                                <input
                                    id="redaccion-actividad-fecha"
                                    type="date"
                                    class="form-control form-control-sm"
                                    v-model="formAviso.fecha_evento"
                                    required
                                    :min="FECHA_MINIMA"
                                    @click="abrirSelectorFecha"
                                />
                            </div>
                            <div class="col-md-4">
                                <label
                                    for="redaccion-actividad-hora"
                                    class="form-label small fw-semibold"
                                    >Hora (Opcional)</label
                                >
                                <input
                                    id="redaccion-actividad-hora"
                                    type="text"
                                    class="form-control form-control-sm"
                                    v-model="formAviso.hora_evento"
                                    placeholder="Ej: 10:00 hrs"
                                />
                            </div>
                            <div class="col-md-4">
                                <label
                                    for="redaccion-actividad-lugar"
                                    class="form-label small fw-semibold"
                                    >Lugar / Ubicación</label
                                >
                                <input
                                    id="redaccion-actividad-lugar"
                                    type="text"
                                    class="form-control form-control-sm"
                                    v-model="formAviso.lugar_evento"
                                    placeholder="Ej: Campus FICH - Cancha Polifuncional"
                                />
                            </div>
                        </div>
                    </div>

                    <!-- Campos para Comunicado / Aviso Oficial -->
                    <div
                        v-else
                        class="p-2 p-sm-3 bg-light rounded-3 mb-2 mb-sm-3 border"
                    >
                        <div class="row g-2 mb-0">
                            <div class="col-md-6">
                                <label
                                    for="redaccion-fecha-programada"
                                    class="form-label small fw-semibold"
                                    >Fecha Programada / Efectiva
                                    (Opcional)</label
                                >
                                <input
                                    id="redaccion-fecha-programada"
                                    type="date"
                                    class="form-control form-control-sm"
                                    v-model="formAviso.fecha_evento"
                                    :min="FECHA_MINIMA"
                                    @click="abrirSelectorFecha"
                                />
                                <span
                                    class="small text-muted d-block mt-1"
                                    style="font-size: 0.75rem"
                                    >Si se deja vacío, se publicará al ser
                                    aprobado por Presidente.</span
                                >
                            </div>
                        </div>
                    </div>

                    <div
                        class="alert alert-info py-1.5 px-2.5 small mb-2 mb-sm-3"
                        style="font-size: 0.78rem"
                    >
                        <i class="bi bi-info-circle me-1"></i>
                        Requiere aprobación del Presidente antes de figurar en
                        el Calendario y portal docente.
                    </div>

                    <div
                        class="d-flex justify-content-end gap-2 mt-3 flex-wrap"
                    >
                        <button
                            type="button"
                            class="btn btn-secondary btn-sm"
                            @click="showModal = false"
                        >
                            Cancelar
                        </button>
                        <button
                            v-if="!editandoId"
                            type="button"
                            class="btn btn-outline-secondary btn-sm"
                            @click="handleGuardarBorrador"
                            :disabled="loading"
                        >
                            Guardar Borrador
                        </button>
                        <button
                            type="submit"
                            class="btn btn-primary btn-sm"
                            :disabled="loading"
                        >
                            <span
                                v-if="loading"
                                class="spinner-border spinner-border-sm me-1"
                            ></span>
                            Enviar a Aprobación
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal: Ver Contenido Completo del Aviso -->
        <div
            v-if="avisoContenido"
            class="modal-backdrop-custom"
            role="dialog"
            aria-modal="true"
            aria-labelledby="modal-contenido-titulo"
        >
            <div class="modal-dialog-custom shadow-lg" style="max-width: 600px">
                <div
                    class="modal-header border-bottom pb-2 mb-3 d-flex justify-content-between align-items-center"
                >
                    <div class="d-flex align-items-center gap-2">
                        <h5
                            id="modal-contenido-titulo"
                            class="modal-title fw-bold text-navy mb-0"
                        >
                            Contenido del Aviso
                        </h5>
                        <span
                            class="badge"
                            :class="getTipoBadgeClass(avisoContenido.tipo)"
                        >
                            {{ getTipoLabel(avisoContenido.tipo) }}
                        </span>
                    </div>
                    <button
                        type="button"
                        class="btn-close"
                        aria-label="Cerrar"
                        @click="avisoContenido = null"
                    ></button>
                </div>

                <div class="modal-body p-0">
                    <!-- Título del Aviso -->
                    <div class="mb-3">
                        <span class="small text-muted fw-semibold d-block mb-1"
                            >Título:</span
                        >
                        <div
                            class="fw-bold text-dark fs-6 p-2.5 bg-light rounded-2 border"
                        >
                            {{ avisoContenido.titulo }}
                        </div>
                    </div>

                    <!-- Contenido del Aviso -->
                    <div class="mb-3">
                        <span class="small text-muted fw-semibold d-block mb-1"
                            >Contenido Principal:</span
                        >
                        <div
                            class="p-3 bg-light rounded-3 text-dark border"
                            style="
                                max-height: 260px;
                                overflow-y: auto;
                                white-space: pre-wrap;
                                word-break: break-word;
                                line-height: 1.5;
                            "
                        >
                            {{ avisoContenido.contenido }}
                        </div>
                    </div>

                    <!-- Datos adicionales de evento si existen -->
                    <div
                        v-if="
                            avisoContenido.lugar_evento ||
                            avisoContenido.hora_evento ||
                            avisoContenido.fecha_evento ||
                            avisoContenido.fecha_efectiva
                        "
                        class="bg-light p-3 rounded-3 mb-3 border"
                    >
                        <h6 class="fw-bold small text-navy mb-2">
                            <i class="bi bi-geo-alt me-1"></i>Detalles del
                            Evento
                        </h6>
                        <div class="row g-2 small">
                            <div
                                v-if="
                                    avisoContenido.fecha_evento ||
                                    avisoContenido.fecha_efectiva
                                "
                                class="col-sm-6"
                            >
                                <span class="text-muted d-block">Fecha:</span>
                                <strong
                                    ><i class="bi bi-calendar3 me-1"></i
                                    >{{
                                        formatDate(
                                            avisoContenido.fecha_evento ||
                                                avisoContenido.fecha_efectiva,
                                        )
                                    }}</strong
                                >
                            </div>
                            <div
                                v-if="avisoContenido.hora_evento"
                                class="col-sm-6"
                            >
                                <span class="text-muted d-block">Hora:</span>
                                <strong
                                    ><i class="bi bi-clock me-1"></i
                                    >{{ avisoContenido.hora_evento }}</strong
                                >
                            </div>
                            <div
                                v-if="avisoContenido.lugar_evento"
                                class="mt-1 col-12"
                            >
                                <span class="text-muted d-block">Lugar:</span>
                                <strong
                                    ><i class="bi bi-building me-1"></i
                                    >{{ avisoContenido.lugar_evento }}</strong
                                >
                            </div>
                        </div>
                    </div>

                    <!-- Orden del día si existe -->
                    <div v-if="avisoContenido.orden_del_dia" class="mb-3">
                        <span class="small text-muted fw-semibold d-block mb-1"
                            ><i class="bi bi-list-ol me-1"></i>Orden del
                            Día:</span
                        >
                        <div
                            class="p-3 bg-light rounded-3 text-dark small border"
                            style="
                                white-space: pre-wrap;
                                word-break: break-word;
                                max-height: 160px;
                                overflow-y: auto;
                            "
                        >
                            {{ avisoContenido.orden_del_dia }}
                        </div>
                    </div>
                </div>

                <div
                    class="modal-footer border-top pt-3 mt-3 d-flex justify-content-end gap-2"
                >
                    <button
                        type="button"
                        class="btn btn-secondary btn-sm"
                        @click="avisoContenido = null"
                    >
                        Cerrar
                    </button>
                    <button
                        v-if="
                            avisoContenido.estado === 'borrador' ||
                            avisoContenido.estado === 'devuelto'
                        "
                        type="button"
                        class="btn btn-primary btn-sm"
                        @click="editarDesdeModal(avisoContenido)"
                    >
                        <i class="bi bi-pencil me-1"></i>Editar Aviso
                    </button>
                </div>
            </div>
        </div>

        <!-- Modal: Ver Observación de Presidente -->
        <div
            v-if="avisoObservacion"
            class="modal-backdrop-custom"
            role="dialog"
            aria-modal="true"
            aria-labelledby="modal-observacion-titulo"
        >
            <div class="modal-dialog-custom shadow-lg" style="max-width: 540px">
                <div
                    class="modal-header border-bottom pb-2 mb-3 d-flex justify-content-between align-items-center"
                >
                    <div class="d-flex align-items-center gap-2">
                        <i
                            class="bi bi-exclamation-triangle-fill text-danger fs-5"
                        ></i>
                        <h5
                            id="modal-observacion-titulo"
                            class="modal-title fw-bold text-danger mb-0"
                        >
                            Observación de Presidente
                        </h5>
                    </div>
                    <button
                        type="button"
                        class="btn-close"
                        aria-label="Cerrar"
                        @click="avisoObservacion = null"
                    ></button>
                </div>

                <div class="modal-body p-0">
                    <div class="mb-3">
                        <span class="small text-muted fw-semibold d-block mb-1"
                            >Aviso Correspondiente:</span
                        >
                        <div
                            class="fw-semibold text-dark p-2 bg-light rounded-2 small border"
                        >
                            {{ avisoObservacion.titulo }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <span class="small text-muted fw-semibold d-block mb-1"
                            >Detalle de la Observación / Motivo de
                            Devolución:</span
                        >
                        <div
                            class="p-3 bg-danger-subtle border-danger-subtle rounded-3 text-danger-emphasis small border"
                            style="
                                white-space: pre-wrap;
                                word-break: break-word;
                                line-height: 1.5;
                                max-height: 250px;
                                overflow-y: auto;
                            "
                        >
                            <i class="bi bi-chat-left-quote-fill me-1"></i
                            >{{ avisoObservacion.observacion }}
                        </div>
                    </div>
                </div>

                <div
                    class="modal-footer border-top pt-3 mt-3 d-flex justify-content-end gap-2"
                >
                    <button
                        type="button"
                        class="btn btn-secondary btn-sm"
                        @click="avisoObservacion = null"
                    >
                        Cerrar
                    </button>
                    <button
                        v-if="
                            avisoObservacion.estado === 'borrador' ||
                            avisoObservacion.estado === 'devuelto'
                        "
                        type="button"
                        class="btn btn-primary btn-sm"
                        @click="editarDesdeModal(avisoObservacion)"
                    >
                        <i class="bi bi-pencil me-1"></i>Corregir Aviso
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue';
import EstadoVacio from '@/components/EstadoVacio.vue';
import { avisar } from '@/composables/useAviso';
import { FECHA_MINIMA, abrirSelectorFecha } from '@/composables/useFechas';
import { api } from '@/stores/auth';

const avisos = ref<any[]>([]);
const loadingAvisos = ref(true);
const errorAvisos = ref('');
const showModal = ref(false);
const editandoId = ref<number | null>(null);
const loading = ref(false);
const avisoContenido = ref<any | null>(null);
const avisoObservacion = ref<any | null>(null);

const editarDesdeModal = (aviso: any) => {
    avisoContenido.value = null;
    avisoObservacion.value = null;
    openEditarModal(aviso);
};

// Filtros
const filtroQuery = ref('');
const filtroTipo = ref('');
const filtroEstado = ref('');
const filtroAccion = ref('');

const hayFiltrosActivos = computed(() => {
    return !!(
        filtroQuery.value.trim() ||
        filtroTipo.value ||
        filtroEstado.value ||
        filtroAccion.value
    );
});

const limpiarFiltros = () => {
    filtroQuery.value = '';
    filtroTipo.value = '';
    filtroEstado.value = '';
    filtroAccion.value = '';
};

const avisosFiltrados = computed(() => {
    return avisos.value.filter((a) => {
        // Filtro por tipo
        if (filtroTipo.value && a.tipo !== filtroTipo.value) {
            return false;
        }

        // Filtro por estado
        if (filtroEstado.value && a.estado !== filtroEstado.value) {
            return false;
        }

        // Filtro por acción (editar vs solo lectura / enviado)
        if (filtroAccion.value === 'editar') {
            if (a.estado !== 'borrador' && a.estado !== 'devuelto') {
                return false;
            }
        } else if (filtroAccion.value === 'solo_lectura') {
            if (a.estado === 'borrador' || a.estado === 'devuelto') {
                return false;
            }
        }

        // Filtro por texto en título, contenido, lugar u observaciones
        if (filtroQuery.value.trim()) {
            const q = filtroQuery.value.toLowerCase().trim();
            const matchTitulo = a.titulo?.toLowerCase().includes(q);
            const matchContenido = a.contenido?.toLowerCase().includes(q);
            const matchLugar = a.lugar_evento?.toLowerCase().includes(q);
            const matchObs = a.observacion?.toLowerCase().includes(q);

            if (!matchTitulo && !matchContenido && !matchLugar && !matchObs) {
                return false;
            }
        }

        return true;
    });
});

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
        case 'borrador':
            return 'bg-secondary text-white';
        case 'pendiente_aprobacion':
            return 'bg-warning text-dark';
        case 'devuelto':
            return 'bg-danger text-white';
        case 'publicado':
            return 'bg-success text-white';
        default:
            return 'bg-light text-dark';
    }
};

const estadoLabel = (estado: string) => {
    switch (estado) {
        case 'borrador':
            return 'Borrador';
        case 'pendiente_aprobacion':
            return 'Pendiente de Aprobación';
        case 'devuelto':
            return 'Devuelto con Observaciones';
        case 'publicado':
            return 'Publicado Oficialmente';
        default:
            return estado;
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
        errorAvisos.value =
            err.response?.data?.message ||
            'Error al conectar para obtener los avisos.';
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
        avisar(
            err.response?.data?.message || 'Error al guardar el aviso.',
            'error',
        );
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
        avisar(
            err.response?.data?.message || 'Error al guardar borrador.',
            'error',
        );
    } finally {
        loading.value = false;
    }
};

const getTipoLabel = (tipo: string) => {
    switch (tipo) {
        case 'convocatoria':
            return 'Convocatoria';
        case 'actividad':
            return 'Actividad';
        default:
            return 'Comunicado';
    }
};

const getTipoBadgeClass = (tipo: string) => {
    switch (tipo) {
        case 'convocatoria':
            return 'bg-primary text-white';
        case 'actividad':
            return 'bg-success text-white';
        default:
            return 'bg-warning text-dark';
    }
};

const formatDate = (dateStr: string) => {
    if (!dateStr) {
        return '';
    }

    const clean = dateStr.includes('T')
        ? dateStr.split('T')[0]
        : dateStr.substring(0, 10);
    const parts = clean.split('-');

    if (parts.length === 3) {
        return `${parts[2]}/${parts[1]}/${parts[0]}`;
    }

    return dateStr;
};

onMounted(fetchAvisos);
</script>

<style scoped>
.badge-estado {
    white-space: nowrap;
    font-size: 0.76rem;
    padding: 5px 9px;
    line-height: 1.25;
}

@media (min-width: 768px) {
    .badge-estado {
        white-space: normal;
        display: inline-block;
        text-align: center;
    }
}
</style>
