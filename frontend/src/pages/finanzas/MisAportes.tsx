import React, { useState, useEffect, useCallback } from 'react';
import {
  ShieldCheck,
  RefreshCw,
  Wallet,
  ArrowDownLeft,
  ArrowUpRight,
  FileText,
  AlertTriangle,
  Receipt,
  Calendar,
} from 'lucide-react';
import { api } from '@/services/api';
import { useArchivo } from '@/hooks/useArchivo';
import { EstadoVacio } from '@/components/common/EstadoVacio';

interface TransparenciaEgresoItem {
  id: number;
  concepto: string;
  monto_real: number;
  fecha_ejecucion: string;
  comprobante_ejecucion_path?: string | null;
  tiene_comprobante: boolean;
}

interface TransparenciaResponse {
  mes: number;
  gestion: number;
  saldo_acumulado_anterior: number;
  ingresos: {
    aporte_daf: number;
    aporte_federacion: number;
    total: number;
  };
  egresos: TransparenciaEgresoItem[];
  total_egresos: number;
  saldo_resultante: number;
}

const NOMBRES_MESES = [
  'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
  'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre',
];

export const MisAportes: React.FC = () => {
  const { abrirArchivo, descargando } = useArchivo();

  const fechaHoy = new Date();
  const [mesSeleccionado, setMesSeleccionado] = useState<number>(fechaHoy.getMonth() + 1);
  const [gestionSeleccionada, setGestionSeleccionada] = useState<number>(fechaHoy.getFullYear());

  const [datos, setDatos] = useState<TransparenciaResponse | null>(null);
  const [cargando, setCargando] = useState<boolean>(true);
  const [errorCarga, setErrorCarga] = useState<string | null>(null);

  const cargarTransparencia = useCallback(async () => {
    setCargando(true);
    setErrorCarga(null);
    try {
      const res = await api.get<TransparenciaResponse>('/finanzas/transparencia-mensual', {
        params: {
          mes: mesSeleccionado,
          gestion: gestionSeleccionada,
        },
      });
      setDatos(res.data);
    } catch (err: any) {
      setErrorCarga(
        err?.response?.data?.message ||
          'No se pudo consultar el estado financiero de transparencia para este período.'
      );
    } finally {
      setCargando(false);
    }
  }, [mesSeleccionado, gestionSeleccionada]);

  useEffect(() => {
    cargarTransparencia();
  }, [cargarTransparencia]);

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
            <ShieldCheck className="text-primary" size={28} />
            <span>Transparencia Institucional Mensual</span>
          </h2>
          <p className="text-secondary small mb-0">
            Rendición de cuentas pública para docentes afiliados y directiva: saldo inicial acumulado, recaudaciones y egresos ejecutados con respaldo descargable.
          </p>
        </div>
        <div className="d-flex align-items-center gap-2">
          {/* Selector de Mes */}
          <select
            className="form-select form-select-sm"
            style={{ width: '130px' }}
            value={mesSeleccionado}
            onChange={(e) => setMesSeleccionado(Number(e.target.value))}
          >
            {NOMBRES_MESES.map((nombre, idx) => (
              <option key={idx + 1} value={idx + 1}>
                {nombre}
              </option>
            ))}
          </select>

          {/* Selector de Gestión */}
          <select
            className="form-select form-select-sm"
            style={{ width: '95px' }}
            value={gestionSeleccionada}
            onChange={(e) => setGestionSeleccionada(Number(e.target.value))}
          >
            {[2026, 2025, 2024, 2023].map((g) => (
              <option key={g} value={g}>
                {g}
              </option>
            ))}
          </select>

          <button
            type="button"
            className="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1"
            onClick={cargarTransparencia}
            disabled={cargando}
            title="Refrescar datos"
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

      {/* Tarjetas del Balance del Período */}
      {datos && (
        <div className="row g-3 mb-4">
          {/* Saldo Acumulado Anterior */}
          <div className="col-12 col-sm-6 col-xl-3">
            <div className="card shadow-sm border-0 rounded-3 p-3 bg-body h-100">
              <span className="text-secondary small text-uppercase fw-semibold">
                Saldo Inicial Mes Anterior
              </span>
              <h4 className="fw-bold mt-1 mb-0 text-secondary">
                {formatearBs(datos.saldo_acumulado_anterior)}
              </h4>
              <span className="text-muted" style={{ fontSize: '0.75rem' }}>
                Fondo remanente del período previo
              </span>
            </div>
          </div>

          {/* Ingresos Recaudados */}
          <div className="col-12 col-sm-6 col-xl-3">
            <div className="card shadow-sm border-0 rounded-3 p-3 bg-body h-100">
              <span className="text-secondary small text-uppercase fw-semibold d-flex align-items-center gap-1">
                <ArrowDownLeft size={14} className="text-success" />
                Ingresos Recaudados
              </span>
              <h4 className="fw-bold mt-1 mb-0 text-success">
                {formatearBs(datos.ingresos.total)}
              </h4>
              <span className="text-muted" style={{ fontSize: '0.75rem' }}>
                DAF ({formatearBs(datos.ingresos.aporte_daf)}) + Fed. ({formatearBs(datos.ingresos.aporte_federacion)})
              </span>
            </div>
          </div>

          {/* Egresos Ejecutados */}
          <div className="col-12 col-sm-6 col-xl-3">
            <div className="card shadow-sm border-0 rounded-3 p-3 bg-body h-100">
              <span className="text-secondary small text-uppercase fw-semibold d-flex align-items-center gap-1">
                <ArrowUpRight size={14} className="text-danger" />
                Egresos Ejecutados
              </span>
              <h4 className="fw-bold mt-1 mb-0 text-danger">
                {formatearBs(datos.total_egresos)}
              </h4>
              <span className="text-muted" style={{ fontSize: '0.75rem' }}>
                {datos.egresos.length} gastos con comprobante respaldado
              </span>
            </div>
          </div>

          {/* Saldo Resultante Disponible */}
          <div className="col-12 col-sm-6 col-xl-3">
            <div className="card shadow-sm border-0 rounded-3 p-3 bg-primary-subtle border-primary-subtle h-100">
              <span className="text-primary small text-uppercase fw-semibold d-flex align-items-center gap-1">
                <Wallet size={14} />
                Saldo Disponible Resultante
              </span>
              <h4 className="fw-bold mt-1 mb-0 text-primary">
                {formatearBs(datos.saldo_resultante)}
              </h4>
              <span className="text-primary-emphasis" style={{ fontSize: '0.75rem' }}>
                Total disponible al cierre del mes
              </span>
            </div>
          </div>
        </div>
      )}

      {/* Detalle de Egresos y Comprobantes del Mes */}
      <div className="card shadow-sm border-0 rounded-3 overflow-hidden bg-body">
        <div className="card-header bg-body border-bottom py-3 px-4 d-flex align-items-center justify-content-between">
          <div className="d-flex align-items-center gap-2">
            <Receipt size={18} className="text-primary" />
            <h5 className="fw-bold mb-0">
              Egresos Ejecutados en {NOMBRES_MESES[mesSeleccionado - 1]} {gestionSeleccionada}
            </h5>
          </div>
          <span className="badge bg-body-secondary text-secondary">
            {datos?.egresos.length || 0} comprobantes auditables
          </span>
        </div>

        {cargando ? (
          <div className="p-5 text-center text-secondary">
            <div className="spinner-border spinner-border-sm text-primary mb-2" role="status" />
            <div className="small">Cargando reporte de transparencia...</div>
          </div>
        ) : !datos?.egresos || datos.egresos.length === 0 ? (
          <EstadoVacio
            icono={<Receipt size={32} />}
            titulo="Sin egresos en este período"
            explicacion={`No se registraron desembolsos financieros ejecutados durante el mes de ${NOMBRES_MESES[mesSeleccionado - 1]} ${gestionSeleccionada}.`}
          />
        ) : (
          <div className="table-responsive">
            <table className="table table-hover align-middle mb-0">
              <thead className="table-light text-secondary small text-uppercase">
                <tr>
                  <th>Fecha de Ejecución</th>
                  <th>Concepto del Desembolso</th>
                  <th>Monto Ejecutado</th>
                  <th className="text-end pe-4">Comprobante de Respaldo</th>
                </tr>
              </thead>
              <tbody className="small">
                {datos.egresos.map((eg) => (
                  <tr key={eg.id}>
                    <td className="text-secondary fw-semibold">
                      <div className="d-flex align-items-center gap-1">
                        <Calendar size={13} className="text-muted" />
                        <span>
                          {new Date(eg.fecha_ejecucion).toLocaleDateString('es-BO', {
                            dateStyle: 'medium',
                          })}
                        </span>
                      </div>
                    </td>
                    <td className="fw-semibold text-body">{eg.concepto}</td>
                    <td className="fw-bold text-danger">{formatearBs(eg.monto_real)}</td>
                    <td className="text-end pe-4">
                      {eg.tiene_comprobante ? (
                        <button
                          type="button"
                          className="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1"
                          disabled={descargando}
                          onClick={() =>
                            abrirArchivo(`/finanzas/egresos/${eg.id}/comprobante-ejecucion`)
                          }
                          title="Descargar y verificar comprobante"
                        >
                          <FileText size={14} />
                          <span>Ver Comprobante</span>
                        </button>
                      ) : (
                        <span className="text-muted fst-italic">Sin archivo adjunto</span>
                      )}
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        )}
      </div>
    </div>
  );
};

export default MisAportes;
