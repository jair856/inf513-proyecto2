import React, { useState, useEffect, useCallback } from 'react';
import { useForm } from 'react-hook-form';
import { zodResolver } from '@hookform/resolvers/zod';
import { z } from 'zod';
import {
  Megaphone,
  PlusCircle,
  RefreshCw,
  Edit3,
  Calendar,
  MapPin,
  AlertTriangle,
  Send,
  Eye,
} from 'lucide-react';
import { api } from '@/services/api';
import { useAviso } from '@/hooks/useAviso';
import { EstadoVacio } from '@/components/common/EstadoVacio';
import { TablaTarjetas } from '@/components/tablas/TablaTarjetas';

interface AvisoItem {
  id: number;
  tipo: 'comunicado' | 'convocatoria' | 'actividad' | 'aviso';
  titulo: string;
  contenido: string;
  fecha_evento?: string | null;
  hora_evento?: string | null;
  lugar_evento?: string | null;
  orden_del_dia?: string | null;
  estado: 'borrador' | 'pendiente_aprobacion' | 'publicado' | 'devuelto';
  observacion?: string | null;
  created_at: string;
  redactor?: { id: number; name: string } | null;
}

const TIPOS_AVISO = [
  { valor: 'comunicado', etiqueta: 'Comunicado Oficial' },
  { valor: 'convocatoria', etiqueta: 'Convocatoria a Asamblea' },
  { valor: 'actividad', etiqueta: 'Actividad Gremial / Evento' },
  { valor: 'aviso', etiqueta: 'Aviso General' },
];

const esquemaAviso = z.object({
  tipo: z.enum(['comunicado', 'convocatoria', 'actividad', 'aviso']),
  titulo: z.string().min(4, 'El título debe tener al menos 4 caracteres.'),
  contenido: z.string().min(10, 'El contenido debe tener al menos 10 caracteres.'),
  fecha_evento: z.string().optional(),
  hora_evento: z.string().optional(),
  lugar_evento: z.string().optional(),
  orden_del_dia: z.string().optional(),
});

type FormAviso = z.infer<typeof esquemaAviso>;

