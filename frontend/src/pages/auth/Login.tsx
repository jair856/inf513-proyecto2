import React, { useState, useEffect } from 'react';
import { useNavigate, Link } from 'react-router-dom';
import { useForm } from 'react-hook-form';
import { zodResolver } from '@hookform/resolvers/zod';
import { z } from 'zod';
import { User, Lock, Eye, EyeOff, AlertCircle, Info, LogIn } from 'lucide-react';
import { useAuth } from '@/hooks/useAuth';

const loginSchema = z.object({
  codigo: z.string().min(1, 'Por favor ingresa tu código de usuario'),
  password: z.string().min(1, 'Por favor ingresa tu contraseña'),
});

type LoginFormValues = z.infer<typeof loginSchema>;

export const Login: React.FC = () => {
  const { login, isLoggedIn, puede } = useAuth();
  const navigate = useNavigate();
  const [errorServidor, setErrorServidor] = useState<string | null>(null);
  const [avisoSesion, setAvisoSesion] = useState<string | null>(null);
  const [verPassword, setVerPassword] = useState<boolean>(false);
  const [cargando, setCargando] = useState<boolean>(false);

  const {
    register,
    handleSubmit,
    formState: { errors },
  } = useForm<LoginFormValues>({
    resolver: zodResolver(loginSchema),
    defaultValues: {
      codigo: '',
      password: '',
    },
  });

  useEffect(() => {
    // Si ya tiene sesión activa, redirigir a la pantalla inicial permitida para su rol
    if (isLoggedIn) {
      void navigate(puede('estadisticas.ver') ? '/dashboard' : '/mis-aportes', { replace: true });
    }

    try {
      const aviso = sessionStorage.getItem('aupfich_aviso_sesion');
      if (aviso) {
        setAvisoSesion(aviso);
        sessionStorage.removeItem('aupfich_aviso_sesion');
      }
    } catch {}
  }, [isLoggedIn, navigate]);

  const onSubmit = async (data: LoginFormValues) => {
    setErrorServidor(null);
    setCargando(true);
    try {
      const res = await login({
        codigo: data.codigo.trim(),
        password: data.password,
      });

      const cargo = res.cargo_activo || res.user?.cargo;
      if (cargo === 'docente_afiliado') {
        void navigate('/mis-aportes');
      } else if (cargo === 'secretario_hacienda') {
        void navigate('/finanzas/planilla-daf');
      } else if (cargo === 'secretario_general') {
        void navigate('/padron');
      } else {
        void navigate('/dashboard');
      }
    } catch (err: any) {
      if (err.response?.data?.message) {
        setErrorServidor(err.response.data.message);
      } else {
        setErrorServidor('Credenciales inválidas. Verifique su código y contraseña.');
      }
    } finally {
      setCargando(false);
    }
  };

  return (
    <div className="container py-3 py-sm-5 d-flex align-items-center justify-content-center min-vh-75">
      <div className="card shadow-lg border-0 rounded-4 overflow-hidden" style={{ maxWidth: '440px', width: '100%' }}>
        {/* Encabezado del Card */}
        <div className="card-header bg-primary text-white text-center py-4 border-0 d-flex flex-column align-items-center justify-content-center">
          <div className="mb-2">
            <img
              src="/images/logo-horizontal.png"
              alt="Logo AUPFICH"
              style={{ maxHeight: '46px', maxWidth: '220px', objectFit: 'contain' }}
              onError={(e) => {
                const target = e.currentTarget;
                target.style.display = 'none';
              }}
            />
          </div>
          <h4 className="fw-bold mb-1">Acceso al Sistema</h4>
          <p className="mb-0 small text-white text-opacity-75">Plataforma Gremial Docente — FICH UAGRM</p>
        </div>

        {/* Cuerpo del Formulario */}
        <div className="card-body p-3 p-sm-4 p-md-5">
          {avisoSesion && (
            <div className="alert alert-info d-flex align-items-center gap-2 py-2 px-3 mb-3 small" role="alert">
              <Info size={18} className="flex-shrink-0" />
              <span>{avisoSesion}</span>
            </div>
          )}

          <form onSubmit={handleSubmit(onSubmit)} noValidate>
            <div className="mb-3">
              <label htmlFor="login-codigo" className="form-label fw-medium mb-1">Código de Usuario</label>
              <div className="input-group">
                <span className="input-group-text bg-body-tertiary">
                  <User size={18} className="text-secondary" />
                </span>
                <input
                  id="login-codigo"
                  type="text"
                  className={`form-control ${errors.codigo ? 'is-invalid' : ''}`}
                  placeholder="Ingrese su código de usuario"
                  autoComplete="username"
                  disabled={cargando}
                  {...register('codigo')}
                />
              </div>
              {errors.codigo && (
                <div className="invalid-feedback d-block mt-1">{errors.codigo.message}</div>
              )}
            </div>

            <div className="mb-3">
              <label htmlFor="login-password" className="form-label fw-medium mb-1">Contraseña</label>
              <div className="input-group">
                <span className="input-group-text bg-body-tertiary">
                  <Lock size={18} className="text-secondary" />
                </span>
                <input
                  id="login-password"
                  type={verPassword ? 'text' : 'password'}
                  className={`form-control ${errors.password ? 'is-invalid' : ''}`}
                  placeholder="Ingrese su contraseña"
                  autoComplete="current-password"
                  disabled={cargando}
                  {...register('password')}
                />
                <button
                  type="button"
                  className="btn btn-outline-secondary"
                  onClick={() => setVerPassword(!verPassword)}
                  aria-label="Alternar visibilidad"
                >
                  {verPassword ? <EyeOff size={18} /> : <Eye size={18} />}
                </button>
              </div>
              {errors.password && (
                <div className="invalid-feedback d-block mt-1">{errors.password.message}</div>
              )}
            </div>

            {/* Caja de error encima de botones de acción */}
            {errorServidor && (
              <div className="alert alert-danger d-flex align-items-center gap-2 mb-3 py-2 px-3" role="alert">
                <AlertCircle size={18} className="text-danger flex-shrink-0" aria-hidden="true" />
                <span>{errorServidor}</span>
              </div>
            )}

            <button
              type="submit"
              className="btn btn-primary w-100 py-2 d-flex align-items-center justify-content-center gap-2 fw-semibold shadow-sm mt-3"
              disabled={cargando}
            >
              {cargando ? (
                <>
                  <span className="spinner-border spinner-border-sm" role="status" aria-hidden="true" />
                  <span>Ingresando...</span>
                </>
              ) : (
                <>
                  <LogIn size={18} />
                  <span>Iniciar Sesión</span>
                </>
              )}
            </button>
          </form>

          <div className="mt-4 pt-3 border-top text-center">
            <Link to="/" className="text-decoration-none small text-secondary">
              ← Volver al Portal Institucional
            </Link>
          </div>
        </div>
      </div>
    </div>
  );
};
