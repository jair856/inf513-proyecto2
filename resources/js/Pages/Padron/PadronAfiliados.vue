<template>
    <div class="container-fluid">
        <div
            class="d-flex justify-content-between align-items-center mb-4 gap-2 flex-wrap"
        >
            <div>
                <h4 class="fw-bold text-navy mb-1">
                    <i class="bi bi-person-lines-fill me-2"></i>Padrón de
                    Docentes Afiliados
                </h4>
                <p class="text-muted small mb-0">
                    Registro oficial, búsqueda rápida y control de estados de
                    afiliación.
                </p>
            </div>
            <button
                v-if="auth.isSecretarioGeneral"
                class="btn btn-primary btn-sm"
                @click="openRegisterModal"
            >
                <i class="bi bi-person-plus-fill me-1"></i>Registrar Nuevo
                Docente
            </button>
        </div>

        <!-- Buscador Rápido de Docentes -->
        <div
            class="card shadow-sm rounded-3 mb-4 border-0"
            style="overflow: visible !important"
        >
            <div class="card-body p-3" style="overflow: visible !important">
                <div class="row g-2 align-items-center">
                    <div class="col-md-6">
                        <BuscadorDocente
                            ref="buscadorDocenteRef"
                            placeholder="Buscar por nombre o registro..."
                            @select="onDocenteSelected"
                            @clear="fetchDocentes(1)"
                        />
                    </div>
                    <div class="col-md-4">
                        <div
                            class="btn-group btn-group-sm w-100"
                            role="group"
                            aria-label="Filtrar por estado de afiliación"
                        >
                            <button
                                type="button"
                                class="btn"
                                :class="
                                    filtroEstado === ''
                                        ? 'btn-primary'
                                        : 'btn-outline-secondary'
                                "
                                @click="setFiltroEstado('')"
                            >
                                Todos
                            </button>
                            <button
                                type="button"
                                class="btn"
                                :class="
                                    filtroEstado === 'activo'
                                        ? 'btn-primary'
                                        : 'btn-outline-secondary'
                                "
                                @click="setFiltroEstado('activo')"
                            >
                                Activos
                            </button>
                            <button
                                type="button"
                                class="btn"
                                :class="
                                    filtroEstado === 'inactivo'
                                        ? 'btn-primary'
                                        : 'btn-outline-secondary'
                                "
                                @click="setFiltroEstado('inactivo')"
                            >
                                Inactivos
                            </button>
                        </div>
                    </div>
                    <div class="col-md-2 text-md-end">
                        <button
                            class="btn btn-outline-secondary btn-sm w-100"
                            @click="limpiarFiltros"
                            title="Limpiar"
                        >
                            <i class="bi bi-arrow-counterclockwise me-1"></i
                            >Limpiar
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Alerta de nueva cuenta creada -->
        <div
            v-if="nuevoDocenteData"
            class="alert alert-success alert-dismissible fade show"
            role="alert"
        >
            <h6 class="fw-bold mb-1">
                <i class="bi bi-check-circle-fill me-1"></i>Docente Afiliado
                registrado y cuenta de acceso creada
            </h6>
            <div>
                Docente:
                <strong
                    >{{ nuevoDocenteData.docente.nombres }}
                    {{ nuevoDocenteData.docente.apellidos }}</strong
                >
            </div>
            <div>
                Código:
                <strong>{{ nuevoDocenteData.docente.codigo_docente }}</strong>
            </div>
            <div>
                Correo: <strong>{{ nuevoDocenteData.cuenta.email }}</strong>
            </div>
            <small class="text-muted d-block mt-1">
                El CI registrado será su contraseña inicial de acceso.
            </small>
            <button
                type="button"
                class="btn-close"
                aria-label="Cerrar"
                @click="nuevoDocenteData = null"
            ></button>
        </div>

        <!-- Alerta de Error de Carga -->
        <div
            v-if="errorDocentes"
            class="alert alert-danger d-flex align-items-center justify-content-between p-3 rounded-3 mb-4"
        >
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                <span>{{ errorDocentes }}</span>
            </div>
            <button
                class="btn btn-outline-danger btn-sm"
                @click="fetchDocentes(1)"
            >
                <i class="bi bi-arrow-clockwise me-1"></i>Reintentar
            </button>
        </div>

        <!-- Tabla del Padrón -->
        <div class="card shadow-sm rounded-3 border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table
                        class="table-hover mb-0 tabla-tarjetas table align-middle"
                    >
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Nº Registro</th>
                                <th>CI</th>
                                <th>Docente</th>
                                <th>Carrera / Área</th>
                                <th>Contacto</th>
                                <th>Estado Afiliación</th>
                                <th
                                    class="px-2 text-center"
                                    style="width: 120px; white-space: nowrap"
                                    v-if="
                                        auth.isSecretarioGeneral ||
                                        auth.isPresidente
                                    "
                                >
                                    Acciones
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- ESTADO DE CARGA -->
                            <tr v-if="loadingDocentes">
                                <td
                                    :colspan="
                                        auth.isSecretarioGeneral ||
                                        auth.isPresidente
                                            ? 7
                                            : 6
                                    "
                                    class="py-5 text-center"
                                >
                                    <div
                                        class="spinner-border text-primary spinner-border-sm me-2"
                                        role="status"
                                    ></div>
                                    <span class="text-muted small"
                                        >Cargando padrón de docentes...</span
                                    >
                                </td>
                            </tr>

                            <!-- DATOS -->
                            <tr
                                v-else-if="docentes.length > 0"
                                v-for="d in docentes"
                                :key="d.id"
                            >
                                <td
                                    class="ps-3 font-monospace small fw-bold"
                                    data-label="Nº Registro"
                                >
                                    {{ d.codigo_docente }}
                                </td>
                                <td
                                    class="font-monospace small"
                                    data-label="CI"
                                >
                                    {{ d.ci || '-' }}
                                </td>
                                <td data-label="Docente">
                                    <div>
                                        <div class="fw-semibold text-dark">
                                            {{ d.nombres }} {{ d.apellidos }}
                                        </div>
                                        <small class="text-muted">{{
                                            d.email || 'Sin correo'
                                        }}</small>
                                    </div>
                                </td>
                                <td class="small" data-label="Carrera / Área">
                                    {{ d.carrera || '-' }}
                                </td>
                                <td class="small" data-label="Contacto">
                                    <div>
                                        <div v-if="d.celular">
                                            <i
                                                class="bi bi-telephone text-muted me-1"
                                            ></i
                                            >{{ d.celular }}
                                        </div>
                                        <div
                                            v-if="d.direccion"
                                            class="text-muted"
                                            style="font-size: 1rem"
                                        >
                                            <i class="bi bi-geo-alt me-1"></i
                                            >{{ d.direccion }}
                                        </div>
                                        <div
                                            v-if="!d.celular && !d.direccion"
                                            class="text-muted fst-italic"
                                        >
                                            Sin contacto registrado
                                        </div>
                                    </div>
                                </td>
                                <td data-label="Estado Afiliación">
                                    <span
                                        class="badge"
                                        :class="
                                            d.estado === 'activo'
                                                ? 'bg-success'
                                                : 'bg-secondary'
                                        "
                                    >
                                        {{
                                            d.estado === 'activo'
                                                ? 'Activo'
                                                : 'Inactivo'
                                        }}
                                    </span>
                                </td>
                                <td
                                    class="px-2 celda-acciones text-center text-nowrap"
                                    v-if="
                                        auth.isSecretarioGeneral ||
                                        auth.isPresidente
                                    "
                                >
                                    <div
                                        class="d-flex flex-sm-column align-items-center justify-content-start justify-content-sm-center celda-acciones-padron flex-row"
                                        style="gap: 6px"
                                    >
                                        <button
                                            class="btn btn-outline-primary btn-sm px-2 py-1 d-inline-flex align-items-center justify-content-center rounded-2 btn-accion-padron"
                                            style="
                                                font-size: 0.81rem;
                                                min-height: 29px;
                                            "
                                            title="Historial de cambios de estado"
                                            @click="verHistorial(d)"
                                        >
                                            <i
                                                class="bi bi-clock-history me-1"
                                                aria-hidden="true"
                                            ></i
                                            >Historial
                                        </button>
                                        <button
                                            v-if="auth.isSecretarioGeneral"
                                            class="btn btn-outline-secondary btn-sm px-2 py-1 d-inline-flex align-items-center justify-content-center rounded-2 btn-accion-padron"
                                            style="
                                                font-size: 0.81rem;
                                                min-height: 29px;
                                            "
                                            title="Editar datos del docente"
                                            @click="openEditModal(d)"
                                        >
                                            <i
                                                class="bi bi-pencil me-1"
                                                aria-hidden="true"
                                            ></i
                                            >Editar
                                        </button>
                                        <button
                                            v-if="auth.isSecretarioGeneral"
                                            class="btn btn-sm px-2 py-1 d-inline-flex align-items-center justify-content-center rounded-2 btn-accion-padron btn-accion-estado"
                                            style="
                                                font-size: 0.81rem;
                                                min-height: 29px;
                                            "
                                            :class="
                                                d.estado === 'activo'
                                                    ? 'btn-outline-danger'
                                                    : 'btn-outline-success'
                                            "
                                            :title="
                                                d.estado === 'activo'
                                                    ? 'Pasar a Inactivo'
                                                    : 'Pasar a Activo'
                                            "
                                            @click="openCambioEstadoModal(d)"
                                        >
                                            <i
                                                class="bi me-1"
                                                :class="
                                                    d.estado === 'activo'
                                                        ? 'bi-person-dash'
                                                        : 'bi-person-check'
                                                "
                                                aria-hidden="true"
                                            ></i>
                                            {{
                                                d.estado === 'activo'
                                                    ? 'Inactivar'
                                                    : 'Activar'
                                            }}
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- ESTADO VACÍO -->
                            <tr v-else>
                                <td
                                    :colspan="
                                        auth.isSecretarioGeneral ||
                                        auth.isPresidente
                                            ? 7
                                            : 6
                                    "
                                    class="p-0 border-0"
                                >
                                    <EstadoVacio
                                        icono="bi-people"
                                        titulo="Sin docentes encontrados"
                                        mensaje="No se encontraron docentes en el padrón coincidentes con los filtros seleccionados."
                                        :texto-boton="
                                            filtroEstado
                                                ? 'Limpiar'
                                                : auth.isSecretarioGeneral
                                                  ? 'Registrar Docente'
                                                  : ''
                                        "
                                        :icono-boton="
                                            filtroEstado
                                                ? 'bi-arrow-counterclockwise'
                                                : 'bi-person-plus'
                                        "
                                        @accion="
                                            filtroEstado
                                                ? limpiarFiltros()
                                                : (showRegisterModal = true)
                                        "
                                    />
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Modal Registrar Nuevo Docente -->
        <div v-if="showRegisterModal" class="modal-backdrop-custom">
            <div class="modal-dialog-custom modal-lg shadow-lg">
                <div
                    class="modal-header border-bottom pb-2 mb-3 d-flex justify-content-between align-items-center"
                >
                    <h5 class="modal-title fw-bold text-primary">
                        <i class="bi bi-person-plus-fill me-2"></i>Registrar
                        Nuevo Docente Afiliado
                    </h5>
                    <button
                        type="button"
                        class="btn-close"
                        aria-label="Cerrar"
                        @click="showRegisterModal = false"
                    ></button>
                </div>

                <form @submit.prevent="handleRegister">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label
                                class="form-label small fw-semibold"
                                for="padron-nombres"
                                >Nombres</label
                            >
                            <input
                                id="padron-nombres"
                                type="text"
                                class="form-control form-control-sm"
                                v-model="formDocente.nombres"
                                required
                            />
                        </div>
                        <div class="col-md-6">
                            <label
                                class="form-label small fw-semibold"
                                for="padron-apellidos"
                                >Apellidos</label
                            >
                            <input
                                id="padron-apellidos"
                                type="text"
                                class="form-control form-control-sm"
                                v-model="formDocente.apellidos"
                                required
                            />
                        </div>
                        <div class="col-md-6">
                            <label
                                class="form-label small fw-semibold"
                                for="padron-ci"
                                >Cédula de Identidad (CI)</label
                            >
                            <input
                                id="padron-ci"
                                type="text"
                                class="form-control form-control-sm"
                                v-model="formDocente.ci"
                                maxlength="7"
                                inputmode="numeric"
                                placeholder="Ej: 1234567"
                                @input="
                                    formDocente.ci = (formDocente.ci || '')
                                        .replace(/\D/g, '')
                                        .slice(0, 7)
                                "
                            />
                            <div class="small text-muted">
                                Hasta 7 dígitos numéricos.
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label
                                class="form-label small fw-semibold"
                                for="padron-codigo-docente"
                                >Número de Registro (3 a 4 dígitos
                                numéricos)</label
                            >
                            <input
                                id="padron-codigo-docente"
                                type="text"
                                class="form-control form-control-sm"
                                v-model="formDocente.codigo_docente"
                                maxlength="4"
                                pattern="\d{3,4}"
                                placeholder="Ej: 8590"
                                inputmode="numeric"
                                @input="
                                    formDocente.codigo_docente =
                                        formDocente.codigo_docente
                                            .replace(/\D/g, '')
                                            .slice(0, 4)
                                "
                                required
                            />
                            <div class="small text-muted">
                                3 a 4 dígitos numéricos.
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label
                                class="form-label small fw-semibold"
                                for="padron-carrera"
                                >Carrera / Área</label
                            >
                            <input
                                id="padron-carrera"
                                type="text"
                                class="form-control form-control-sm"
                                v-model="formDocente.carrera"
                                placeholder="Ej: Arquitectura"
                            />
                        </div>
                        <div class="col-md-6">
                            <label
                                class="form-label small fw-semibold"
                                for="padron-celular"
                                >Teléfono Celular</label
                            >
                            <input
                                id="padron-celular"
                                type="tel"
                                class="form-control form-control-sm"
                                v-model="formDocente.celular"
                                maxlength="15"
                                inputmode="numeric"
                                placeholder="Ej: 71023464"
                                @input="
                                    formDocente.celular =
                                        formDocente.celular.replace(/\D/g, '')
                                "
                            />
                        </div>
                        <div class="col-md-6">
                            <label
                                class="form-label small fw-semibold"
                                for="padron-email"
                                >Correo Electrónico</label
                            >
                            <input
                                id="padron-email"
                                type="email"
                                class="form-control form-control-sm"
                                v-model="formDocente.email"
                                placeholder="docente@uagrm.edu.bo"
                            />
                        </div>
                        <div class="col-md-6">
                            <label
                                class="form-label small fw-semibold"
                                for="padron-direccion"
                                >Dirección Domiciliaria</label
                            >
                            <input
                                id="padron-direccion"
                                type="text"
                                class="form-control form-control-sm"
                                v-model="formDocente.direccion"
                                placeholder="Ej: Av. Petrolera s/n"
                            />
                        </div>
                    </div>

                    <div class="alert alert-info py-2 small mt-3 mb-0">
                        <i class="bi bi-info-circle me-1"></i>
                        Al guardar, el docente queda registrado con estado
                        <strong>Activo</strong>. Si se registra su Cédula de
                        Identidad (CI), se creará su cuenta de usuario con rol
                        <strong>Docente Afiliado</strong> y su CI como
                        contraseña; si no se ingresa el CI, el docente no podrá
                        acceder al sistema hasta que se registre su CI.
                    </div>

                    <div
                        v-if="modalRegisterError"
                        class="alert alert-danger py-2 mb-3"
                        role="alert"
                    >
                        <i
                            class="bi bi-exclamation-circle me-1"
                            aria-hidden="true"
                        ></i
                        >{{ modalRegisterError }}
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <button
                            type="button"
                            class="btn btn-secondary btn-sm"
                            @click="showRegisterModal = false"
                        >
                            Cancelar
                        </button>
                        <button
                            type="submit"
                            class="btn btn-primary btn-sm"
                            :disabled="loadingRegister"
                        >
                            <span
                                v-if="loadingRegister"
                                class="spinner-border spinner-border-sm me-1"
                            ></span>
                            Guardar en Padrón
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Editar Docente (Solo Secretaría General) -->
        <div v-if="showEditModal" class="modal-backdrop-custom">
            <div class="modal-dialog-custom modal-lg shadow-lg">
                <div
                    class="modal-header border-bottom pb-2 mb-3 d-flex justify-content-between align-items-center"
                >
                    <h5 class="modal-title fw-bold text-primary">
                        <i class="bi bi-pencil-square me-2"></i>Editar Docente
                        Afiliado
                    </h5>
                    <button
                        type="button"
                        class="btn-close"
                        aria-label="Cerrar"
                        @click="showEditModal = false"
                    ></button>
                </div>

                <form @submit.prevent="handleUpdate">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label
                                class="form-label small fw-semibold"
                                for="padron-edit-nombres"
                                >Nombres</label
                            >
                            <input
                                id="padron-edit-nombres"
                                type="text"
                                class="form-control form-control-sm"
                                v-model="formEditDocente.nombres"
                                required
                            />
                        </div>
                        <div class="col-md-6">
                            <label
                                class="form-label small fw-semibold"
                                for="padron-edit-apellidos"
                                >Apellidos</label
                            >
                            <input
                                id="padron-edit-apellidos"
                                type="text"
                                class="form-control form-control-sm"
                                v-model="formEditDocente.apellidos"
                                required
                            />
                        </div>
                        <div class="col-md-6">
                            <label
                                class="form-label small fw-semibold"
                                for="padron-edit-ci"
                                >Cédula de Identidad (CI)</label
                            >
                            <input
                                id="padron-edit-ci"
                                type="text"
                                class="form-control form-control-sm"
                                v-model="formEditDocente.ci"
                                maxlength="7"
                                inputmode="numeric"
                                placeholder="Ej: 1234567"
                                @input="
                                    formEditDocente.ci = (
                                        formEditDocente.ci || ''
                                    )
                                        .replace(/\D/g, '')
                                        .slice(0, 7)
                                "
                            />
                            <div class="small text-muted">
                                Hasta 7 dígitos numéricos.
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label
                                class="form-label small fw-semibold"
                                for="padron-edit-codigo-docente"
                                >Número de Registro (3 a 4 dígitos
                                numéricos)</label
                            >
                            <input
                                id="padron-edit-codigo-docente"
                                type="text"
                                class="form-control form-control-sm"
                                v-model="formEditDocente.codigo_docente"
                                maxlength="4"
                                pattern="\d{3,4}"
                                placeholder="Ej: 8590"
                                inputmode="numeric"
                                @input="
                                    formEditDocente.codigo_docente =
                                        formEditDocente.codigo_docente
                                            .replace(/\D/g, '')
                                            .slice(0, 4)
                                "
                                required
                            />
                            <div class="small text-muted">
                                3 a 4 dígitos numéricos.
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label
                                class="form-label small fw-semibold"
                                for="padron-edit-carrera"
                                >Carrera / Área</label
                            >
                            <input
                                id="padron-edit-carrera"
                                type="text"
                                class="form-control form-control-sm"
                                v-model="formEditDocente.carrera"
                                placeholder="Ej: Arquitectura"
                            />
                        </div>
                        <div class="col-md-6">
                            <label
                                class="form-label small fw-semibold"
                                for="padron-edit-celular"
                                >Teléfono Celular</label
                            >
                            <input
                                id="padron-edit-celular"
                                type="tel"
                                class="form-control form-control-sm"
                                v-model="formEditDocente.celular"
                                maxlength="15"
                                inputmode="numeric"
                                placeholder="Ej: 71023464"
                                @input="
                                    formEditDocente.celular =
                                        formEditDocente.celular.replace(
                                            /\D/g,
                                            '',
                                        )
                                "
                            />
                        </div>
                        <div class="col-md-6">
                            <label
                                class="form-label small fw-semibold"
                                for="padron-edit-email"
                                >Correo Electrónico</label
                            >
                            <input
                                id="padron-edit-email"
                                type="email"
                                class="form-control form-control-sm"
                                v-model="formEditDocente.email"
                                placeholder="docente@uagrm.edu.bo"
                            />
                        </div>
                        <div class="col-md-6">
                            <label
                                class="form-label small fw-semibold"
                                for="padron-edit-direccion"
                                >Dirección Domiciliaria</label
                            >
                            <input
                                id="padron-edit-direccion"
                                type="text"
                                class="form-control form-control-sm"
                                v-model="formEditDocente.direccion"
                                placeholder="Ej: Av. Petrolera s/n"
                            />
                        </div>
                    </div>

                    <div
                        v-if="modalEditError"
                        class="alert alert-danger py-2 mt-3 mb-0"
                        role="alert"
                    >
                        <i
                            class="bi bi-exclamation-circle me-1"
                            aria-hidden="true"
                        ></i
                        >{{ modalEditError }}
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <button
                            type="button"
                            class="btn btn-secondary btn-sm"
                            @click="showEditModal = false"
                        >
                            Cancelar
                        </button>
                        <button
                            type="submit"
                            class="btn btn-primary btn-sm"
                            :disabled="loadingEdit"
                        >
                            <span
                                v-if="loadingEdit"
                                class="spinner-border spinner-border-sm me-1"
                            ></span>
                            Guardar Cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Cambio de Estado -->
        <div v-if="showCambioEstadoModal" class="modal-backdrop-custom">
            <div class="modal-dialog-custom shadow-lg">
                <div
                    class="modal-header border-bottom pb-2 mb-3 d-flex justify-content-between align-items-center"
                >
                    <h5 class="modal-title fw-bold text-primary">
                        Confirmar Cambio de Estado de Afiliación
                    </h5>
                    <button
                        type="button"
                        class="btn-close"
                        aria-label="Cerrar"
                        @click="showCambioEstadoModal = false"
                    ></button>
                </div>
                <div class="mb-3">
                    <p class="small mb-2">
                        Docente:
                        <strong
                            >{{ docenteSeleccionado?.nombres }}
                            {{ docenteSeleccionado?.apellidos }}</strong
                        >
                    </p>
                    <p class="small mb-3">
                        Estado actual:
                        <span
                            class="badge"
                            :class="
                                docenteSeleccionado?.estado === 'activo'
                                    ? 'bg-success'
                                    : 'bg-secondary'
                            "
                        >
                            {{
                                docenteSeleccionado?.estado === 'activo'
                                    ? 'Activo'
                                    : 'Inactivo'
                            }}
                        </span>
                        <i
                            class="bi bi-arrow-right mx-2"
                            aria-hidden="true"
                        ></i>
                        Nuevo estado:
                        <span
                            class="badge"
                            :class="
                                nuevoEstadoDeseado === 'activo'
                                    ? 'bg-success'
                                    : 'bg-secondary'
                            "
                        >
                            {{
                                nuevoEstadoDeseado === 'activo'
                                    ? 'Activo'
                                    : 'Inactivo'
                            }}
                        </span>
                    </p>

                    <p v-if="nuevoEstadoDeseado === 'inactivo'" class="mb-3">
                        <i class="bi bi-info-circle me-1" aria-hidden="true"></i
                        >Al pasar a Inactivo, también se desactiva su cuenta de
                        acceso y se cierran sus sesiones.
                    </p>
                    <p v-else class="mb-3">
                        <i class="bi bi-info-circle me-1" aria-hidden="true"></i
                        >Al pasar a Activo, también se activa su cuenta de
                        acceso.
                    </p>

                    <label
                        class="form-label small fw-semibold"
                        for="padron-motivo-cambio"
                        >Motivo del cambio (opcional):</label
                    >
                    <textarea
                        id="padron-motivo-cambio"
                        class="form-control form-control-sm"
                        rows="3"
                        v-model="motivoCambio"
                        placeholder="Ej: Solicitud de licencia temporal, jubilación, reincorporación..."
                    ></textarea>
                    <small class="text-muted d-block mt-1"
                        >Este cambio quedará registrado en el historial con
                        fecha y usuario responsable.</small
                    >
                </div>
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <button
                        type="button"
                        class="btn btn-secondary btn-sm"
                        @click="showCambioEstadoModal = false"
                    >
                        Cancelar
                    </button>
                    <button
                        type="button"
                        class="btn btn-primary btn-sm"
                        @click="handleCambiarEstado"
                        :disabled="loadingEstado"
                    >
                        <span
                            v-if="loadingEstado"
                            class="spinner-border spinner-border-sm me-1"
                        ></span>
                        Confirmar Cambio
                    </button>
                </div>
            </div>
        </div>

        <!-- Modal Historial de Estados (PAD-D2) -->
        <div v-if="showHistorialModal" class="modal-backdrop-custom">
            <div class="modal-dialog-custom shadow-lg">
                <div
                    class="modal-header border-bottom pb-2 mb-3 d-flex justify-content-between align-items-center"
                >
                    <h5 class="modal-title fw-bold text-primary">
                        Historial de Estados de Afiliación
                    </h5>
                    <button
                        type="button"
                        class="btn-close"
                        aria-label="Cerrar"
                        @click="showHistorialModal = false"
                    ></button>
                </div>
                <div class="mb-3">
                    <h6 class="fw-bold mb-2">
                        {{ docenteSeleccionado?.nombres }}
                        {{ docenteSeleccionado?.apellidos }}
                    </h6>
                    <div v-if="historialList.length > 0" class="list-group">
                        <div
                            v-for="h in historialList"
                            :key="h.id"
                            class="list-group-item p-2"
                        >
                            <div class="d-flex justify-content-between">
                                <span class="small fw-semibold">
                                    {{ h.estado_anterior }} &rarr;
                                    <span class="badge bg-primary">{{
                                        h.estado_nuevo
                                    }}</span>
                                </span>
                                <small class="text-muted">{{
                                    formatDate(h.fecha)
                                }}</small>
                            </div>
                            <small class="text-muted d-block"
                                >Responsable:
                                {{ h.responsable?.name || 'N/A' }}</small
                            >
                            <small
                                v-if="h.motivo"
                                class="text-secondary d-block fst-italic"
                                >"{{ h.motivo }}"</small
                            >
                        </div>
                    </div>
                    <div v-else class="text-muted small py-3 text-center">
                        No registra cambios de estado previos.
                    </div>
                </div>
                <div class="d-flex justify-content-end mt-3">
                    <button
                        type="button"
                        class="btn btn-secondary btn-sm"
                        @click="showHistorialModal = false"
                    >
                        Cerrar
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue';
import BuscadorDocente from '@/components/BuscadorDocente.vue';
import EstadoVacio from '@/components/EstadoVacio.vue';
import { avisar } from '@/composables/useAviso';
import { useAuthStore, api } from '@/stores/auth';

