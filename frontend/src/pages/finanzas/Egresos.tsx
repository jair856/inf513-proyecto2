import React, { useState, useEffect, useCallback } from 'react';
import { useForm } from 'react-hook-form';
import { zodResolver } from '@hookform/resolvers/zod';
import { z } from 'zod';
import {
  Receipt,
  PlusCircle,
  RefreshCw,
  CheckCircle,
  XCircle,
  FileCheck,
  Eye,
  AlertTriangle,
  Clock,
  Filter,
} from 'lucide-react';
import { api } from '@/services/api';
import { useAuth } from '@/hooks/useAuth';
import { useAviso } from '@/hooks/useAviso';
import { useConfirm } from '@/hooks/useConfirm';
import { useArchivo } from '@/hooks/useArchivo';
import { EstadoVacio } from '@/components/common/EstadoVacio';
import { TablaTarjetas } from '@/components/tablas/TablaTarjetas';

interface EgresoItem {
  id: number;
  fecha: string;
  concepto: string;
  justificacion: string;
  monto: number;
  estado: 'pendiente' | 'autorizado' | 'rechazado' | 'ejecutado';
  motivo_rechazo?: string | null;
  monto_real?: number | null;
  justificativo_diferencia?: string | null;
  comprobante_ejecucion_path?: string | null;
  fecha_autorizacion?: string | null;
  fecha_ejecucion?: string | null;
  registrador?: { id: number; name: string } | null;
  autorizador?: { id: number; name: string } | null;
  ejecutor?: { id: number; name: string } | null;
}

interface SaldoFinanciero {
  total_ingresos: number;
  total_egresos_autorizados: number;
  total_egresos_ejecutados: number;
  saldo_disponible: number;
  saldo_comprometido: number;
  egresos_pendientes_monto: number;
  egresos_pendientes_cantidad: number;
}

const esquemaCrearEgreso = z.object({
  concepto: z.string().min(5, 'El concepto debe tener al menos 5 caracteres.'),
  justificacion: z.string().min(10, 'La justificación debe tener al menos 10 caracteres.'),
  monto: z.number().positive('El monto debe ser mayor a 0.'),
});

type FormCrearEgreso = z.infer<typeof esquemaCrearEgreso>;