export const RedaccionAvisos: React.FC = () => {
  const { avisar } = useAviso();

  const [avisos, setAvisos] = useState<AvisoItem[]>([]);
  const [cargando, setCargando] = useState<boolean>(true);
  const [errorCarga, setErrorCarga] = useState<string | null>(null);

  // Modales
  const [modalAbierto, setModalAbierto] = useState<boolean>(false);
  const [avisoAEditar, setAvisoAEditar] = useState<AvisoItem | null>(null);
  const [avisoVerDetalle, setAvisoVerDetalle] = useState<AvisoItem | null>(null);

  const [guardando, setGuardando] = useState<boolean>(false);
  const [errorServidor, setErrorServidor] = useState<string | null>(null);

  const {
    register,
    handleSubmit,
    reset,
    watch,
    formState: { errors },
  } = useForm<FormAviso>({
    resolver: zodResolver(esquemaAviso),
    defaultValues: {
      tipo: 'comunicado',
      titulo: '',
      contenido: '',
      fecha_evento: '',
      hora_evento: '',
      lugar_evento: '',
      orden_del_dia: '',
    },
  });

  const tipoSeleccionado = watch('tipo');
  const esConvocatoriaOActividad = tipoSeleccionado === 'convocatoria' || tipoSeleccionado === 'actividad';

  const cargarAvisos = useCallback(async () => {
    setCargando(true);
    setErrorCarga(null);
    try {
      const res = await api.get<AvisoItem[]>('/avisos');
      setAvisos(res.data);
    } catch (err: any) {
      setErrorCarga(
        err?.response?.data?.message || 'Error al obtener la lista de comunicados y avisos.'
      );
    } finally {
      setCargando(false);
    }
  }, []);

  useEffect(() => {
    void cargarAvisos();
  }, [cargarAvisos]);

  const abrirModalCrear = () => {
    setAvisoAEditar(null);
    reset({
      tipo: 'comunicado',
      titulo: '',
      contenido: '',
      fecha_evento: '',
      hora_evento: '',
      lugar_evento: '',
      orden_del_dia: '',
    });
    setErrorServidor(null);
    setModalAbierto(true);
  };

  const abrirModalEditar = (aviso: AvisoItem) => {
    setAvisoAEditar(aviso);
    reset({
      tipo: aviso.tipo,
      titulo: aviso.titulo,
      contenido: aviso.contenido,
      fecha_evento: aviso.fecha_evento ? aviso.fecha_evento.split('T')[0] : '',
      hora_evento: aviso.hora_evento || '',
      lugar_evento: aviso.lugar_evento || '',
      orden_del_dia: aviso.orden_del_dia || '',
    });
    setErrorServidor(null);
    setModalAbierto(true);
  };

  const onSubmitAviso = async (valores: FormAviso, comoBorrador: boolean = false) => {
    setGuardando(true);
    setErrorServidor(null);
    try {
      if (avisoAEditar) {
        const res = await api.put(`/avisos/${avisoAEditar.id}`, {
          ...valores,
          enviar_aprobacion: !comoBorrador,
        });
        avisar(
          res.data.message ||
            (comoBorrador
              ? 'Borrador actualizado correctamente.'
              : 'Aviso corregido y enviado a Presidencia para su aprobación.'),
          'success'
        );
      } else {
        const res = await api.post('/avisos', {
          ...valores,
          guardar_como_borrador: comoBorrador,
        });
        avisar(
          res.data.message ||
            (comoBorrador
              ? 'Borrador guardado correctamente.'
              : 'Aviso redactado y enviado a Presidencia para su revisión y aprobación.'),
          'success'
        );
      }
      setModalAbierto(false);
      await cargarAvisos();
    } catch (err: any) {
      setErrorServidor(
        err?.response?.data?.message || 'Error al guardar el comunicado o convocatoria.'
      );
    } finally {
      setGuardando(false);
    }
  };

  const formatearBadgeEstado = (estado: string) => {
    switch (estado) {
      case 'publicado':
        return <span className="badge bg-success-subtle text-success border border-success-subtle">Publicado Oficial</span>;
      case 'pendiente_aprobacion':
        return <span className="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Pendiente Aprobación</span>;
      case 'devuelto':
        return <span className="badge bg-danger-subtle text-danger border border-danger-subtle">Devuelto con Observación</span>;
      case 'borrador':
      default:
        return <span className="badge bg-secondary-subtle text-secondary border">Borrador</span>;
    }
  };

  return (
    <div className="container-fluid py-2">
      {/* Encabezado */}
      <div className="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mb-4">
        <div>
          <h2 className="fw-bold mb-1 d-flex align-items-center gap-2">
            <Megaphone className="text-primary" size={28} />
            <span>Redacción de Comunicados y Convocatorias</span>
          </h2>
          <p className="text-secondary small mb-0">
            Redacción oficial por Secretaría General para asambleas, eventos gremiales y avisos docentes.
          </p>
        </div>
        <div className="d-flex flex-wrap align-items-center gap-2">
          <button
            type="button"
            className="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-2"
            onClick={cargarAvisos}
            disabled={cargando}
            title="Refrescar lista"
          >
            <RefreshCw size={15} className={cargando ? 'animate-spin' : ''} />
            <span>Actualizar</span>
          </button>
          <button
            type="button"
            className="btn btn-sm btn-primary d-inline-flex align-items-center gap-2"
            onClick={abrirModalCrear}
          >
            <PlusCircle size={16} />
            <span>Redactar Aviso</span>
          </button>
        </div>
      </div>

      {errorCarga && (
        <div className="alert alert-danger d-flex align-items-center gap-2 mb-4" role="alert">
          <AlertTriangle size={18} />
          <div>{errorCarga}</div>
        </div>
      )}

      {/* Lista de Avisos */}
      <div className="card shadow-sm border-0 rounded-3 overflow-hidden bg-body">
        {cargando ? (
          <div className="p-5 text-center text-secondary">
            <div className="spinner-border spinner-border-sm text-primary mb-2" role="status" />
            <div className="small">Cargando avisos redactados...</div>
          </div>
        ) : avisos.length === 0 ? (
          <EstadoVacio
            icono={<Megaphone size={32} />}
            titulo="No hay avisos redactados"
            explicacion="Presione 'Redactar Aviso' para crear una nueva convocatoria o comunicado."
          />
        ) : (
          <TablaTarjetas className="table-hover">
            <thead className="table-light text-secondary small text-uppercase">
              <tr>
                <th>Tipo y Título</th>
                <th>Fecha de Evento / Publicación</th>
                <th>Estado</th>
                <th className="text-end pe-4">Acciones</th>
              </tr>
            </thead>
            <tbody className="small">
              {avisos.map((av) => (
                <tr key={av.id}>
                  <td data-label="Aviso">
                    <div className="min-w-0">
                      <div className="fw-semibold text-body text-break">{av.titulo}</div>
                      <div className="text-muted text-break" style={{ fontSize: '0.75rem' }}>
                        {av.contenido}
                      </div>
                      {av.observacion && av.estado === 'devuelto' && (
                        <div className="text-danger small mt-1 text-break">
                          <strong>Observación de Presidencia:</strong> {av.observacion}
                        </div>
                      )}
                    </div>
                  </td>
                  <td data-label="Fecha" className="text-secondary">
                    {av.fecha_evento ? (
                      <div className="d-flex flex-wrap align-items-center gap-1">
                        <Calendar size={13} className="text-primary flex-shrink-0" />
                        <span>{new Date(av.fecha_evento).toLocaleDateString('es-BO', { dateStyle: 'medium' })}</span>
                        {av.hora_evento && <span className="text-muted">({av.hora_evento})</span>}
                      </div>
                    ) : (
                      <span className="text-muted">
                        {new Date(av.created_at).toLocaleDateString('es-BO', { dateStyle: 'short' })}
                      </span>
                    )}
                  </td>
                  <td data-label="Estado">{formatearBadgeEstado(av.estado)}</td>
                  <td data-label="Acciones" className="text-end pe-4 celda-acciones">
                    <div className="btn-group btn-group-sm">
                      <button
                        type="button"
                        className="btn btn-outline-secondary d-inline-flex align-items-center gap-1"
                        onClick={() => setAvisoVerDetalle(av)}
                        title="Ver contenido completo"
                        aria-label="Ver contenido completo"
                      >
                        <Eye size={14} />
                        <span className="d-sm-none">Ver</span>
                      </button>
                      {(av.estado === 'borrador' || av.estado === 'devuelto') && (
                        <button
                          type="button"
                          className="btn btn-outline-primary d-inline-flex align-items-center gap-1"
                          onClick={() => abrirModalEditar(av)}
                          title="Editar y reenviar"
                          aria-label="Editar y reenviar"
                        >
                          <Edit3 size={14} />
                          <span className="d-sm-none">Editar</span>
                        </button>
                      )}
                    </div>
                  </td>
                </tr>
              ))}
            </tbody>
          </TablaTarjetas>
        )}
      </div>

      {/* Modal Redactar / Editar */}
      {modalAbierto && (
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
                  <Megaphone size={20} className="text-primary" />
                  <span>{avisoAEditar ? 'Editar Aviso' : 'Redactar Nuevo Comunicado o Convocatoria'}</span>
                </h5>
                <button
                  type="button"
                  className="btn-close"
                  onClick={() => setModalAbierto(false)}
                  aria-label="Cerrar"
                />
              </div>

              <form onSubmit={handleSubmit((valores) => onSubmitAviso(valores, false))}>
                <div className="modal-body px-4 py-3">
                  <div className="row g-3">
                    <div className="col-12 col-md-4">
                      <label htmlFor="aviso-tipo" className="form-label small fw-semibold">Tipo </label>
                      <select id="aviso-tipo" className="form-select form-select-sm" {...register('tipo')}>
                        {TIPOS_AVISO.map((t) => (
                          <option key={t.valor} value={t.valor}>
                            {t.etiqueta}
                          </option>
                        ))}
                      </select>
                    </div>

                    <div className="col-12 col-md-8">
                      <label htmlFor="aviso-titulo" className="form-label small fw-semibold">Título </label>
                      <input
                        id="aviso-titulo"
                        type="text"
                        className={`form-control form-control-sm ${errors.titulo ? 'is-invalid' : ''}`}
                        placeholder="Ej. Convocatoria a Asamblea General Ordinaria"
                        {...register('titulo')}
                      />
                      {errors.titulo && <div className="invalid-feedback">{errors.titulo.message}</div>}
                    </div>

                    <div className="col-12">
                      <label htmlFor="aviso-contenido" className="form-label small fw-semibold">Contenido Principal </label>
                      <textarea
                        id="aviso-contenido"
                        rows={4}
                        className={`form-control form-control-sm ${errors.contenido ? 'is-invalid' : ''}`}
                        placeholder="Redacte el texto del comunicado o convocatoria..."
                        {...register('contenido')}
                      />
                      {errors.contenido && <div className="invalid-feedback">{errors.contenido.message}</div>}
                    </div>

                    {esConvocatoriaOActividad && (
                      <>
                        <div className="col-12 col-md-4">
                          <label htmlFor="aviso-fecha-evento" className="form-label small fw-semibold">Fecha del Evento</label>
                          <input id="aviso-fecha-evento" type="date" className="form-control form-control-sm" {...register('fecha_evento')} />
                        </div>
                        <div className="col-12 col-md-4">
                          <label htmlFor="aviso-hora-evento" className="form-label small fw-semibold">Hora</label>
                          <input id="aviso-hora-evento" type="time" className="form-control form-control-sm" {...register('hora_evento')} />
                        </div>
                        <div className="col-12 col-md-4">
                          <label htmlFor="aviso-lugar-evento" className="form-label small fw-semibold">Lugar</label>
                          <input
                            id="aviso-lugar-evento"
                            type="text"
                            className="form-control form-control-sm"
                            placeholder="Ej. Auditorio de Informática"
                            {...register('lugar_evento')}
                          />
                        </div>
                        <div className="col-12">
                          <label htmlFor="aviso-orden-dia" className="form-label small fw-semibold">Orden del Día / Puntos a Tratar</label>
                          <textarea
                            id="aviso-orden-dia"
                            rows={3}
                            className="form-control form-control-sm"
                            placeholder="1. Verificación de quórum&#10;2. Informe de gestión&#10;3. Varios..."
                            {...register('orden_del_dia')}
                          />
                        </div>
                      </>
                    )}
                  </div>

                  {errorServidor && (
                    <div className="alert alert-danger py-2 px-3 mt-3 d-flex align-items-center gap-2" role="alert">
                      <AlertTriangle size={18} className="flex-shrink-0" />
                      <div className="small">{errorServidor}</div>
                    </div>
                  )}
                </div>

                <div className="modal-footer border-top px-4 py-2 bg-body-tertiary">
                  <button
                    type="button"
                    className="btn btn-sm btn-outline-secondary"
                    onClick={() => setModalAbierto(false)}
                    disabled={guardando}
                  >
                    Cancelar
                  </button>
                  <button
                    type="button"
                    className="btn btn-sm btn-outline-primary"
                    onClick={handleSubmit((valores) => onSubmitAviso(valores, true))}
                    disabled={guardando}
                  >
                    Guardar Borrador
                  </button>
                  <button
                    type="submit"
                    className="btn btn-sm btn-primary d-inline-flex align-items-center gap-1"
                    disabled={guardando}
                  >
                    {guardando && <span className="spinner-border spinner-border-sm" role="status" />}
                    <Send size={14} />
                    <span>{avisoAEditar ? 'Guardar y Enviar a Presidencia' : 'Enviar a Presidencia'}</span>
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      )}

      {/* Modal Ver Detalle */}
      {avisoVerDetalle && (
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
                <h5 className="modal-title fw-bold">{avisoVerDetalle.titulo}</h5>
                <button
                  type="button"
                  className="btn-close"
                  onClick={() => setAvisoVerDetalle(null)}
                  aria-label="Cerrar"
                />
              </div>
              <div className="modal-body px-4 py-3">
                <div className="mb-3 d-flex gap-2">
                  {formatearBadgeEstado(avisoVerDetalle.estado)}
                  <span className="badge bg-primary-subtle text-primary border border-primary-subtle text-capitalize">
                    {avisoVerDetalle.tipo}
                  </span>
                </div>
                <p className="text-body whitespace-pre-line mb-3" style={{ whiteSpace: 'pre-line' }}>
                  {avisoVerDetalle.contenido}
                </p>

                {(avisoVerDetalle.fecha_evento || avisoVerDetalle.lugar_evento) && (
                  <div className="p-3 bg-body-tertiary rounded-3 border mb-3">
                    {avisoVerDetalle.fecha_evento && (
                      <div className="small text-secondary d-flex align-items-center gap-1 mb-1">
                        <Calendar size={14} />
                        <strong>Fecha del evento:</strong>{' '}
                        {new Date(avisoVerDetalle.fecha_evento).toLocaleDateString('es-BO', { dateStyle: 'full' })}
                        {avisoVerDetalle.hora_evento && ` a las ${avisoVerDetalle.hora_evento}`}
                      </div>
                    )}
                    {avisoVerDetalle.lugar_evento && (
                      <div className="small text-secondary d-flex align-items-center gap-1">
                        <MapPin size={14} />
                        <strong>Lugar:</strong> {avisoVerDetalle.lugar_evento}
                      </div>
                    )}
                  </div>
                )}

                {avisoVerDetalle.orden_del_dia && (
                  <div className="p-3 bg-body-tertiary rounded-3 border">
                    <strong className="small text-secondary d-block mb-1">Orden del Día:</strong>
                    <div className="small text-body" style={{ whiteSpace: 'pre-line' }}>
                      {avisoVerDetalle.orden_del_dia}
                    </div>
                  </div>
                )}
              </div>
              <div className="modal-footer border-top px-4 py-2 bg-body-tertiary">
                <button
                  type="button"
                  className="btn btn-sm btn-secondary"
                  onClick={() => setAvisoVerDetalle(null)}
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

export default RedaccionAvisos;