const auth = useAuthStore();
const docentes = ref<any[]>([]);
const loadingDocentes = ref(true);
const errorDocentes = ref('');
const filtroEstado = ref('');
const buscadorDocenteRef = ref<any>(null);

const setFiltroEstado = (estado: string) => {
    filtroEstado.value = estado;
    fetchDocentes(1);
};

const limpiarFiltros = () => {
    filtroEstado.value = '';

    if (buscadorDocenteRef.value) {
        buscadorDocenteRef.value.clearSearch();
    }

    fetchDocentes(1);
};

const showRegisterModal = ref(false);
const showEditModal = ref(false);
const showCambioEstadoModal = ref(false);
const showHistorialModal = ref(false);

const docenteSeleccionado = ref<any>(null);
const nuevoEstadoDeseado = ref('inactivo');
const motivoCambio = ref('');
const historialList = ref<any[]>([]);

const loadingRegister = ref(false);
const loadingEdit = ref(false);
const loadingEstado = ref(false);
const modalRegisterError = ref('');
const modalEditError = ref('');
const nuevoDocenteData = ref<any>(null);

const formDocente = ref({
    nombres: '',
    apellidos: '',
    ci: '',
    codigo_docente: '',
    carrera: '',
    celular: '',
    direccion: '',
    email: '',
});