export const Egresos: React.FC = () => {
  const { user } = useAuth();
  const { avisar } = useAviso();
  const { confirmar } = useConfirm();
  const { abrirArchivo, descargando } = useArchivo();

  const [egresos, setEgresos] = useState<EgresoItem[]>([]);
  const [saldo, setSaldo] = useState<SaldoFinanciero | null>(null);
  const [cargando, setCargando] = useState<boolean>(true);
  const [errorCarga, setErrorCarga] = useState<string | null>(null);
  const [filtroEstado, setFiltroEstado] = useState<string>('todos');

  // Modales
  const [modalCrearAbierto, setModalCrearAbierto] = useState<boolean>(false);
  const [modalRechazarAbierto, setModalRechazarAbierto] = useState<boolean>(false);
  const [modalEjecutarAbierto, setModalEjecutarAbierto] = useState<boolean>(false);
  const [egresoSeleccionado, setEgresoSeleccionado] = useState<EgresoItem | null>(null);

  // Form states
  const [guardando, setGuardando] = useState<boolean>(false);
  const [errorServidor, setErrorServidor] = useState<string | null>(null);

  // Rechazo
  const [motivoRechazo, setMotivoRechazo] = useState<string>('');

  // Ejecución
  const [montoReal, setMontoReal] = useState<number>(0);
  const [justificativoDif, setJustificativoDif] = useState<string>('');
  const [archivoComprobante, setArchivoComprobante] = useState<File | null>(null);

  const puedeCrear = user?.permisos?.includes('egresos.crear');
  const puedeAutorizar = user?.permisos?.includes('egresos.autorizar');
  const puedeEjecutar = user?.permisos?.includes('egresos.ejecutar');

  const {
    register,
    handleSubmit,
    reset,
    formState: { errors },
  } = useForm<FormCrearEgreso>({
    resolver: zodResolver(esquemaCrearEgreso),
    defaultValues: {
      concepto: '',
      justificacion: '',
      monto: 0,
    },
  });

  const cargarDatos = useCallback(async () => {
    setCargando(true);
    setErrorCarga(null);
    try {
      const [resSaldo, resEgresos] = await Promise.all([
        api.get<SaldoFinanciero>('/finanzas/saldo'),
        api.get<EgresoItem[]>('/finanzas/egresos'),
      ]);
      setSaldo(resSaldo.data);
      setEgresos(resEgresos.data);
    } catch (err: any) {
      setErrorCarga(
        err?.response?.data?.message || 'Error al obtener la información de egresos y saldo.'
      );
    } finally {
      setCargando(false);
    }
  }, []);

  useEffect(() => {
    void cargarDatos();
  }, [cargarDatos]);

  const abrirModalCrear = () => {
    reset({
      concepto: '',
      justificacion: '',
      monto: 0,
    });
    setErrorServidor(null);
    setModalCrearAbierto(true);
  };

  const onSubmitCrear = async (valores: FormCrearEgreso) => {
    setGuardando(true);
    setErrorServidor(null);
    try {
      const res = await api.post('/finanzas/egresos', valores);
      avisar(res.data.message || 'Solicitud de egreso registrada con éxito.', 'success');
      setModalCrearAbierto(false);
      await cargarDatos();
    } catch (err: any) {
      setErrorServidor(
        err?.response?.data?.message || 'No se pudo registrar la solicitud de egreso.'
      );
    } finally {
      setGuardando(false);
    }
  };

  const handleAutorizar = async (egreso: EgresoItem) => {
    const confirmado = await confirmar({
      titulo: '¿Autorizar solicitud de egreso?',
      mensaje: `Se autorizará el desembolso presupuestario para "${egreso.concepto}" por un monto estimado de ${egreso.monto} Bs. El saldo bajará al ejecutarse el gasto con su comprobante correspondiente.`,
      textoConfirmar: 'Autorizar Solicitud',
    });

    if (!confirmado) return;

    try {
      const res = await api.post(`/finanzas/egresos/${egreso.id}/autorizar`);
      avisar(res.data.message || 'Egreso autorizado exitosamente.', 'success');
      await cargarDatos();
    } catch (err: any) {
      avisar(err?.response?.data?.message || 'Error al autorizar el egreso.', 'danger');
    }
  };

  const abrirModalRechazo = (egreso: EgresoItem) => {
    setEgresoSeleccionado(egreso);
    setMotivoRechazo('');
    setErrorServidor(null);
    setModalRechazarAbierto(true);
  };

  const handleConfirmarRechazo = async () => {
    if (!egresoSeleccionado) return;
    if (motivoRechazo.trim().length < 5) {
      setErrorServidor('Debe especificar un motivo de rechazo claro (mínimo 5 caracteres).');
      return;
    }

    setGuardando(true);
    setErrorServidor(null);
    try {
      const res = await api.post(`/finanzas/egresos/${egresoSeleccionado.id}/rechazar`, {
        motivo_rechazo: motivoRechazo,
      });
      avisar(res.data.message || 'Solicitud de egreso rechazada.', 'success');
      setModalRechazarAbierto(false);
      await cargarDatos();
    } catch (err: any) {
      setErrorServidor(err?.response?.data?.message || 'Error al rechazar el egreso.');
    } finally {
      setGuardando(false);
    }
  };

  const abrirModalEjecucion = (egreso: EgresoItem) => {
    setEgresoSeleccionado(egreso);
    setMontoReal(Number(egreso.monto));
    setJustificativoDif('');
    setArchivoComprobante(null);
    setErrorServidor(null);
    setModalEjecutarAbierto(true);
  };

  const handleConfirmarEjecucion = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!egresoSeleccionado) return;

    if (!archivoComprobante) {
      setErrorServidor('Debe adjuntar el archivo del comprobante de respaldo (PDF o imagen).');
      return;
    }

    const difiere = Number(montoReal) !== Number(egresoSeleccionado.monto);
    if (difiere && justificativoDif.trim().length < 5) {
      setErrorServidor(
        'El monto real ejecutado difiere del monto solicitado. Debe ingresar un justificativo obligatorio de la diferencia.'
      );
      return;
    }

    const formData = new FormData();
    formData.append('monto_real', montoReal.toString());
    formData.append('comprobante_ejecucion', archivoComprobante);
    if (difiere) {
      formData.append('justificativo', justificativoDif);
    }

    setGuardando(true);
    setErrorServidor(null);
    try {
      const res = await api.post(`/finanzas/egresos/${egresoSeleccionado.id}/ejecutar`, formData, {
        headers: { 'Content-Type': 'multipart/form-data' },
      });
      avisar(res.data.message || 'Egreso ejecutado y respaldado exitosamente.', 'success');
      setModalEjecutarAbierto(false);
      await cargarDatos();
    } catch (err: any) {
      setErrorServidor(err?.response?.data?.message || 'Error al ejecutar el egreso.');
    } finally {
      setGuardando(false);
    }
  };

  const formatearBs = (val: number | undefined) => {
    return new Intl.NumberFormat('es-BO', {
      style: 'currency',
      currency: 'BOB',
      minimumFractionDigits: 2,
    }).format(val || 0);
  };

  const egresosFiltrados = egresos.filter((eg) => {
    if (filtroEstado === 'todos') return true;
    return eg.estado === filtroEstado;
  });

  return (
    <div className="container-fluid py-2">
      {/* Encabezado */}
      <div className="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mb-4">
        <div>
          <h2 className="fw-bold mb-1 d-flex align-items-center gap-2">
            <Receipt className="text-primary" size={28} />
            <span>Gestión de Egresos Institucionales</span>
          </h2>
          <p className="text-secondary small mb-0">
            Registro, autorización por Presidencia y ejecución financiera con respaldo comprobable.
          </p>
        </div>
        <div className="d-flex flex-wrap align-items-center gap-2">
          <button
            type="button"
            className="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-2"
            onClick={cargarDatos}
            disabled={cargando}
            title="Refrescar egresos"
          >
            <RefreshCw size={15} className={cargando ? 'animate-spin' : ''} />
            <span>Actualizar</span>
          </button>
          {puedeCrear && (
            <button
              type="button"
              className="btn btn-sm btn-primary d-inline-flex align-items-center gap-2"
              onClick={abrirModalCrear}
            >
              <PlusCircle size={16} />
              <span>Solicitar Egreso</span>
            </button>
          )}
        </div>
      </div>

      {errorCarga && (
        <div className="alert alert-danger d-flex align-items-center gap-2 mb-4" role="alert">
          <AlertTriangle size={18} />
          <div>{errorCarga}</div>
        </div>
      )}

      {/* Tarjetas de Saldo Superior */}
      {saldo && (
        <div className="row g-3 mb-4">
          <div className="col-12 col-sm-6 col-xl-3">
            <div className="card shadow-sm border-0 rounded-3 p-3 bg-body h-100">
              <span className="text-secondary small text-uppercase fw-semibold">Saldo Disponible</span>
              <h4 className="fw-bold mt-1 mb-0 text-success">{formatearBs(saldo.saldo_disponible)}</h4>
              <span className="text-muted" style={{ fontSize: '0.75rem' }}>
                Ingresos menos egresos ejecutados
              </span>
            </div>
          </div>
          <div className="col-12 col-sm-6 col-xl-3">
            <div className="card shadow-sm border-0 rounded-3 p-3 bg-body h-100">
              <span className="text-secondary small text-uppercase fw-semibold">Saldo Comprometido</span>
              <h4 className="fw-bold mt-1 mb-0 text-info">{formatearBs(saldo.saldo_comprometido)}</h4>
              <span className="text-muted" style={{ fontSize: '0.75rem' }}>
                Egresos autorizados pendientes de pago
              </span>
            </div>
          </div>
          <div className="col-12 col-sm-6 col-xl-3">
            <div className="card shadow-sm border-0 rounded-3 p-3 bg-body h-100">
              <span className="text-secondary small text-uppercase fw-semibold">Egresos Ejecutados</span>
              <h4 className="fw-bold mt-1 mb-0 text-primary">{formatearBs(saldo.total_egresos_ejecutados)}</h4>
              <span className="text-muted" style={{ fontSize: '0.75rem' }}>
                Total pagado con comprobante
              </span>
            </div>
          </div>
          <div className="col-12 col-sm-6 col-xl-3">
            <div className="card shadow-sm border-0 rounded-3 p-3 bg-body h-100">
              <span className="text-secondary small text-uppercase fw-semibold">Pendientes de Aprobación</span>
              <h4 className="fw-bold mt-1 mb-0 text-warning">{saldo.egresos_pendientes_cantidad} solicitudes</h4>
              <span className="text-muted" style={{ fontSize: '0.75rem' }}>
                Monto en revisión: {formatearBs(saldo.egresos_pendientes_monto)}
              </span>
            </div>
          </div>
        </div>
      )}

      {/* Filtros de Estado */}
      <div className="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div className="d-flex flex-wrap align-items-center gap-2">
          <Filter size={15} className="text-secondary" />
          <span className="small text-secondary fw-semibold">Filtrar por:</span>
          <div className="btn-group btn-group-sm btn-group-responsive">
            {['todos', 'pendiente', 'autorizado', 'ejecutado', 'rechazado'].map((est) => (
              <button
                key={est}
                type="button"
                className={`btn ${
                  filtroEstado === est ? 'btn-primary' : 'btn-outline-secondary'
                } text-capitalize`}
                onClick={() => setFiltroEstado(est)}
              >
                {est}
              </button>
            ))}
          </div>
        </div>
        <span className="small text-muted">{egresosFiltrados.length} egresos listados</span>
      </div>

      {/* Tabla de Egresos */}
      <div className="card shadow-sm border-0 rounded-3 overflow-hidden bg-body">
        {cargando ? (
          <div className="p-5 text-center text-secondary">
            <div className="spinner-border spinner-border-sm text-primary mb-2" role="status" />
            <div className="small">Cargando lista de egresos...</div>
          </div>
        ) : egresosFiltrados.length === 0 ? (
          <EstadoVacio
            icono={<Receipt size={32} />}
            titulo="No hay solicitudes de egreso"
            explicacion="No se encontraron registros de egreso en el estado seleccionado."
          />
        ) : (
          <TablaTarjetas className="table-hover">
            <thead className="table-light text-secondary small text-uppercase">
              <tr>
                <th>Fecha</th>
                <th>Concepto y Justificación</th>
                <th>Monto Solicitado</th>
                <th>Monto Real / Ejecutado</th>
                <th>Estado</th>
                <th className="text-end pe-3">Acciones</th>
              </tr>
            </thead>
            <tbody className="small">
              {egresosFiltrados.map((eg) => (
                <tr key={eg.id}>
                  <td data-label="Fecha" className="text-secondary fw-semibold">
                    {new Date(eg.fecha).toLocaleDateString('es-BO', { dateStyle: 'short' })}
                  </td>
                  <td data-label="Concepto">
                    <div className="min-w-0">
                      <div className="fw-semibold text-body text-break">{eg.concepto}</div>
                      <div className="text-muted text-break" style={{ fontSize: '0.75rem' }}>
                        {eg.justificacion}
                      </div>
                      {eg.motivo_rechazo && (
                        <div className="text-danger small mt-1 text-break">
                          <strong>Motivo de rechazo:</strong> {eg.motivo_rechazo}
                        </div>
                      )}
                      {eg.justificativo_diferencia && (
                        <div className="text-warning-emphasis small mt-1 text-break">
                          <strong>Diferencia justificada:</strong> {eg.justificativo_diferencia}
                        </div>
                      )}
                    </div>
                  </td>
                  <td data-label="Monto solicitado" className="fw-semibold text-secondary">
                    {formatearBs(eg.monto)}
                  </td>
                  <td data-label="Monto real">
                    {eg.monto_real ? (
                      <span className="fw-bold text-success">{formatearBs(eg.monto_real)}</span>
                    ) : (
                      <span className="text-muted fst-italic">-</span>
                    )}
                  </td>
                  <td data-label="Estado">
                      {eg.estado === 'pendiente' && (
                        <span className="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle d-inline-flex align-items-center gap-1">
                          <Clock size={12} />
                          <span>Pendiente</span>
                        </span>
                      )}
                      {eg.estado === 'autorizado' && (
                        <span className="badge bg-info-subtle text-info-emphasis border border-info-subtle d-inline-flex align-items-center gap-1">
                          <FileCheck size={12} />
                          <span>Autorizado</span>
                        </span>
                      )}
                      {eg.estado === 'ejecutado' && (
                        <span className="badge bg-success-subtle text-success border border-success-subtle d-inline-flex align-items-center gap-1">
                          <CheckCircle size={12} />
                          <span>Ejecutado</span>
                        </span>
                      )}
                      {eg.estado === 'rechazado' && (
                        <span className="badge bg-danger-subtle text-danger border border-danger-subtle d-inline-flex align-items-center gap-1">
                          <XCircle size={12} />
                          <span>Rechazado</span>
                        </span>
                      )}
                    </td>
                  <td data-label="Acciones" className="text-end pe-3 celda-acciones">
                    <div className="btn-group btn-group-sm">
                      {/* Autorizar / Rechazar (Presidente) */}
                      {puedeAutorizar && eg.estado === 'pendiente' && (
                        <>
                          <button
                            type="button"
                            className="btn btn-outline-success d-inline-flex align-items-center gap-1"
                            onClick={() => handleAutorizar(eg)}
                            title="Autorizar solicitud de gasto"
                            aria-label="Autorizar solicitud de gasto"
                          >
                            <CheckCircle size={14} />
                            <span className="d-sm-none">Autorizar</span>
                          </button>
                          <button
                            type="button"
                            className="btn btn-outline-danger d-inline-flex align-items-center gap-1"
                            onClick={() => abrirModalRechazo(eg)}
                            title="Rechazar solicitud de gasto"
                            aria-label="Rechazar solicitud de gasto"
                          >
                            <XCircle size={14} />
                            <span className="d-sm-none">Rechazar</span>
                          </button>
                        </>
                      )}

                      {/* Ejecutar (Secretario de Hacienda) */}
                      {puedeEjecutar && eg.estado === 'autorizado' && (
                        <button
                          type="button"
                          className="btn btn-primary d-inline-flex align-items-center gap-1"
                          onClick={() => abrirModalEjecucion(eg)}
                        >
                          <FileCheck size={14} />
                          <span>Ejecutar</span>
                        </button>
                      )}

                      {/* Ver Comprobante si ya está ejecutado */}
                      {eg.estado === 'ejecutado' && eg.comprobante_ejecucion_path && (
                        <button
                          type="button"
                          className="btn btn-outline-secondary d-inline-flex align-items-center gap-1"
                          disabled={descargando}
                          onClick={() =>
                            abrirArchivo(`/finanzas/egresos/${eg.id}/comprobante-ejecucion`)
                          }
                          title="Ver comprobante de respaldo"
                        >
                          <Eye size={14} />
                          <span>Ver comprobante</span>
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

      {/* Modal Crear Egreso */}
      {modalCrearAbierto && (
        <div
          className="modal show d-block"
          style={{ backgroundColor: 'rgba(0,0,0,0.5)' }}
          tabIndex={-1}
          role="dialog"
          aria-modal="true"
        >
          <div className="modal-dialog modal-dialog-centered modal-dialog-custom">
            <div className="modal-content border-0 shadow-lg rounded-3">
              <div className="modal-header border-bottom px-4 py-3">
                <h5 className="modal-title fw-bold d-flex align-items-center gap-2">
                  <PlusCircle size={20} className="text-primary" />
                  <span>Nueva Solicitud de Egreso</span>
                </h5>
                <button
                  type="button"
                  className="btn-close"
                  onClick={() => setModalCrearAbierto(false)}
                  aria-label="Cerrar"
                />
              </div>

              <form onSubmit={handleSubmit(onSubmitCrear)}>
                <div className="modal-body px-4 py-3">
                  <div className="mb-3">
                    <label htmlFor="egreso-concepto" className="form-label small fw-semibold">Concepto del Gasto </label>
                    <input
                      id="egreso-concepto"
                      type="text"
                      className={`form-control form-control-sm ${errors.concepto ? 'is-invalid' : ''}`}
                      placeholder="Ej. Compra de papelería para asamblea general"
                      {...register('concepto')}
                    />
                    {errors.concepto && <div className="invalid-feedback">{errors.concepto.message}</div>}
                  </div>

                  <div className="mb-3">
                    <label htmlFor="egreso-justificacion" className="form-label small fw-semibold">Justificación Institucional </label>
                    <textarea
                      id="egreso-justificacion"
                      rows={3}
                      className={`form-control form-control-sm ${errors.justificacion ? 'is-invalid' : ''}`}
                      placeholder="Describa el motivo y destino institucional del gasto..."
                      {...register('justificacion')}
                    />
                    {errors.justificacion && <div className="invalid-feedback">{errors.justificacion.message}</div>}
                  </div>

                  <div className="mb-3">
                    <label htmlFor="egreso-monto" className="form-label small fw-semibold">Monto Estimado </label>
                    <div className="input-group input-group-sm">
                      <span className="input-group-text bg-body">Bs.</span>
                      <input
                        id="egreso-monto"
                        type="number"
                        step="0.01"
                        className={`form-control ${errors.monto ? 'is-invalid' : ''}`}
                        placeholder="0.00"
                        {...register('monto', { valueAsNumber: true })}
                      />
                    </div>
                    {errors.monto && <div className="text-danger small mt-1">{errors.monto.message}</div>}
                  </div>

                  {errorServidor && (
                    <div className="alert alert-danger py-2 px-3 mb-3 d-flex align-items-center gap-2" role="alert">
                      <AlertTriangle size={18} className="flex-shrink-0" />
                      <div className="small">{errorServidor}</div>
                    </div>
                  )}
                </div>

                <div className="modal-footer border-top px-4 py-2 bg-body-tertiary">
                  <button
                    type="button"
                    className="btn btn-sm btn-outline-secondary"
                    onClick={() => setModalCrearAbierto(false)}
                    disabled={guardando}
                  >
                    Cancelar
                  </button>
                  <button
                    type="submit"
                    className="btn btn-sm btn-primary d-inline-flex align-items-center gap-1"
                    disabled={guardando}
                  >
                    {guardando && <span className="spinner-border spinner-border-sm" role="status" />}
                    <span>Registrar Solicitud</span>
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      )}

      {/* Modal Rechazar Solicitud */}
      {modalRechazarAbierto && egresoSeleccionado && (
        <div
          className="modal show d-block"
          style={{ backgroundColor: 'rgba(0,0,0,0.5)' }}
          tabIndex={-1}
          role="dialog"
          aria-modal="true"
        >
          <div className="modal-dialog modal-dialog-centered modal-dialog-custom">
            <div className="modal-content border-0 shadow-lg rounded-3">
              <div className="modal-header border-bottom px-4 py-3">
                <h5 className="modal-title fw-bold d-flex align-items-center gap-2 text-danger">
                  <XCircle size={20} />
                  <span>Rechazar Solicitud de Egreso</span>
                </h5>
                <button
                  type="button"
                  className="btn-close"
                  onClick={() => setModalRechazarAbierto(false)}
                  aria-label="Cerrar"
                />
              </div>

              <div className="modal-body px-4 py-3">
                <p className="small text-secondary mb-3">
                  Se rechazará el egreso para &quot;<strong>{egresoSeleccionado.concepto}</strong>&quot; ({formatearBs(egresoSeleccionado.monto)}).
                </p>

                <div className="mb-3">
                  <label htmlFor="egreso-motivo-rechazo" className="form-label small fw-semibold">Motivo del Rechazo </label>
                  <textarea
                    id="egreso-motivo-rechazo"
                    rows={3}
                    className="form-control form-control-sm"
                    placeholder="Indique las observaciones o razones por las cuales no se autoriza este desembolso..."
                    value={motivoRechazo}
                    onChange={(e) => setMotivoRechazo(e.target.value)}
                  />
                </div>

                {errorServidor && (
                  <div className="alert alert-danger py-2 px-3 mb-3 d-flex align-items-center gap-2" role="alert">
                    <AlertTriangle size={18} className="flex-shrink-0" />
                    <div className="small">{errorServidor}</div>
                  </div>
                )}
              </div>

              <div className="modal-footer border-top px-4 py-2 bg-body-tertiary">
                <button
                  type="button"
                  className="btn btn-sm btn-outline-secondary"
                  onClick={() => setModalRechazarAbierto(false)}
                  disabled={guardando}
                >
                  Cancelar
                </button>
                <button
                  type="button"
                  className="btn btn-sm btn-danger d-inline-flex align-items-center gap-1"
                  onClick={handleConfirmarRechazo}
                  disabled={guardando}
                >
                  {guardando && <span className="spinner-border spinner-border-sm" role="status" />}
                  <span>Confirmar Rechazo</span>
                </button>
              </div>
            </div>
          </div>
        </div>
      )}

      {/* Modal Ejecutar Egreso (Secretario de Hacienda) */}
      {modalEjecutarAbierto && egresoSeleccionado && (
        <div
          className="modal show d-block"
          style={{ backgroundColor: 'rgba(0,0,0,0.5)' }}
          tabIndex={-1}
          role="dialog"
          aria-modal="true"
        >
          <div className="modal-dialog modal-dialog-centered modal-dialog-custom">
            <div className="modal-content border-0 shadow-lg rounded-3">
              <div className="modal-header border-bottom px-4 py-3">
                <h5 className="modal-title fw-bold d-flex align-items-center gap-2 text-primary">
                  <FileCheck size={20} />
                  <span>Ejecutar Gasto y Respaldar Comprobante</span>
                </h5>
                <button
                  type="button"
                  className="btn-close"
                  onClick={() => setModalEjecutarAbierto(false)}
                  aria-label="Cerrar"
                />
              </div>

              <form onSubmit={handleConfirmarEjecucion}>
                <div className="modal-body px-4 py-3">
                  <div className="alert alert-info py-2 px-3 mb-3 small">
                    Egreso: <strong>{egresoSeleccionado.concepto}</strong> (Monto autorizado: {formatearBs(egresoSeleccionado.monto)}).
                  </div>

                  <div className="mb-3">
                    <label htmlFor="egreso-monto-real" className="form-label small fw-semibold">
                      Monto Real Efectivamente Pagado 
                    </label>
                    <div className="input-group input-group-sm">
                      <span className="input-group-text bg-body">Bs.</span>
                      <input
                        id="egreso-monto-real"
                        type="number"
                        step="0.01"
                        className="form-control"
                        value={montoReal}
                        onChange={(e) => setMontoReal(Number(e.target.value))}
                        required
                      />
                    </div>
                  </div>

                  {Number(montoReal) !== Number(egresoSeleccionado.monto) && (
                    <div className="mb-3">
                      <label htmlFor="egreso-justificativo-dif" className="form-label small fw-semibold text-warning-emphasis">
                        Justificativo Obligatorio de Diferencia 
                      </label>
                      <textarea
                        id="egreso-justificativo-dif"
                        rows={2}
                        className="form-control form-control-sm border-warning"
                        placeholder="Explique el motivo por el cual el monto real pagado difiere del autorizado..."
                        value={justificativoDif}
                        onChange={(e) => setJustificativoDif(e.target.value)}
                        required
                      />
                    </div>
                  )}

                  <div className="mb-3">
                    <label htmlFor="egreso-comprobante" className="form-label small fw-semibold">
                      Comprobante de Respaldo (PDF o Imagen) 
                    </label>
                    <input
                      id="egreso-comprobante"
                      type="file"
                      className="form-control form-control-sm"
                      accept=".pdf,image/png,image/jpeg"
                      onChange={(e) => {
                        if (e.target.files && e.target.files[0]) {
                          setArchivoComprobante(e.target.files[0]);
                        }
                      }}
                      required
                    />
                    <div className="form-text" style={{ fontSize: '0.72rem' }}>
                      Factura, recibo oficial o comprobante bancario (límite máximo 20 MB).
                    </div>
                  </div>

                  {errorServidor && (
                    <div className="alert alert-danger py-2 px-3 mb-3 d-flex align-items-center gap-2" role="alert">
                      <AlertTriangle size={18} className="flex-shrink-0" />
                      <div className="small">{errorServidor}</div>
                    </div>
                  )}
                </div>

                <div className="modal-footer border-top px-4 py-2 bg-body-tertiary">
                  <button
                    type="button"
                    className="btn btn-sm btn-outline-secondary"
                    onClick={() => setModalEjecutarAbierto(false)}
                    disabled={guardando}
                  >
                    Cancelar
                  </button>
                  <button
                    type="submit"
                    className="btn btn-sm btn-primary d-inline-flex align-items-center gap-1"
                    disabled={guardando}
                  >
                    {guardando && <span className="spinner-border spinner-border-sm" role="status" />}
                    <span>Confirmar Ejecución</span>
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      )}
    </div>
  );
};

export default Egresos;
