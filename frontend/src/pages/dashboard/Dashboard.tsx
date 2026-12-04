import React, { useState, useEffect, useCallback } from 'react';
import {
  Users,
  Wallet,
  Receipt,
  FolderOpen,
  RefreshCw,
  TrendingUp,
  PieChart as PieIcon,
  BarChart3,
  Calendar,
  AlertCircle,
} from 'lucide-react';
import {
  ResponsiveContainer,
  BarChart,
  Bar,
  XAxis,
  YAxis,
  CartesianGrid,
  Tooltip,
  Legend,
  PieChart,
  Pie,
  Cell,
  LineChart,
  Line,
} from 'recharts';
import { api } from '@/services/api';
import { useAuth } from '@/hooks/useAuth';

interface EstadisticasResponse {
  resumen: {
    docentes_activos: number;
    saldo_institucional: number;
    documentos_publicados: number;
    egresos_ejecutados: number;
  };
  aportes_por_mes: Array<{
    periodo: string;
    mes: number;
    gestion: number;
    monto_docentes: number;
    monto_federacion: number;
    total: number;
  }>;
  egresos_por_estado: Array<{
    estado: string;
    estado_raw: string;
    cantidad: number;
    total: number;
  }>;
  visitas_por_vista: Array<{
    ruta: string;
    total: number;
  }>;
  logins_por_dia: Array<{
    fecha: string;
    dia: string;
    cantidad: number;
  }>;
}

const COLORES_ESTADOS: Record<string, string> = {
  Pendiente: '#ffc107',
  Autorizado: '#0dcaf0',
  Ejecutado: '#198754',
  Rechazado: '#dc3545',
};

const PALETA_PIE = ['#ffc107', '#0dcaf0', '#198754', '#dc3545'];