const formEditDocente = ref({
    nombres: '',
    apellidos: '',
    ci: '',
    codigo_docente: '',
    carrera: '',
    celular: '',
    direccion: '',
    email: '',
});

const fetchDocentes = async (page = 1) => {
    loadingDocentes.value = true;
    errorDocentes.value = '';

    try {
        const res = await api.get('/api/docentes', {
            params: {
                page,
                estado: filtroEstado.value || undefined,
            },
        });
        docentes.value = res.data.data || res.data;
    } catch (err: any) {
        console.error(err);
        errorDocentes.value =
            err.response?.data?.message ||
            'Error al conectar para obtener el padrón de docentes.';
    } finally {
        loadingDocentes.value = false;
    }
};

const onDocenteSelected = (docente: any) => {
    docentes.value = [docente];
};

const openRegisterModal = () => {
    modalRegisterError.value = '';
    formDocente.value = {
        nombres: '',
        apellidos: '',
        ci: '',
        codigo_docente: '',
        carrera: '',
        celular: '',
        direccion: '',
        email: '',
    };
    showRegisterModal.value = true;
};

const handleRegister = async () => {
    modalRegisterError.value = '';
    loadingRegister.value = true;

    try {
        const res = await api.post('/api/docentes', formDocente.value);
        nuevoDocenteData.value = {
            docente: res.data.docente,
            cuenta: res.data.cuenta,
        };
        showRegisterModal.value = false;
        fetchDocentes();
    } catch (err: any) {
        modalRegisterError.value =
            err.response?.data?.message ||
            'Error al registrar el docente. Verifica los datos ingresados.';
    } finally {
        loadingRegister.value = false;
    }
};

