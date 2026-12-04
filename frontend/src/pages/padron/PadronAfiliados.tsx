import React, { useState, useEffect, useCallback } from 'react';
import {
  Users,
  UserPlus,
  Edit2,
  ArrowLeftRight,
  History,
  CheckCircle2,
  RotateCcw,
  Loader2,
  GraduationCap,
  Phone,
  Mail,
} from 'lucide-react';
import { api } from '@/services/api';
import { usePermisos } from '@/hooks/usePermisos';
import { BuscadorDocente, DocenteItem } from '@/components/busquedas/BuscadorDocente';
import { TablaTarjetas } from '@/components/tablas/TablaTarjetas';
import { EstadoVacio } from '@/components/common/EstadoVacio';
import { ModalDocente } from '@/pages/padron/ModalDocente';
import { ModalCambiarEstadoDocente } from '@/pages/padron/ModalCambiarEstadoDocente';
import { ModalHistorialEstadosDocente } from '@/pages/padron/ModalHistorialEstadosDocente';

interface PaginacionResponse {
  data: DocenteItem[];
  current_page: number;
  last_page: number;
  total: number;
  per_page: number;
}

export const PadronAfiliados: React.FC = () => {
  const { puede, isSecretarioGeneral } = usePermisos();
  const mostrarColumnaAcciones =
    puede('docentes.ver-historial') || puede('docentes.editar') || puede('docentes.cambiar-estado');

  const [docentes, setDocentes] = useState<DocenteItem[]>([]);
  const [cargando, setCargando] = useState<boolean>(true);
  const [paginaActual, setPaginaActual] = useState<number>(1);
  const [totalPaginas, setTotalPaginas] = useState<number>(1);
  const [totalRegistros, setTotalRegistros] = useState<number>(0);
  const [filtroEstado, setFiltroEstado] = useState<string>('');
  const [terminoBusqueda, setTerminoBusqueda] = useState<string>('');

  // Modales
  const [modalRegistroAbierto, setModalRegistroAbierto] = useState<boolean>(false);
  const [docenteAEditar, setDocenteAEditar] = useState<DocenteItem | null>(null);
  const [docenteACambiarEstado, setDocenteACambiarEstado] = useState<DocenteItem | null>(null);
  const [docenteHistorial, setDocenteHistorial] = useState<DocenteItem | null>(null);

  // Alerta informativa al crear docente
  const [nuevoDocenteAviso, setNuevoDocenteAviso] = useState<{
    nombres: string;
    codigo_docente: string;
    mensaje: string;
  } | null>(null);

  const cargarDocentes = useCallback(
    async (pagina: number = 1, estado: string = filtroEstado, q: string = terminoBusqueda) => {
      setCargando(true);
      try {
        const params: Record<string, any> = { page: pagina };
        if (estado) params.estado = estado;
        if (q.trim()) params.q = q.trim();

        const res = await api.get('/docentes', { params });
        const datos: PaginacionResponse = res.data;

        setDocentes(datos.data || []);
        setPaginaActual(datos.current_page || 1);
        setTotalPaginas(datos.last_page || 1);
        setTotalRegistros(datos.total || 0);
      } catch {
        setDocentes([]);
      } finally {
        setCargando(false);
      }
    },
    [filtroEstado, terminoBusqueda]
  );

  useEffect(() => {
    void cargarDocentes(1, filtroEstado, terminoBusqueda);
  }, [filtroEstado, terminoBusqueda, cargarDocentes]);

  const handleSelectDocente = (docente: DocenteItem) => {
    setTerminoBusqueda(docente.codigo_docente);
  };

  const handleLimpiarFiltros = () => {
    setFiltroEstado('');
    setTerminoBusqueda('');
  };

  const handleDocenteGuardado = (data: any) => {
    if (data.docente && !docenteAEditar) {
      setNuevoDocenteAviso({
        nombres: `${data.docente.nombres} ${data.docente.apellidos}`,
        codigo_docente: data.docente.codigo_docente,
        mensaje: data.message || 'Docente registrado exitosamente.',
      });
    }
    void cargarDocentes(paginaActual);
  };

  return (
    <div className="container-fluid">
      {/* Cabecera */}
      <div className="d-flex justify-content-between align-items-center mb-4 gap-2 flex-wrap">
        <div>
          <h2 className="fw-bold mb-1 d-flex align-items-center gap-2">
            <Users className="text-primary" size={28} />
            <span>Padrón de Docentes Afiliados</span>
          </h2>
          <p className="text-secondary small mb-0">
            Registro oficial gremial, búsqueda rápida y control de estados de afiliación.
          </p>
        </div>

        {isSecretarioGeneral && (
          <button
            type="button"
            className="btn btn-primary d-inline-flex align-items-center gap-2 px-3 shadow-sm"
            onClick={() => {
              setDocenteAEditar(null);
              setModalRegistroAbierto(true);
            }}
          >
            <UserPlus size={18} />
            <span>Registrar Nuevo Docente</span>
          </button>
        )}
      </div>

      {/* Alerta de nuevo docente creado */}
      {nuevoDocenteAviso && (
        <div
          className="alert alert-success alert-dismissible fade show d-flex align-items-start gap-3 shadow-sm mb-4"
          role="alert"
        >
          <CheckCircle2 size={24} className="text-success flex-shrink-0 mt-1" />
          <div className="flex-grow-1">
            <h6 className="fw-bold mb-1">Docente Afiliado registrado con éxito</h6>
            <div className="small">
              <strong>{nuevoDocenteAviso.nombres}</strong> ha sido incorporado al padrón.
            </div>
            <div className="small text-secondary">
              Código de acceso asignado:{' '}
              <span className="badge bg-success font-monospace px-2 py-1">
                {nuevoDocenteAviso.codigo_docente}
              </span>
              {' '}(Su contraseña inicial es su Cédula de Identidad).
            </div>
          </div>
          <button
            type="button"
            className="btn-close"
            aria-label="Cerrar aviso"
            onClick={() => setNuevoDocenteAviso(null)}
          />
        </div>
      )}

      {/* Tarjeta de Filtros y Búsqueda */}
      <div className="card shadow-sm border-0 rounded-3 mb-4">
        <div className="card-body p-3">
          <div className="row g-2 align-items-center">
            {/* Buscador Rápido con autocompletado */}
            <div className="col-12 col-md-6">
              <BuscadorDocente
                placeholder="Buscar por nombre, apellido, CI o código..."
                onSelect={handleSelectDocente}
                onQueryChange={(q) => setTerminoBusqueda(q)}
                initialQuery={terminoBusqueda}
              />
            </div>

            {/* Filtros de estado */}
            <div className="col-12 col-sm-8 col-md-4">
              <div
                className="btn-group btn-group-sm btn-group-responsive w-100"
                role="group"
                aria-label="Filtrar por estado de afiliación"
              >
                <button
                  type="button"
                  className={`btn ${filtroEstado === '' ? 'btn-primary' : 'btn-outline-secondary'}`}
                  onClick={() => setFiltroEstado('')}
                >
                  Todos
                </button>
                <button
                  type="button"
                  className={`btn ${filtroEstado === 'activo' ? 'btn-primary' : 'btn-outline-secondary'}`}
                  onClick={() => setFiltroEstado('activo')}
                >
                  Activos
                </button>
                <button
                  type="button"
                  className={`btn ${filtroEstado === 'inactivo' ? 'btn-primary' : 'btn-outline-secondary'}`}
                  onClick={() => setFiltroEstado('inactivo')}
                >
                  Inactivos
                </button>
              </div>
            </div>

            {/* Botón limpiar */}
            <div className="col-12 col-sm-4 col-md-2 text-end">
              <button
                type="button"
                className="btn btn-outline-secondary btn-sm w-100 d-inline-flex align-items-center justify-content-center gap-1"
                onClick={handleLimpiarFiltros}
                title="Limpiar filtros"
              >
                <RotateCcw size={15} />
                <span>Limpiar</span>
              </button>
            </div>
          </div>
        </div>
      </div>

      {/* Tabla del Padrón */}
      <div className="card shadow-sm border-0 rounded-3 overflow-hidden">
        <div className="card-header bg-body border-bottom py-3 px-4 d-flex align-items-center justify-content-between">
          <h5 className="fw-semibold mb-0 fs-6">
            Listado del Padrón ({totalRegistros} docentes registrados)
          </h5>
          {cargando && (
            <div className="text-secondary small d-flex align-items-center gap-1">
              <Loader2 size={16} className="spinner-border-sm" />
              <span>Actualizando datos...</span>
            </div>
          )}
        </div>

        {cargando && docentes.length === 0 ? (
          <div className="text-center py-5">
            <Loader2 className="spinner-border-sm text-primary mb-2" size={32} />
            <div className="text-secondary small">Cargando padrón de afiliados...</div>
          </div>
        ) : docentes.length === 0 ? (
          <EstadoVacio
            icono={<Users size={32} className="text-secondary" />}
            titulo="No se encontraron docentes"
            explicacion="No hay registros en el padrón que coincidan con los criterios de búsqueda o filtros seleccionados."
            textoBoton={isSecretarioGeneral ? 'Registrar Docente' : undefined}
            onAccion={isSecretarioGeneral ? () => setModalRegistroAbierto(true) : undefined}
          />
        ) : (
          <TablaTarjetas>
            <thead className="table-light">
              <tr>
                <th style={{ width: '100px' }}>Código</th>
                <th>Docente / CI</th>
                <th>Carrera</th>
                <th>Contacto</th>
                <th style={{ width: '110px' }} className="text-center">
                  Estado
                </th>
                {mostrarColumnaAcciones && (
                  <th style={{ width: '160px' }} className="text-end">
                    Acciones
                  </th>
                )}
              </tr>
            </thead>
            <tbody>
              {docentes.map((docente) => (
                <tr key={docente.id}>
                  {/* Código */}
                  <td data-label="Código">
                    <span className="badge bg-primary-subtle text-primary border border-primary-subtle font-monospace fs-6">
                      {docente.codigo_docente}
                    </span>
                  </td>

                  {/* Docente */}
                  <td data-label="Docente / CI">
                    <div className="min-w-0">
                      <div className="fw-semibold text-body">
                        {docente.nombres} {docente.apellidos}
                      </div>
                      <div className="small text-secondary">
                        CI: {docente.ci || <span className="text-muted fst-italic">Sin CI</span>}
                      </div>
                    </div>
                  </td>

                  {/* Carrera */}
                  <td data-label="Carrera">
                    {docente.carrera ? (
                      <div className="small d-flex align-items-center justify-content-end justify-content-sm-start gap-1 text-secondary">
                        <GraduationCap size={15} className="flex-shrink-0" />
                        <span>{docente.carrera}</span>
                      </div>
                    ) : (
                      <span className="text-muted small fst-italic">-</span>
                    )}
                  </td>

                  {/* Contacto */}
                  <td data-label="Contacto">
                    <div className="small min-w-0">
                      {docente.email && (
                        <div className="d-flex align-items-center justify-content-end justify-content-sm-start gap-1 text-secondary text-break">
                          <Mail size={13} className="flex-shrink-0" />
                          <span>{docente.email}</span>
                        </div>
                      )}
                      {docente.celular && (
                        <div className="d-flex align-items-center justify-content-end justify-content-sm-start gap-1 text-secondary">
                          <Phone size={13} className="flex-shrink-0" />
                          <span>{docente.celular}</span>
                        </div>
                      )}
                      {!docente.email && !docente.celular && (
                        <span className="text-muted fst-italic">-</span>
                      )}
                    </div>
                  </td>

                  {/* Estado */}
                  <td data-label="Estado" className="text-center">
                    <span
                      className={`badge rounded-pill ${
                        docente.estado === 'activo'
                          ? 'bg-success text-white'
                          : 'bg-secondary text-white'
                      }`}
                      style={{ fontSize: '0.8rem' }}
                    >
                      {docente.estado.toUpperCase()}
                    </span>
                  </td>

                  {/* Acciones */}
                  {mostrarColumnaAcciones && (
                    <td className="text-end celda-acciones">
                      <div className="btn-group btn-group-sm" role="group">
                        {/* Historial */}
                        {puede('docentes.ver-historial') && (
                          <button
                            type="button"
                            className="btn btn-outline-secondary"
                            title="Ver historial de cambios de estado"
                            onClick={() => setDocenteHistorial(docente)}
                          >
                            <History size={15} />
                          </button>
                        )}

                        {/* Editar */}
                        {puede('docentes.editar') && (
                          <button
                            type="button"
                            className="btn btn-outline-primary"
                            title="Editar datos del docente"
                            onClick={() => {
                              setDocenteAEditar(docente);
                              setModalRegistroAbierto(true);
                            }}
                          >
                            <Edit2 size={15} />
                          </button>
                        )}

                        {/* Cambiar Estado */}
                        {puede('docentes.cambiar-estado') && (
                          <button
                            type="button"
                            className="btn btn-outline-warning"
                            title="Cambiar estado de afiliación"
                            onClick={() => setDocenteACambiarEstado(docente)}
                          >
                            <ArrowLeftRight size={15} />
                          </button>
                        )}
                      </div>
                    </td>
                  )}
                </tr>
              ))}
            </tbody>
          </TablaTarjetas>
        )}

        {/* Paginación */}
        {totalPaginas > 1 && (
          <div className="card-footer bg-body border-top py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div className="small text-secondary">
              Página <strong>{paginaActual}</strong> de <strong>{totalPaginas}</strong>
            </div>

            <div className="btn-group btn-group-sm" role="group">
              <button
                type="button"
                className="btn btn-outline-secondary"
                disabled={paginaActual <= 1 || cargando}
                onClick={() => void cargarDocentes(paginaActual - 1)}
              >
                Anterior
              </button>
              <button
                type="button"
                className="btn btn-outline-secondary"
                disabled={paginaActual >= totalPaginas || cargando}
                onClick={() => void cargarDocentes(paginaActual + 1)}
              >
                Siguiente
              </button>
            </div>
          </div>
        )}
      </div>

      {/* Modal Registro y Edición */}
      <ModalDocente
        abierto={modalRegistroAbierto}
        docenteAEditar={docenteAEditar}
        onCerrar={() => {
          setModalRegistroAbierto(false);
          setDocenteAEditar(null);
        }}
        onGuardado={handleDocenteGuardado}
      />

      {/* Modal Cambio de Estado */}
      <ModalCambiarEstadoDocente
        abierto={!!docenteACambiarEstado}
        docente={docenteACambiarEstado}
        onCerrar={() => setDocenteACambiarEstado(null)}
        onActualizado={() => void cargarDocentes(paginaActual)}
      />

      {/* Modal Historial de Estados */}
      <ModalHistorialEstadosDocente
        abierto={!!docenteHistorial}
        docente={docenteHistorial}
        onCerrar={() => setDocenteHistorial(null)}
      />
    </div>
  );
};

export default PadronAfiliados;