export const Dashboard: React.FC = () => {
  const { user, cargoActivo } = useAuth();
  const [datos, setDatos] = useState<EstadisticasResponse | null>(null);
  const [cargando, setCargando] = useState<boolean>(true);
  const [error, setError] = useState<string | null>(null);

  const cargarEstadisticas = useCallback(async () => {
    setCargando(true);
    setError(null);
    try {
      const res = await api.get<EstadisticasResponse>('/estadisticas');
      setDatos(res.data);
    } catch (err: any) {
      setError(
        err?.response?.data?.message ||
          'No se pudieron cargar los datos estadísticos en este momento.'
      );
    } finally {
      setCargando(false);
    }
  }, []);

  useEffect(() => {
    void cargarEstadisticas();
  }, [cargarEstadisticas]);

  const formatearMontoBs = (valor: number | string | undefined): string => {
    const num = Number(valor || 0);
    return new Intl.NumberFormat('es-BO', {
      style: 'currency',
      currency: 'BOB',
      minimumFractionDigits: 2,
    }).format(num);
  };

  return (
    <div className="container-fluid py-2">
      {/* Encabezado */}
      <div className="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mb-4">
        <div>
          <h2 className="fw-bold mb-1 d-flex align-items-center gap-2">
            <span>Dashboard Institucional</span>
          </h2>
          <p className="text-secondary small mb-0">
            Resumen consolidado de padrón, finanzas y actividad institucional para el cargo de{' '}
            <strong>{cargoActivo?.replace(/_/g, ' ') || user?.cargo}</strong>.
          </p>
        </div>
        <div className="d-flex align-items-center gap-2">
          <button
            type="button"
            className="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-2"
            onClick={cargarEstadisticas}
            disabled={cargando}
            title="Actualizar datos"
          >
            <RefreshCw size={15} className={cargando ? 'animate-spin' : ''} />
            <span>Actualizar</span>
          </button>
        </div>
      </div>

      {/* Alerta de error si falla la carga */}
      {error && (
        <div className="alert alert-danger d-flex align-items-center gap-2 mb-4" role="alert">
          <AlertCircle size={18} />
          <div>{error}</div>
        </div>
      )}

      {/* Tarjetas de Resumen Superior */}
      <div className="row g-3 mb-4">
        {/* Docentes Activos */}
        <div className="col-12 col-sm-6 col-xl-3">
          <div className="card shadow-sm border-0 rounded-3 h-100 p-3 bg-body">
            <div className="d-flex align-items-center justify-content-between">
              <div>
                <span className="text-secondary small text-uppercase fw-semibold">
                  Docentes Activos
                </span>
                <h3 className="fw-bold mt-1 mb-0 text-primary">
                  {cargando ? '...' : datos?.resumen.docentes_activos ?? 0}
                </h3>
                <span className="text-muted" style={{ fontSize: '0.78rem' }}>
                  Padrón institucional AUPFICH
                </span>
              </div>
              <div className="rounded-circle p-3 bg-primary-subtle text-primary">
                <Users size={26} />
              </div>
            </div>
          </div>
        </div>

        {/* Saldo Institucional */}
        <div className="col-12 col-sm-6 col-xl-3">
          <div className="card shadow-sm border-0 rounded-3 h-100 p-3 bg-body">
            <div className="d-flex align-items-center justify-content-between">
              <div>
                <span className="text-secondary small text-uppercase fw-semibold">
                  Saldo Disponible
                </span>
                <h3 className="fw-bold mt-1 mb-0 text-success">
                  {cargando
                    ? '...'
                    : formatearMontoBs(datos?.resumen.saldo_institucional)}
                </h3>
                <span className="text-muted" style={{ fontSize: '0.78rem' }}>
                  Total ingresos - egresos ejecutados
                </span>
              </div>
              <div className="rounded-circle p-3 bg-success-subtle text-success">
                <Wallet size={26} />
              </div>
            </div>
          </div>
        </div>

        {/* Documentos Publicados */}
        <div className="col-12 col-sm-6 col-xl-3">
          <div className="card shadow-sm border-0 rounded-3 h-100 p-3 bg-body">
            <div className="d-flex align-items-center justify-content-between">
              <div>
                <span className="text-secondary small text-uppercase fw-semibold">
                  Documentos
                </span>
                <h3 className="fw-bold mt-1 mb-0 text-info">
                  {cargando ? '...' : datos?.resumen.documentos_publicados ?? 0}
                </h3>
                <span className="text-muted" style={{ fontSize: '0.78rem' }}>
                  Actas, resoluciones y balances
                </span>
              </div>
              <div className="rounded-circle p-3 bg-info-subtle text-info">
                <FolderOpen size={26} />
              </div>
            </div>
          </div>
        </div>

        {/* Egresos Ejecutados */}
        <div className="col-12 col-sm-6 col-xl-3">
          <div className="card shadow-sm border-0 rounded-3 h-100 p-3 bg-body">
            <div className="d-flex align-items-center justify-content-between">
              <div>
                <span className="text-secondary small text-uppercase fw-semibold">
                  Egresos Ejecutados
                </span>
                <h3 className="fw-bold mt-1 mb-0 text-warning">
                  {cargando ? '...' : datos?.resumen.egresos_ejecutados ?? 0}
                </h3>
                <span className="text-muted" style={{ fontSize: '0.78rem' }}>
                  Con comprobante respaldado
                </span>
              </div>
              <div className="rounded-circle p-3 bg-warning-subtle text-warning">
                <Receipt size={26} />
              </div>
            </div>
          </div>
        </div>
      </div>

      {/* Cuadrícula de Gráficos Recharts */}
      <div className="row g-4 mb-4">
        {/* Gráfico 1: Aportes por mes */}
        <div className="col-12 col-lg-7">
          <div className="card shadow-sm border-0 rounded-3 p-3 bg-body h-100">
            <div className="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 pb-2 border-bottom">
              <div className="d-flex align-items-center gap-2">
                <BarChart3 size={20} className="text-primary" />
                <h5 className="fw-bold mb-0">Aportes Recaudados por Mes</h5>
              </div>
              <span className="badge bg-body-secondary text-secondary">Últimos meses cerrados</span>
            </div>
            {cargando ? (
              <div className="d-flex align-items-center justify-content-center" style={{ height: '280px' }}>
                <span className="text-secondary small">Cargando gráfico de aportes...</span>
              </div>
            ) : !datos?.aportes_por_mes || datos.aportes_por_mes.length === 0 ? (
              <div className="d-flex align-items-center justify-content-center text-muted small" style={{ height: '280px' }}>
                No hay meses cerrados registrados para graficar.
              </div>
            ) : (
              <div style={{ width: '100%', height: '280px' }}>
                <ResponsiveContainer width="100%" height="100%">
                  <BarChart
                    data={datos.aportes_por_mes}
                    margin={{ top: 10, right: 10, left: 0, bottom: 5 }}
                  >
                    <CartesianGrid strokeDasharray="3 3" opacity={0.3} />
                    <XAxis dataKey="periodo" stroke="currentColor" opacity={0.6} fontSize={12} />
                    <YAxis
                      stroke="currentColor"
                      opacity={0.6}
                      fontSize={12}
                      tickFormatter={(v) => `${v} Bs`}
                    />
                    <Tooltip
                      formatter={(valor) => [formatearMontoBs(Number(valor || 0)), '']}
                      contentStyle={{
                        backgroundColor: 'var(--bs-body-bg)',
                        borderColor: 'var(--bs-border-color)',
                        borderRadius: '0.5rem',
                        boxShadow: '0 4px 6px rgba(0,0,0,0.1)',
                      }}
                    />
                    <Legend />
                    <Bar dataKey="total" name="Total Planilla" fill="#0d6efd" radius={[4, 4, 0, 0]} />
                    <Bar
                      dataKey="monto_docentes"
                      name="Aporte Docentes"
                      fill="#198754"
                      radius={[4, 4, 0, 0]}
                    />
                  </BarChart>
                </ResponsiveContainer>
              </div>
            )}
          </div>
        </div>

        {/* Gráfico 2: Egresos por estado */}
        <div className="col-12 col-lg-5">
          <div className="card shadow-sm border-0 rounded-3 p-3 bg-body h-100">
            <div className="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 pb-2 border-bottom">
              <div className="d-flex align-items-center gap-2">
                <PieIcon size={20} className="text-warning" />
                <h5 className="fw-bold mb-0">Egresos por Estado</h5>
              </div>
              <span className="badge bg-body-secondary text-secondary">Montos acumulados</span>
            </div>
            {cargando ? (
              <div className="d-flex align-items-center justify-content-center" style={{ height: '280px' }}>
                <span className="text-secondary small">Cargando gráfico de egresos...</span>
              </div>
            ) : !datos?.egresos_por_estado || datos.egresos_por_estado.every((e) => e.total === 0) ? (
              <div className="d-flex align-items-center justify-content-center text-muted small" style={{ height: '280px' }}>
                No hay solicitudes de egreso registradas.
              </div>
            ) : (
              <div style={{ width: '100%', height: '280px' }}>
                <ResponsiveContainer width="100%" height="100%">
                  <PieChart>
                    <Pie
                      data={datos.egresos_por_estado}
                      dataKey="total"
                      nameKey="estado"
                      cx="50%"
                      cy="50%"
                      outerRadius={85}
                      innerRadius={45}
                      paddingAngle={3}
                      label={({ name, percent }) =>
                        percent ? `${name}: ${(percent * 100).toFixed(0)}%` : ''
                      }
                    >
                      {datos.egresos_por_estado.map((entry, index) => (
                        <Cell
                          key={`cell-${entry.estado}`}
                          fill={COLORES_ESTADOS[entry.estado] || PALETA_PIE[index % PALETA_PIE.length]}
                        />
                      ))}
                    </Pie>
                    <Tooltip
                      formatter={(valor) => [formatearMontoBs(Number(valor || 0)), 'Monto Total']}
                      contentStyle={{
                        backgroundColor: 'var(--bs-body-bg)',
                        borderColor: 'var(--bs-border-color)',
                        borderRadius: '0.5rem',
                      }}
                    />
                    <Legend />
                  </PieChart>
                </ResponsiveContainer>
              </div>
            )}
          </div>
        </div>

        {/* Gráfico 3: Vistas más visitadas */}
        <div className="col-12 col-lg-6">
          <div className="card shadow-sm border-0 rounded-3 p-3 bg-body h-100">
            <div className="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 pb-2 border-bottom">
              <div className="d-flex align-items-center gap-2">
                <TrendingUp size={20} className="text-info" />
                <h5 className="fw-bold mb-0">Vistas más Visitadas</h5>
              </div>
              <span className="badge bg-body-secondary text-secondary">Contador institucional</span>
            </div>
            {cargando ? (
              <div className="d-flex align-items-center justify-content-center" style={{ height: '260px' }}>
                <span className="text-secondary small">Cargando métricas de visitas...</span>
              </div>
            ) : !datos?.visitas_por_vista || datos.visitas_por_vista.length === 0 ? (
              <div className="d-flex align-items-center justify-content-center text-muted small" style={{ height: '260px' }}>
                Aún no hay visitas acumuladas registradas.
              </div>
            ) : (
              <div style={{ width: '100%', height: '260px' }}>
                <ResponsiveContainer width="100%" height="100%">
                  <BarChart
                    layout="vertical"
                    data={datos.visitas_por_vista}
                    margin={{ top: 5, right: 20, left: 20, bottom: 5 }}
                  >
                    <CartesianGrid strokeDasharray="3 3" opacity={0.3} />
                    <XAxis type="number" stroke="currentColor" opacity={0.6} fontSize={12} />
                    <YAxis
                      dataKey="ruta"
                      type="category"
                      stroke="currentColor"
                      opacity={0.7}
                      fontSize={11}
                      width={100}
                    />
                    <Tooltip
                      formatter={(valor) => [`${valor} visitas`, 'Total']}
                      contentStyle={{
                        backgroundColor: 'var(--bs-body-bg)',
                        borderColor: 'var(--bs-border-color)',
                        borderRadius: '0.5rem',
                      }}
                    />
                    <Bar dataKey="total" name="Visitas" fill="#6f42c1" radius={[0, 4, 4, 0]} />
                  </BarChart>
                </ResponsiveContainer>
              </div>
            )}
          </div>
        </div>

        {/* Gráfico 4: Logins por día */}
        <div className="col-12 col-lg-6">
          <div className="card shadow-sm border-0 rounded-3 p-3 bg-body h-100">
            <div className="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 pb-2 border-bottom">
              <div className="d-flex align-items-center gap-2">
                <Calendar size={20} className="text-success" />
                <h5 className="fw-bold mb-0">Inicios de Sesión Diarios</h5>
              </div>
              <span className="badge bg-body-secondary text-secondary">Últimos 14 días</span>
            </div>
            {cargando ? (
              <div className="d-flex align-items-center justify-content-center" style={{ height: '260px' }}>
                <span className="text-secondary small">Cargando auditoría de sesiones...</span>
              </div>
            ) : !datos?.logins_por_dia || datos.logins_por_dia.length === 0 ? (
              <div className="d-flex align-items-center justify-content-center text-muted small" style={{ height: '260px' }}>
                No hay inicios de sesión registrados en la bitácora.
              </div>
            ) : (
              <div style={{ width: '100%', height: '260px' }}>
                <ResponsiveContainer width="100%" height="100%">
                  <LineChart
                    data={datos.logins_por_dia}
                    margin={{ top: 10, right: 15, left: 0, bottom: 5 }}
                  >
                    <CartesianGrid strokeDasharray="3 3" opacity={0.3} />
                    <XAxis dataKey="dia" stroke="currentColor" opacity={0.6} fontSize={12} />
                    <YAxis stroke="currentColor" opacity={0.6} fontSize={12} allowDecimals={false} />
                    <Tooltip
                      formatter={(valor) => [`${valor} logins`, 'Inicios de Sesión']}
                      contentStyle={{
                        backgroundColor: 'var(--bs-body-bg)',
                        borderColor: 'var(--bs-border-color)',
                        borderRadius: '0.5rem',
                      }}
                    />
                    <Line
                      type="monotone"
                      dataKey="cantidad"
                      name="Inicios de Sesión"
                      stroke="#198754"
                      strokeWidth={2.5}
                      dot={{ r: 4, fill: '#198754' }}
                      activeDot={{ r: 6 }}
                    />
                  </LineChart>
                </ResponsiveContainer>
              </div>
            )}
          </div>
        </div>
      </div>
    </div>
  );
};

export default Dashboard;