const openEditModal = (docente: any) => {
    docenteSeleccionado.value = docente;
    modalEditError.value = '';
    formEditDocente.value = {
        nombres: docente.nombres || '',
        apellidos: docente.apellidos || '',
        ci: docente.ci || '',
        codigo_docente: docente.codigo_docente || '',
        carrera: docente.carrera || '',
        celular: docente.celular || '',
        direccion: docente.direccion || '',
        email: docente.email || '',
    };
    showEditModal.value = true;
};

const handleUpdate = async () => {
    if (!docenteSeleccionado.value) {
        return;
    }

    modalEditError.value = '';
    loadingEdit.value = true;

    try {
        const res = await api.put(
            `/api/docentes/${docenteSeleccionado.value.id}`,
            formEditDocente.value,
        );
        showEditModal.value = false;
        avisar(
            res.data.message || 'Docente actualizado exitosamente.',
            'exito',
        );
        fetchDocentes();
    } catch (err: any) {
        modalEditError.value =
            err.response?.data?.message ||
            'Error al actualizar el docente. Verifica los datos ingresados.';
    } finally {
        loadingEdit.value = false;
    }
};

const openCambioEstadoModal = (docente: any) => {
    docenteSeleccionado.value = docente;
    nuevoEstadoDeseado.value =
        docente.estado === 'activo' ? 'inactivo' : 'activo';
    motivoCambio.value = '';
    showCambioEstadoModal.value = true;
};

