import React, { useState, useEffect, useCallback } from 'react';
import { useForm } from 'react-hook-form';
import { zodResolver } from '@hookform/resolvers/zod';
import { z } from 'zod';
import {
  Wallet,
  Lock,
  Unlock,
  RefreshCw,
  PlusCircle,
  AlertTriangle,
  CheckCircle2,
  Calendar,
  Building,
  Users,
} from 'lucide-react';
import { api } from '@/services/api';
import { useAviso } from '@/hooks/useAviso';
import { useConfirm } from '@/hooks/useConfirm';
import { EstadoVacio } from '@/components/common/EstadoVacio';

interface CierreItem {
  id: number;
  mes: number;
  gestion: number;
  monto_docentes: number;
  monto_federacion: number;
  total_consolidado: number;
  cerrado_por: string;
  fecha_cierre: string;
}

interface EstadoMesResponse {
  mes: number;
  gestion: number;
  esta_cerrado: boolean;
  datos_cierre?: any;
  monto_docentes: number;
  monto_federacion: number;
  total_mes: number;
}

const esquemaCierreMes = z.object({
  mes: z.number().min(1).max(12),
  gestion: z.number().min(2020),
  monto_docentes: z
    .number()
    .positive('El monto de aportes DAF debe ser mayor a 0.'),
  monto_federacion: z
    .number()
    .min(0, 'El monto de federación no puede ser negativo.'),
});

type FormCierreMes = z.infer<typeof esquemaCierreMes>;

const NOMBRES_MESES = [
  'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
  'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre',
];

