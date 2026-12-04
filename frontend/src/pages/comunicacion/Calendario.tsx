import React, { useState, useEffect, useCallback } from 'react';
import {
  Calendar as CalendarIcon,
  RefreshCw,
  Clock,
  MapPin,
  AlertTriangle,
  ChevronLeft,
  ChevronRight,
  List,
  CalendarDays,
} from 'lucide-react';
import { api } from '@/services/api';
import { EstadoVacio } from '@/components/common/EstadoVacio';

interface EventoCalendario {
  id: number;
  tipo: string;
  titulo: string;
  contenido: string;
  fecha_evento?: string | null;
  hora_evento?: string | null;
  lugar_evento?: string | null;
  orden_del_dia?: string | null;
  fecha_publicacion?: string | null;
  created_at?: string;
  estado: string;
}

const NOMBRES_MESES = [
  'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
  'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre',
];

const DIAS_SEMANA = ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'];

export const Calendario: React.FC = () => {
  const [eventos, setEventos] = useState<EventoCalendario[]>([]);
  const [cargando, setCargando] = useState<boolean>(true);
  const [errorCarga, setErrorCarga] = useState<string | null>(null);

  const [fechaReferencia, setFechaReferencia] = useState<Date>(new Date());
  const [vistaModo, setVistaModo] = useState<'mes' | 'lista'>('mes');
  const [eventoSeleccionado, setEventoSeleccionado] = useState<EventoCalendario | null>(null);

  const mesActual = fechaReferencia.getMonth();
  const anioActual = fechaReferencia.getFullYear();

  const cargarEventos = useCallback(async () => {
    setCargando(true);
    setErrorCarga(null);
    try {
      const res = await api.get('/avisos/calendario', {
        params: {
          year: anioActual,
          month: mesActual + 1,
        },
      });
      const data = res.data;
      const lista: EventoCalendario[] = Array.isArray(data)
        ? data
        : Array.isArray(data?.convocatorias)
        ? data.convocatorias
        : Array.isArray(data?.items)
        ? data.items
        : [];
      setEventos(lista);
    } catch (err: any) {
      setErrorCarga(
        err?.response?.data?.message || 'Error al obtener la agenda del calendario institucional.'
      );
      setEventos([]);
    } finally {
      setCargando(false);
    }
  }, [anioActual, mesActual]);

  useEffect(() => {
    void cargarEventos();
  }, [cargarEventos]);

  const cambiarMes = (delta: number) => {
    setFechaReferencia(new Date(anioActual, mesActual + delta, 1));
  };

  // Generación de celdas para la vista de mes
  const primerDiaMes = new Date(anioActual, mesActual, 1).getDay();
  const diasEnMes = new Date(anioActual, mesActual + 1, 0).getDate();

  const celdasCalendario: Array<{ dia: number | null; fechaStr: string | null }> = [];
  for (let i = 0; i < primerDiaMes; i++) {
    celdasCalendario.push({ dia: null, fechaStr: null });
  }
  for (let d = 1; d <= diasEnMes; d++) {
    const mm = String(mesActual + 1).padStart(2, '0');
    const dd = String(d).padStart(2, '0');
    celdasCalendario.push({ dia: d, fechaStr: `${anioActual}-${mm}-${dd}` });
  }

  const eventosPorFecha = React.useMemo(() => {
    const mapa: Record<string, EventoCalendario[]> = {};
    if (!Array.isArray(eventos)) return mapa;
    eventos.forEach((ev) => {
      const fecha = ev.fecha_evento || ev.fecha_publicacion;
      if (fecha) {
        const f = fecha.split('T')[0];
        if (!mapa[f]) mapa[f] = [];
        mapa[f].push(ev);
      }
    });
    return mapa;
  }, [eventos]);

  return (
    <div className="container-fluid py-2">
      {/* Encabezado */}
      <div className="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mb-4">
        <div>
          <h2 className="fw-bold mb-1 d-flex align-items-center gap-2">
            <CalendarIcon className="text-primary" size={28} />
            <span>Calendario Institucional y Eventos</span>
          </h2>
          <p className="text-secondary small mb-0">
            Agenda oficial de asambleas, reuniones gremiales, aniversarios y actividades del sindicato.
          </p>
        </div>
        <div className="d-flex align-items-center gap-2">
          <div className="btn-group btn-group-sm">
            <button
              type="button"
              className={`btn ${vistaModo === 'mes' ? 'btn-primary' : 'btn-outline-secondary'}`}
              onClick={() => setVistaModo('mes')}
              title="Vista cuadrícula mensual"
            >
              <CalendarDays size={15} />
            </button>
            <button
              type="button"
              className={`btn ${vistaModo === 'lista' ? 'btn-primary' : 'btn-outline-secondary'}`}
              onClick={() => setVistaModo('lista')}
              title="Vista lista cronológica"
            >
              <List size={15} />
            </button>
          </div>
          <button
            type="button"
            className="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1"
            onClick={cargarEventos}
            disabled={cargando}
            title="Refrescar agenda"
          >
            <RefreshCw size={14} className={cargando ? 'animate-spin' : ''} />
          </button>
        </div>
      </div>

      {errorCarga && (
        <div className="alert alert-danger d-flex align-items-center gap-2 mb-4" role="alert">
          <AlertTriangle size={18} />
          <div>{errorCarga}</div>
        </div>
      )}

      {/* Navegación de Mes */}
      <div className="card shadow-sm border-0 rounded-3 mb-4 p-2 p-sm-3 bg-body d-flex flex-row align-items-center justify-content-between gap-2">
        <button
          type="button"
          className="btn btn-sm btn-outline-secondary d-flex align-items-center gap-1"
          onClick={() => cambiarMes(-1)}
          aria-label="Mes Anterior"
        >
          <ChevronLeft size={16} />
          <span className="d-none d-sm-inline">Mes Anterior</span>
        </button>
        <h4 className="fw-bold mb-0 text-primary fs-5 fs-sm-4 text-center">
          {NOMBRES_MESES[mesActual]} {anioActual}
        </h4>
        <button
          type="button"
          className="btn btn-sm btn-outline-secondary d-flex align-items-center gap-1"
          onClick={() => cambiarMes(1)}
          aria-label="Mes Siguiente"
        >
          <span className="d-none d-sm-inline">Mes Siguiente</span>
          <ChevronRight size={16} />
        </button>
      </div>

      {cargando ? (
        <div className="p-5 text-center text-secondary card shadow-sm border-0 rounded-3 bg-body">
          <div className="spinner-border spinner-border-sm text-primary mb-2" role="status" />
          <div className="small">Cargando eventos del calendario...</div>
        </div>
      ) : vistaModo === 'mes' ? (
        /* Cuadrícula de Mes */
        <div className="card shadow-sm border-0 rounded-3 overflow-hidden bg-body">
          <div className="calendar-scroll-wrap">
            <div className="calendar-scroll-grid">
              <div className="row g-0 border-bottom text-center text-secondary small fw-bold text-uppercase py-2 bg-body-tertiary">
                {DIAS_SEMANA.map((dia) => (
                  <div key={dia} className="col">
                    {dia}
                  </div>
                ))}
              </div>
              <div className="row g-0">
                {celdasCalendario.map((celda, idx) => {
                  const eventosDelDia = celda.fechaStr ? eventosPorFecha[celda.fechaStr] || [] : [];
                  return (
                    <div
                      key={idx}
                      className="col p-2 border-bottom border-end position-relative"
                      style={{
                        minWidth: '14.28%',
                        maxWidth: '14.28%',
                        minHeight: '100px',
                        backgroundColor: celda.dia === null ? 'var(--bs-tertiary-bg)' : 'transparent',
                      }}
                    >
                      {celda.dia && (
                        <>
                          <div className="fw-semibold small text-secondary mb-1">{celda.dia}</div>
                          <div className="d-flex flex-column gap-1">
                            {eventosDelDia.map((ev) => (
                              <button
                                key={ev.id}
                                type="button"
                                className="btn btn-sm p-1 text-start text-truncate rounded-1 border-0"
                                style={{
                                  fontSize: '0.72rem',
                                  backgroundColor: 'rgba(13, 110, 253, 0.12)',
                                  color: '#0d6efd',
                                }}
                                onClick={() => setEventoSeleccionado(ev)}
                                title={ev.titulo}
                              >
                                <strong>{ev.hora_evento ? `${ev.hora_evento} ` : ''}</strong>
                                {ev.titulo}
                              </button>
                            ))}
                          </div>
                        </>
                      )}
                    </div>
                  );
                })}
              </div>
            </div>
          </div>
        </div>
      ) : (
        /* Vista de Lista */
        <div className="card shadow-sm border-0 rounded-3 overflow-hidden bg-body">
          {!Array.isArray(eventos) || eventos.length === 0 ? (
            <EstadoVacio
              icono={<CalendarIcon size={32} />}
              titulo="No hay eventos programados"
              explicacion="Aún no se han publicado eventos ni asambleas para esta gestión."
            />
          ) : (
            <div className="list-group list-group-flush">
              {eventos.map((ev) => (
                <div
                  key={ev.id}
                  className="list-group-item p-3 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3"
                >
                  <div>
                    <div className="d-flex align-items-center gap-2 mb-1">
                      <span className="badge bg-primary-subtle text-primary border border-primary-subtle text-capitalize">
                        {ev.tipo}
                      </span>
                      {ev.fecha_evento && (
                        <span className="small text-secondary fw-semibold">
                          {new Date(ev.fecha_evento).toLocaleDateString('es-BO', { dateStyle: 'long' })}
                          {ev.hora_evento && ` a las ${ev.hora_evento}`}
                        </span>
                      )}
                    </div>
                    <h5 className="fw-bold mb-1 text-body">{ev.titulo}</h5>
                    <p className="small text-muted mb-0" style={{ maxWidth: '600px' }}>
                      {ev.contenido}
                    </p>
                    {ev.lugar_evento && (
                      <div className="small text-secondary d-flex align-items-center gap-1 mt-1">
                        <MapPin size={13} className="text-danger" />
                        <span>{ev.lugar_evento}</span>
                      </div>
                    )}
                  </div>
                  <button
                    type="button"
                    className="btn btn-sm btn-outline-primary align-self-start align-self-md-center flex-shrink-0"
                    onClick={() => setEventoSeleccionado(ev)}
                  >
                    Ver Detalles
                  </button>
                </div>
              ))}
            </div>
          )}
        </div>
      )}

      {/* Modal Detalle Evento */}
      {eventoSeleccionado && (
        <div
          className="modal show d-block"
          style={{ backgroundColor: 'rgba(0,0,0,0.5)' }}
          tabIndex={-1}
          role="dialog"
          aria-modal="true"
        >
          <div className="modal-dialog modal-dialog-centered modal-dialog-custom modal-lg">
            <div className="modal-content border-0 shadow-lg rounded-3">
              <div className="modal-header border-bottom px-4 py-3">
                <h5 className="modal-title fw-bold d-flex align-items-center gap-2">
                  <CalendarIcon size={20} className="text-primary" />
                  <span>{eventoSeleccionado.titulo}</span>
                </h5>
                <button
                  type="button"
                  className="btn-close"
                  onClick={() => setEventoSeleccionado(null)}
                  aria-label="Cerrar"
                />
              </div>
              <div className="modal-body px-4 py-3">
                <div className="mb-3 d-flex gap-2">
                  <span className="badge bg-primary-subtle text-primary border border-primary-subtle text-capitalize">
                    {eventoSeleccionado.tipo}
                  </span>
                </div>

                <p className="text-body mb-3" style={{ whiteSpace: 'pre-line' }}>
                  {eventoSeleccionado.contenido}
                </p>

                {(eventoSeleccionado.fecha_evento || eventoSeleccionado.lugar_evento) && (
                  <div className="p-3 bg-body-tertiary rounded-3 border mb-3">
                    {eventoSeleccionado.fecha_evento && (
                      <div className="small text-secondary d-flex align-items-center gap-1 mb-1">
                        <Clock size={14} className="text-primary" />
                        <strong>Fecha y Hora:</strong>{' '}
                        {new Date(eventoSeleccionado.fecha_evento).toLocaleDateString('es-BO', { dateStyle: 'full' })}
                        {eventoSeleccionado.hora_evento && ` a las ${eventoSeleccionado.hora_evento}`}
                      </div>
                    )}
                    {eventoSeleccionado.lugar_evento && (
                      <div className="small text-secondary d-flex align-items-center gap-1">
                        <MapPin size={14} className="text-danger" />
                        <strong>Lugar de Encuentro:</strong> {eventoSeleccionado.lugar_evento}
                      </div>
                    )}
                  </div>
                )}

                {eventoSeleccionado.orden_del_dia && (
                  <div className="p-3 bg-body-tertiary rounded-3 border">
                    <strong className="small text-secondary d-block mb-1">Orden del Día:</strong>
                    <div className="small text-body" style={{ whiteSpace: 'pre-line' }}>
                      {eventoSeleccionado.orden_del_dia}
                    </div>
                  </div>
                )}
              </div>
              <div className="modal-footer border-top px-4 py-2 bg-body-tertiary">
                <button
                  type="button"
                  className="btn btn-sm btn-secondary"
                  onClick={() => setEventoSeleccionado(null)}
                >
                  Cerrar
                </button>
              </div>
            </div>
          </div>
        </div>
      )}
    </div>
  );
};

export default Calendario;