const handleCambiarEstado = async () => {
    if (!docenteSeleccionado.value) {
        return;
    }

    loadingEstado.value = true;

    try {
        await api.post(
            `/api/docentes/${docenteSeleccionado.value.id}/cambiar-estado`,
            {
                nuevo_estado: nuevoEstadoDeseado.value,
                motivo: motivoCambio.value,
            },
        );
        showCambioEstadoModal.value = false;
        avisar(
            nuevoEstadoDeseado.value === 'inactivo'
                ? 'Docente inactivado. Su cuenta de acceso también quedó desactivada y ya no puede ingresar.'
                : 'Docente activado. Su cuenta de acceso también quedó activa.',
            'exito',
        );
        const fila = docentes.value.find(
            (d: any) => d.id === docenteSeleccionado.value.id,
        );

        if (fila) {
            fila.estado = nuevoEstadoDeseado.value;
        }
    } catch (err: any) {
        avisar(
            err.response?.data?.message || 'Error al cambiar el estado.',
            'error',
        );
    } finally {
        loadingEstado.value = false;
    }
};

const verHistorial = async (docente: any) => {
    docenteSeleccionado.value = docente;

    try {
        const res = await api.get(
            `/api/docentes/${docente.id}/historial-estados`,
        );
        historialList.value = res.data;
        showHistorialModal.value = true;
    } catch (err) {
        console.error(err);
    }
};