export const PlanillaDaf: React.FC = () => {
  const [estadoMesActual, setEstadoMesActual] = useState<EstadoMesResponse | null>(null);
  const [historialCierres, setHistorialCierres] = useState<CierreItem[]>([]);
  const [cargando, setCargando] = useState<boolean>(true);
  const [errorCarga, setErrorCarga] = useState<string | null>(null);

  const [modalAbierto, setModalAbierto] = useState<boolean>(false);
  const [guardando, setGuardando] = useState<boolean>(false);
  const [errorServidor, setErrorServidor] = useState<string | null>(null);

  const { avisar } = useAviso();
  const { confirmar } = useConfirm();

  const mesActualNum = new Date().getMonth() + 1;
  const anioActualNum = new Date().getFullYear();

  const {
    register,
    handleSubmit,
    reset,
    watch,
    formState: { errors },
  } = useForm<FormCierreMes>({
    resolver: zodResolver(esquemaCierreMes),
    defaultValues: {
      mes: mesActualNum,
      gestion: anioActualNum,
      monto_docentes: 0,
      monto_federacion: 0,
    },
  });

  const montoDocentesWatch = watch('monto_docentes') || 0;
  const montoFedWatch = watch('monto_federacion') || 0;
  const totalCalculado = Number(montoDocentesWatch) + Number(montoFedWatch);

  const cargarDatos = useCallback(async () => {
    setCargando(true);
    setErrorCarga(null);
    try {
      const [resEstado, resHistorial] = await Promise.all([
        api.get<EstadoMesResponse>('/finanzas/estado-mes', {
          params: { mes: mesActualNum, gestion: anioActualNum },
        }),
        api.get<CierreItem[]>('/finanzas/cierres'),
      ]);
      setEstadoMesActual(resEstado.data);
      setHistorialCierres(resHistorial.data);
    } catch (err: any) {
      setErrorCarga(
        err?.response?.data?.message || 'Error al cargar los datos de planilla y finanzas.'
      );
    } finally {
      setCargando(false);
    }
  }, [mesActualNum, anioActualNum]);

  useEffect(() => {
    cargarDatos();
  }, [cargarDatos]);

  const abrirModalCierre = () => {
    reset({
      mes: mesActualNum,
      gestion: anioActualNum,
      monto_docentes: 0,
      monto_federacion: 0,
    });
    setErrorServidor(null);
    setModalAbierto(true);
  };

  const onSubmitCierre = async (valores: FormCierreMes) => {
    const confirmado = await confirmar({
      titulo: '¿Cerrar período y consolidar aportes?',
      mensaje: `Se registrará la planilla de ${NOMBRES_MESES[valores.mes - 1]} ${valores.gestion} por un total consolidado de ${totalCalculado.toLocaleString('es-BO', { minimumFractionDigits: 2 })} Bs. Esta operación es definitiva y alimenta el saldo institucional.`,
      textoConfirmar: 'Confirmar y Cerrar Mes',
      peligro: true,
    });

    if (!confirmado) return;

    setGuardando(true);
    setErrorServidor(null);
    try {
      const res = await api.post('/finanzas/cerrar-mes', valores);
      avisar(res.data.message || 'Período mensual cerrado exitosamente.', 'success');
      setModalAbierto(false);
      cargarDatos();
    } catch (err: any) {
      setErrorServidor(
        err?.response?.data?.message || 'Error al registrar y cerrar el período mensual.'
      );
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

  return (
    <div className="container-fluid py-2">
      {/* Encabezado */}
      <div className="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mb-4">
        <div>
          <h2 className="fw-bold mb-1 d-flex align-items-center gap-2">
            <Wallet className="text-primary" size={28} />
            <span>Planilla DAF y Aportes Institucionales</span>
          </h2>
          <p className="text-secondary small mb-0">
            Registro global de aportes docentes recibidos de la DAF, fondos de la federación y cierre contable mensual.
          </p>
        </div>
        <div className="d-flex align-items-center gap-2">
          <button
            type="button"
            className="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-2"
            onClick={cargarDatos}
            disabled={cargando}
            title="Refrescar datos"
          >
            <RefreshCw size={15} className={cargando ? 'animate-spin' : ''} />
            <span>Actualizar</span>
          </button>
          {!estadoMesActual?.esta_cerrado && (
            <button
              type="button"
              className="btn btn-sm btn-primary d-inline-flex align-items-center gap-2"
              onClick={abrirModalCierre}
            >
              <PlusCircle size={16} />
              <span>Registrar y Cerrar Mes</span>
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

      {/* Estado del Mes Actual */}
      <div className="row g-3 mb-4">
        <div className="col-12 col-lg-8">
          <div className="card shadow-sm border-0 rounded-3 p-4 bg-body h-100">
            <div className="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
              <div className="d-flex align-items-center gap-2">
                <Calendar size={20} className="text-primary" />
                <h5 className="fw-bold mb-0">
                  Período Actual: {NOMBRES_MESES[mesActualNum - 1]} {anioActualNum}
                </h5>
              </div>
              {estadoMesActual?.esta_cerrado ? (
                <span className="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 d-inline-flex align-items-center gap-1">
                  <Lock size={14} />
                  <span>Mes Cerrado y Consolidado</span>
                </span>
              ) : (
                <span className="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-3 py-2 d-inline-flex align-items-center gap-1">
                  <Unlock size={14} />
                  <span>Mes Abierto (Pendiente de Cierre)</span>
                </span>
              )}
            </div>

            {estadoMesActual?.esta_cerrado ? (
              <div className="row g-3">
                <div className="col-sm-4">
                  <div className="p-3 rounded-3 bg-body-tertiary border">
                    <span className="text-secondary small d-flex align-items-center gap-1">
                      <Users size={14} /> Aporte Docentes (DAF)
                    </span>
                    <h4 className="fw-bold text-primary mt-1 mb-0">
                      {formatearBs(estadoMesActual.monto_docentes)}
                    </h4>
                  </div>
                </div>
                <div className="col-sm-4">
                  <div className="p-3 rounded-3 bg-body-tertiary border">
                    <span className="text-secondary small d-flex align-items-center gap-1">
                      <Building size={14} /> Aporte Federación
                    </span>
                    <h4 className="fw-bold text-success mt-1 mb-0">
                      {formatearBs(estadoMesActual.monto_federacion)}
                    </h4>
                  </div>
                </div>
                <div className="col-sm-4">
                  <div className="p-3 rounded-3 bg-primary-subtle border border-primary-subtle">
                    <span className="text-primary small fw-semibold">Total Consolidado</span>
                    <h4 className="fw-bold text-primary mt-1 mb-0">
                      {formatearBs(estadoMesActual.total_mes)}
                    </h4>
                  </div>
                </div>
              </div>
            ) : (
              <div className="text-center py-4">
                <AlertTriangle size={36} className="text-warning mb-2" />
                <h6 className="fw-bold mb-1">El período contable del mes aún no ha sido registrado</h6>
                <p className="text-secondary small mx-auto mb-3" style={{ maxWidth: '480px' }}>
                  Cuando Secretaría de Hacienda reciba la planilla oficial procesada por la DAF y los aportes de federación, presione &quot;Registrar y Cerrar Mes&quot; para consolidar los fondos en el saldo institucional.
                </p>
                <button
                  type="button"
                  className="btn btn-sm btn-primary"
                  onClick={abrirModalCierre}
                >
                  Registrar Período Ahora
                </button>
              </div>
            )}
          </div>
        </div>

        {/* Resumen Informativo */}
        <div className="col-12 col-lg-4">
          <div className="card shadow-sm border-0 rounded-3 p-4 bg-body h-100">
            <h6 className="fw-bold text-secondary text-uppercase small mb-3">Normativa de Recaudación</h6>
            <ul className="list-unstyled small text-secondary mb-0 d-flex flex-column gap-2">
              <li className="d-flex align-items-start gap-2">
                <CheckCircle2 size={16} className="text-success flex-shrink-0 mt-0.5" />
                <span>La planilla DAF consolida la retención oficial para todos los docentes activos afiliados.</span>
              </li>
              <li className="d-flex align-items-start gap-2">
                <CheckCircle2 size={16} className="text-success flex-shrink-0 mt-0.5" />
                <span>El registro de cierre impacta directamente en el saldo disponible de la institución.</span>
              </li>
              <li className="d-flex align-items-start gap-2">
                <CheckCircle2 size={16} className="text-success flex-shrink-0 mt-0.5" />
                <span>Los docentes pueden consultar el saldo resultante mensual en Transparencia Institucional.</span>
              </li>
            </ul>
          </div>
        </div>
      </div>

      {/* Historial de Meses Cerrados */}
      <div className="card shadow-sm border-0 rounded-3 overflow-hidden bg-body">
        <div className="card-header bg-body border-bottom py-3 px-4">
          <h5 className="fw-bold mb-0">Historial de Cierres Mensuales</h5>
        </div>

        {cargando ? (
          <div className="p-5 text-center text-secondary">
            <div className="spinner-border spinner-border-sm text-primary mb-2" role="status" />
            <div className="small">Cargando historial de cierres...</div>
          </div>
        ) : historialCierres.length === 0 ? (
          <EstadoVacio
            icono={<Wallet size={32} />}
            titulo="No hay cierres registrados"
            explicacion="Aún no se han registrado períodos cerrados de planilla contable."
          />
        ) : (
          <div className="table-responsive">
            <table className="table table-hover align-middle mb-0">
              <thead className="table-light text-secondary small text-uppercase">
                <tr>
                  <th>Período</th>
                  <th>Aporte DAF (Docentes)</th>
                  <th>Aporte Federación</th>
                  <th>Total Consolidado</th>
                  <th>Cerrado Por</th>
                  <th>Fecha de Cierre</th>
                </tr>
              </thead>
              <tbody className="small">
                {historialCierres.map((c) => (
                  <tr key={c.id}>
                    <td className="fw-bold text-body">
                      {NOMBRES_MESES[c.mes - 1]} {c.gestion}
                    </td>
                    <td className="text-primary fw-semibold">{formatearBs(c.monto_docentes)}</td>
                    <td className="text-success fw-semibold">{formatearBs(c.monto_federacion)}</td>
                    <td className="fw-bold text-body">{formatearBs(c.total_consolidado)}</td>
                    <td>{c.cerrado_por}</td>
                    <td className="text-secondary">
                      {new Date(c.fecha_cierre).toLocaleDateString('es-BO', {
                        dateStyle: 'medium',
                      })}
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        )}
      </div>

      {/* Modal Registrar y Cerrar Mes */}
      {modalAbierto && (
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
                  <Lock size={20} className="text-primary" />
                  <span>Registrar y Cerrar Período Contable</span>
                </h5>
                <button
                  type="button"
                  className="btn-close"
                  onClick={() => setModalAbierto(false)}
                  aria-label="Cerrar"
                />
              </div>

              <form onSubmit={handleSubmit(onSubmitCierre)}>
                <div className="modal-body px-4 py-3">
                  <div className="alert alert-info py-2 px-3 mb-3 small">
                    Período contable a cerrar: <strong>{NOMBRES_MESES[mesActualNum - 1]} {anioActualNum}</strong>.
                  </div>

                  <div className="mb-3">
                    <label className="form-label small fw-semibold">
                      Monto Retenido Planilla DAF (Docentes) <span className="text-danger">*</span>
                    </label>
                    <div className="input-group input-group-sm">
                      <span className="input-group-text bg-body">Bs.</span>
                      <input
                        type="number"
                        step="0.01"
                        className={`form-control ${errors.monto_docentes ? 'is-invalid' : ''}`}
                        placeholder="0.00"
                        {...register('monto_docentes', { valueAsNumber: true })}
                      />
                    </div>
                    {errors.monto_docentes && (
                      <div className="text-danger small mt-1">{errors.monto_docentes.message}</div>
                    )}
                  </div>

                  <div className="mb-3">
                    <label className="form-label small fw-semibold">
                      Monto de Aportes Federación (Opcional)
                    </label>
                    <div className="input-group input-group-sm">
                      <span className="input-group-text bg-body">Bs.</span>
                      <input
                        type="number"
                        step="0.01"
                        className={`form-control ${errors.monto_federacion ? 'is-invalid' : ''}`}
                        placeholder="0.00"
                        {...register('monto_federacion', { valueAsNumber: true })}
                      />
                    </div>
                    {errors.monto_federacion && (
                      <div className="text-danger small mt-1">{errors.monto_federacion.message}</div>
                    )}
                  </div>

                  {/* Total acumulado preliminar */}
                  <div className="p-3 rounded-3 bg-body-tertiary border mb-3">
                    <div className="d-flex align-items-center justify-content-between">
                      <span className="small text-secondary fw-semibold">Total a Consolidar:</span>
                      <span className="fw-bold fs-5 text-primary">
                        {formatearBs(totalCalculado)}
                      </span>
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
                    onClick={() => setModalAbierto(false)}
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
                    <span>Confirmar Cierre</span>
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

export default PlanillaDaf;
