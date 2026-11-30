import React, { useState, useEffect, useCallback } from 'react';
import {
  FileClock,
  Search,
  Filter,
  RefreshCw,
  AlertTriangle,
  ChevronLeft,
  ChevronRight,
  ShieldAlert,
  User as UserIcon,
  Globe,
} from 'lucide-react';
import { api } from '@/services/api';
import { EstadoVacio } from '@/components/common/EstadoVacio';

interface AuditLogItem {
  id: number;
  user_id: number | null;
  accion: string;
  detalles: string | null;
  ip: string | null;
  user_agent: string | null;
  ruta: string | null;
  created_at: string;
  user?: {
    id: number;
    name: string;
    email: string;
    cargo?: string;
  } | null;
}

interface ResumenIntentoFallido {
  ip: string | null;
  intentos: number;
  ultimo_intento: string | null;
}

interface AuditoriaResponse {
  logs: {
    data: AuditLogItem[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from: number;
    to: number;
  };
  resumen_intentos_fallidos: ResumenIntentoFallido[];
  acciones_disponibles: string[];
}

export const Bitacora: React.FC = () => {
  const [datos, setDatos] = useState<AuditoriaResponse | null>(null);
  const [cargando, setCargando] = useState<boolean>(true);
  const [error, setError] = useState<string | null>(null);

  // Filtros
  const [fechaDesde, setFechaDesde] = useState<string>('');
  const [fechaHasta, setFechaHasta] = useState<string>('');
  const [accionSeleccionada, setAccionSeleccionada] = useState<string>('');
  const [filtroIp, setFiltroIp] = useState<string>('');
  const [pagina, setPagina] = useState<number>(1);
  const [perPage, setPerPage] = useState<number>(20);

  const [detalleExpandido, setDetalleExpandido] = useState<number | null>(null);

  const cargarBitacora = useCallback(async (pag: number = 1) => {
    setCargando(true);
    setError(null);
    try {
      const res = await api.get<AuditoriaResponse>('/auditoria', {
        params: {
          page: pag,
          per_page: perPage,
          fecha_desde: fechaDesde || undefined,
          fecha_hasta: fechaHasta || undefined,
          accion: accionSeleccionada || undefined,
          ip: filtroIp || undefined,
        },
      });
      setDatos(res.data);
      setPagina(pag);
    } catch (err: any) {
      setError(
        err?.response?.data?.message ||
          'No se pudieron cargar los registros de auditoría en este momento.'
      );
    } finally {
      setCargando(false);
    }
  }, [perPage, fechaDesde, fechaHasta, accionSeleccionada, filtroIp]);

  useEffect(() => {
    cargarBitacora(1);
  }, [cargarBitacora]);

  const handleLimpiarFiltros = () => {
    setFechaDesde('');
    setFechaHasta('');
    setAccionSeleccionada('');
    setFiltroIp('');
    setPagina(1);
  };

  const formatearFechaHora = (fechaStr: string) => {
    try {
      const d = new Date(fechaStr);
      return d.toLocaleString('es-BO', {
        dateStyle: 'short',
        timeStyle: 'medium',
      });
    } catch {
      return fechaStr;
    }
  };

  const renderBadgeAccion = (accion: string) => {
    const act = accion.toLowerCase();
    if (act.includes('fallido') || act.includes('bloqueo') || act.includes('error')) {
      return (
        <span className="badge bg-danger-subtle text-danger border border-danger-subtle fw-semibold">
          {accion}
        </span>
      );
    }
    if (act.includes('login') || act.includes('sesion')) {
      return (
        <span className="badge bg-success-subtle text-success border border-success-subtle fw-semibold">
          {accion}
        </span>
      );
    }
    if (act.includes('creacion') || act.includes('registro') || act.includes('store')) {
      return (
        <span className="badge bg-primary-subtle text-primary border border-primary-subtle fw-semibold">
          {accion}
        </span>
      );
    }
    if (act.includes('modificacion') || act.includes('actualiz') || act.includes('cambio')) {
      return (
        <span className="badge bg-warning-subtle text-warning border border-warning-subtle fw-semibold">
          {accion}
        </span>
      );
    }
    return (
      <span className="badge bg-body-secondary text-secondary border fw-semibold">
        {accion}
      </span>
    );
  };

  return (
    <div className="container-fluid py-2">
      {/* Encabezado */}
      <div className="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mb-4">
        <div>
          <h2 className="fw-bold mb-1 d-flex align-items-center gap-2">
            <FileClock className="text-primary" size={28} />
            <span>Bitácora de Auditoría</span>
          </h2>
          <p className="text-secondary small mb-0">
            Registro inmutable de accesos, intentos fallidos y acciones administrativas del sistema.
          </p>
        </div>
        <div className="d-flex align-items-center gap-2">
          <button
            type="button"
            className="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-2"
            onClick={() => cargarBitacora(pagina)}
            disabled={cargando}
            title="Refrescar auditoría"
          >
            <RefreshCw size={15} className={cargando ? 'animate-spin' : ''} />
            <span>Actualizar</span>
          </button>
        </div>
      </div>

      {/* Alerta de intentos fallidos por IP */}
      {datos?.resumen_intentos_fallidos && datos.resumen_intentos_fallidos.length > 0 && (
        <div className="card shadow-sm border-warning border-opacity-50 mb-4 bg-warning-subtle">
          <div className="card-body p-3">
            <div className="d-flex align-items-center gap-2 mb-2 text-warning-emphasis fw-bold">
              <ShieldAlert size={20} />
              <span>Intentos de Inicio de Sesión Fallidos (Últimas 24 horas)</span>
            </div>
            <div className="d-flex flex-wrap gap-2">
              {datos.resumen_intentos_fallidos.map((item, idx) => (
                <div
                  key={idx}
                  className="badge bg-body text-body border p-2 d-flex align-items-center gap-2"
                  style={{ fontSize: '0.82rem' }}
                >
                  <Globe size={14} className="text-secondary" />
                  <span>IP: <strong>{item.ip || 'Desconocida'}</strong></span>
                  <span className="badge bg-danger text-white rounded-pill px-2">
                    {item.intentos} {item.intentos === 1 ? 'intento' : 'intentos'}
                  </span>
                  {item.ultimo_intento && (
                    <span className="text-muted" style={{ fontSize: '0.72rem' }}>
                      (Último: {formatearFechaHora(item.ultimo_intento)})
                    </span>
                  )}
                </div>
              ))}
            </div>
          </div>
        </div>
      )}

      {/* Barra de Filtros */}
      <div className="card shadow-sm border-0 rounded-3 mb-4 p-3 bg-body">
        <div className="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
          <Filter size={16} className="text-primary" />
          <span className="fw-semibold small text-secondary">Filtros de Búsqueda</span>
        </div>
        <div className="row g-2 align-items-end">
          <div className="col-12 col-sm-6 col-md-3">
            <label className="form-label small fw-semibold text-secondary mb-1">
              Fecha Desde
            </label>
            <input
              type="date"
              className="form-control form-control-sm"
              value={fechaDesde}
              onChange={(e) => setFechaDesde(e.target.value)}
            />
          </div>
          <div className="col-12 col-sm-6 col-md-3">
            <label className="form-label small fw-semibold text-secondary mb-1">
              Fecha Hasta
            </label>
            <input
              type="date"
              className="form-control form-control-sm"
              value={fechaHasta}
              onChange={(e) => setFechaHasta(e.target.value)}
            />
          </div>
          <div className="col-12 col-sm-6 col-md-3">
            <label className="form-label small fw-semibold text-secondary mb-1">
              Acción / Operación
            </label>
            <select
              className="form-select form-select-sm"
              value={accionSeleccionada}
              onChange={(e) => setAccionSeleccionada(e.target.value)}
            >
              <option value="">-- Todas las acciones --</option>
              {datos?.acciones_disponibles.map((acc) => (
                <option key={acc} value={acc}>
                  {acc}
                </option>
              ))}
            </select>
          </div>
          <div className="col-12 col-sm-6 col-md-3">
            <label className="form-label small fw-semibold text-secondary mb-1">
              Dirección IP
            </label>
            <div className="input-group input-group-sm">
              <span className="input-group-text bg-body">
                <Search size={14} />
              </span>
              <input
                type="text"
                className="form-control"
                placeholder="Ej. 192.168.1..."
                value={filtroIp}
                onChange={(e) => setFiltroIp(e.target.value)}
              />
            </div>
          </div>
        </div>

        {(fechaDesde || fechaHasta || accionSeleccionada || filtroIp) && (
          <div className="d-flex justify-content-end mt-3 pt-2 border-top">
            <button
              type="button"
              className="btn btn-sm btn-link text-secondary text-decoration-none p-0"
              onClick={handleLimpiarFiltros}
            >
              Limpiar filtros aplicados
            </button>
          </div>
        )}
      </div>

      {/* Alerta de Error */}
      {error && (
        <div className="alert alert-danger d-flex align-items-center gap-2 mb-4" role="alert">
          <AlertTriangle size={18} />
          <div>{error}</div>
        </div>
      )}

      {/* Tabla de Registros */}
      <div className="card shadow-sm border-0 rounded-3 overflow-hidden bg-body">
        {cargando ? (
          <div className="p-5 text-center text-secondary">
            <div className="spinner-border spinner-border-sm text-primary mb-2" role="status" />
            <div className="small">Cargando bitácora de auditoría...</div>
          </div>
        ) : !datos?.logs.data || datos.logs.data.length === 0 ? (
          <EstadoVacio
            icono={<FileClock size={32} />}
            titulo="No se encontraron eventos"
            explicacion="No hay registros de auditoría que coincidan con los filtros especificados."
          />
        ) : (
          <div className="table-responsive">
            <table className="table table-hover align-middle mb-0">
              <thead className="table-light text-secondary small text-uppercase">
                <tr>
                  <th style={{ width: '150px' }}>Fecha y Hora</th>
                  <th style={{ width: '180px' }}>Usuario</th>
                  <th style={{ width: '160px' }}>Acción</th>
                  <th>Detalles del Evento</th>
                  <th style={{ width: '140px' }}>Dirección IP</th>
                  <th style={{ width: '140px' }}>Ruta API</th>
                </tr>
              </thead>
              <tbody className="small">
                {datos.logs.data.map((log) => {
                  const expandido = detalleExpandido === log.id;
                  return (
                    <tr key={log.id}>
                      <td className="text-secondary fw-semibold">
                        {formatearFechaHora(log.created_at)}
                      </td>
                      <td>
                        {log.user ? (
                          <div>
                            <div className="fw-semibold text-body d-flex align-items-center gap-1">
                              <UserIcon size={12} className="text-primary" />
                              <span>{log.user.name}</span>
                            </div>
                            <div className="text-muted" style={{ fontSize: '0.72rem' }}>
                              {log.user.email}
                            </div>
                          </div>
                        ) : (
                          <span className="text-muted fst-italic">Sistema / Anónimo</span>
                        )}
                      </td>
                      <td>{renderBadgeAccion(log.accion)}</td>
                      <td>
                        {log.detalles ? (
                          <div>
                            <div
                              className="text-body text-break"
                              style={{
                                maxHeight: expandido ? 'none' : '48px',
                                overflow: 'hidden',
                                textOverflow: 'ellipsis',
                              }}
                            >
                              {log.detalles}
                            </div>
                            {log.detalles.length > 80 && (
                              <button
                                type="button"
                                className="btn btn-link btn-sm p-0 text-primary text-decoration-none mt-1"
                                style={{ fontSize: '0.75rem' }}
                                onClick={() => setDetalleExpandido(expandido ? null : log.id)}
                              >
                                {expandido ? 'Ver menos' : 'Ver detalles completos'}
                              </button>
                            )}
                          </div>
                        ) : (
                          <span className="text-muted fst-italic">Sin detalles adicionales</span>
                        )}
                      </td>
                      <td>
                        <span className="font-monospace text-secondary" style={{ fontSize: '0.78rem' }}>
                          {log.ip || '-'}
                        </span>
                      </td>
                      <td>
                        <span className="text-muted text-truncate d-inline-block" style={{ maxWidth: '130px', fontSize: '0.75rem' }}>
                          {log.ruta || '-'}
                        </span>
                      </td>
                    </tr>
                  );
                })}
              </tbody>
            </table>
          </div>
        )}

        {/* Paginación */}
        {datos?.logs && datos.logs.last_page > 1 && (
          <div className="card-footer bg-body border-top d-flex flex-column flex-sm-row align-items-center justify-content-between gap-2 p-3">
            <span className="small text-secondary">
              Mostrando registros del <strong>{datos.logs.from}</strong> al{' '}
              <strong>{datos.logs.to}</strong> de un total de{' '}
              <strong>{datos.logs.total}</strong>
            </span>
            <div className="d-flex align-items-center gap-2">
              <select
                className="form-select form-select-sm"
                style={{ width: '85px' }}
                value={perPage}
                onChange={(e) => setPerPage(Number(e.target.value))}
              >
                <option value={15}>15</option>
                <option value={20}>20</option>
                <option value={50}>50</option>
                <option value={100}>100</option>
              </select>
              <div className="btn-group btn-group-sm">
                <button
                  type="button"
                  className="btn btn-outline-secondary"
                  disabled={datos.logs.current_page <= 1 || cargando}
                  onClick={() => cargarBitacora(datos.logs.current_page - 1)}
                  aria-label="Página anterior"
                >
                  <ChevronLeft size={16} />
                </button>
                <span className="btn btn-outline-secondary disabled text-body">
                  {datos.logs.current_page} / {datos.logs.last_page}
                </span>
                <button
                  type="button"
                  className="btn btn-outline-secondary"
                  disabled={datos.logs.current_page >= datos.logs.last_page || cargando}
                  onClick={() => cargarBitacora(datos.logs.current_page + 1)}
                  aria-label="Página siguiente"
                >
                  <ChevronRight size={16} />
                </button>
              </div>
            </div>
          </div>
        )}
      </div>
    </div>
  );
};

export default Bitacora;