const formatDate = (dateStr: string) => {
    if (!dateStr) {
        return '';
    }

    const d = new Date(dateStr);

    return d.toLocaleString('es-BO');
};

onMounted(() => fetchDocentes());
</script>

<style scoped>
@media (max-width: 575.98px) {
    .tabla-tarjetas td.celda-acciones > div,
    .tabla-tarjetas td.celda-acciones .celda-acciones-padron {
        display: flex !important;
        flex-direction: row !important;
        flex-wrap: wrap !important;
        width: 100% !important;
        max-width: 100% !important;
        gap: 8px !important;
    }

    .tabla-tarjetas td.celda-acciones .btn.btn-accion-padron {
        flex: 1 1 calc(50% - 4px) !important;
        width: calc(50% - 4px) !important;
        min-width: calc(50% - 4px) !important;
        padding: 6px 8px !important;
        font-size: 0.81rem !important;
        min-height: 34px !important;
        justify-content: center !important;
        text-align: center !important;
    }

    .tabla-tarjetas td.celda-acciones .btn.btn-accion-estado {
        flex: 1 1 100% !important;
        width: 100% !important;
        min-width: 100% !important;
        margin-top: 2px !important;
    }
}

@media (min-width: 576px) {
    .btn-accion-padron {
        width: 102px !important;
        min-width: 102px !important;
        min-height: 29px !important;
    }
}
</style>
