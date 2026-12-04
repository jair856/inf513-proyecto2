import React, { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import {
  ArrowRight,
  Bell,
  CalendarDays,
  ChevronDown,
  ChevronUp,
  Clock,
  FileText,
  Landmark,
  LogIn,
  Mail,
  MapPin,
  Quote,
  ShieldCheck,
} from 'lucide-react';
import { useAuth } from '@/hooks/useAuth';
import { api } from '@/services/api';

interface AvisoPortada {
  id: number;
  tipo: 'comunicado' | 'convocatoria' | 'actividad' | 'aviso';
  titulo: string;
  contenido: string;
  fecha_evento: string | null;
  hora_evento: string | null;
  lugar_evento: string | null;
  fecha_publicacion: string | null;
}

interface RespuestaPortada {
  presidente: string | null;
  avisos_importantes: AvisoPortada[];
  noticias: AvisoPortada[];
  actividades: AvisoPortada[];
}

const ETIQUETAS_TIPO: Record<AvisoPortada['tipo'], string> = {
  comunicado: 'Comunicado',
  convocatoria: 'Convocatoria',
  actividad: 'Actividad',
  aviso: 'Aviso',
};

const formatearFecha = (fechaIso: string | null): string | null => {
  if (!fechaIso) return null;
  const partes = fechaIso.split('-').map(Number);
  if (partes.length !== 3 || partes.some(Number.isNaN)) return null;
  const fecha = new Date(partes[0], partes[1] - 1, partes[2]);
  return fecha.toLocaleDateString('es-BO', {
    day: '2-digit',
    month: 'short',
    year: 'numeric',
  });
};

const resumirTexto = (texto: string, maximo = 135): string => {
  const limpio = texto.trim().replace(/\s+/g, ' ');
  if (limpio.length <= maximo) return limpio;
  return `${limpio.slice(0, maximo).trimEnd()}…`;
};

export const PortalPrincipal: React.FC = () => {
  const { isLoggedIn, cargoActivo, puede } = useAuth();
  const [portada, setPortada] = useState<RespuestaPortada>({
    presidente: null,
    avisos_importantes: [],
    noticias: [],
    actividades: [],
  });
  const [cargando, setCargando] = useState(true);
  const [errorCarga, setErrorCarga] = useState(false);
  const [abiertos, setAbiertos] = useState<Record<string, boolean>>({});

  useEffect(() => {
    let activo = true;

    api
      .get<RespuestaPortada>('/publico/portada')
      .then(({ data }) => {
        if (!activo) return;
        setPortada({
          presidente: data.presidente ?? null,
          avisos_importantes: Array.isArray(data.avisos_importantes) ? data.avisos_importantes : [],
          noticias: Array.isArray(data.noticias) ? data.noticias : [],
          actividades: Array.isArray(data.actividades) ? data.actividades : [],
        });
      })
      .catch(() => {
        if (!activo) return;
        setErrorCarga(true);
      })
      .finally(() => {
        if (activo) setCargando(false);
      });

    return () => {
      activo = false;
    };
  }, []);

  const alternarDetalle = (clave: string) => {
    setAbiertos((prev) => ({ ...prev, [clave]: !prev[clave] }));
  };

  const rutaInicioInterno = puede('estadisticas.ver') ? '/dashboard' : '/mis-aportes';

  const rutaBuzon = isLoggedIn
    ? cargoActivo === 'docente_afiliado'
      ? '/mi-buzon'
      : '/buzon'
    : '/login';

  return (
    <div className="portal-institucional">
      {/* 1. Portada: Nombre, Logotipo, Acceso Docente y Avisos Importantes */}
      <section className="portal-hero" aria-labelledby="portal-hero-title">
        <div className="container portal-hero-grid">
          <div className="portal-hero-copy">
            <div className="portal-identity-row">
              <img
                src="/images/logo-emblema.png"
                alt="Logotipo de AUPFICH"
                className="portal-hero-logo"
                onError={(event) => {
                  event.currentTarget.hidden = true;
                }}
              />
              <div>
                <span className="portal-sigla">AUPFICH</span>
                <span className="portal-faculty">Facultad Integral del Chaco — UAGRM</span>
              </div>
            </div>

            <h1 id="portal-hero-title">
              Asociación Universitaria de Profesores de la FICH
            </h1>

            <p>
              Representación gremial, transparencia administrativa y comunicación directa al
              servicio del cuerpo docente universitario.
            </p>

            <div className="portal-hero-actions">
              <Link
                to={isLoggedIn ? rutaInicioInterno : '/login'}
                className="btn btn-primary px-4 py-2 d-inline-flex align-items-center gap-2"
              >
                <LogIn size={18} aria-hidden="true" />
                <span>{isLoggedIn ? 'Ir al sistema institucional' : 'Acceso al sistema para docentes'}</span>
              </Link>
              <a
                href="#contacto-institucional"
                className="btn btn-outline-primary px-4 py-2 d-inline-flex align-items-center gap-2"
              >
                <span>Datos de contacto</span>
                <ArrowRight size={17} aria-hidden="true" />
              </a>
            </div>
          </div>

          <aside className="portal-notice" aria-labelledby="portal-notice-title">
            <div className="portal-notice-header">
              <div className="portal-section-icon">
                <Bell size={20} aria-hidden="true" />
              </div>
              <h2 id="portal-notice-title">Avisos importantes</h2>
            </div>

            {cargando ? (
              <p className="portal-empty-state mb-0">Consultando avisos oficiales…</p>
            ) : errorCarga ? (
              <p className="portal-empty-state mb-0">
                No fue posible cargar los avisos en este momento. Intenta actualizar la página.
              </p>
            ) : portada.avisos_importantes.length > 0 ? (
              <ul className="portal-notice-list">
                {portada.avisos_importantes.map((aviso) => {
                  const clave = `imp-${aviso.id}`;
                  const abierto = Boolean(abiertos[clave]);
                  const fecha = formatearFecha(aviso.fecha_evento ?? aviso.fecha_publicacion);

                  return (
                    <li key={aviso.id}>
                      <div className="portal-notice-meta">
                        <span className="portal-tag">{ETIQUETAS_TIPO[aviso.tipo]}</span>
                        {fecha && <time>{fecha}</time>}
                      </div>
                      <p className="portal-notice-item-title">{aviso.titulo}</p>
                      <p className="portal-notice-excerpt">
                        {abierto ? aviso.contenido : resumirTexto(aviso.contenido, 95)}
                      </p>
                      {aviso.contenido.length > 95 && (
                        <button
                          type="button"
                          className="portal-read-toggle"
                          onClick={() => alternarDetalle(clave)}
                          aria-expanded={abierto}
                        >
                          <span>{abierto ? 'Ocultar detalle' : 'Leer aviso completo'}</span>
                          {abierto ? <ChevronUp size={15} /> : <ChevronDown size={15} />}
                        </button>
                      )}
                    </li>
                  );
                })}
              </ul>
            ) : (
              <p className="portal-empty-state mb-0">
                No hay avisos importantes vigentes publicados por el momento.
              </p>
            )}
          </aside>
        </div>
      </section>

      {/* 2. Misión, Visión y Objetivos */}
      <section className="portal-section container" aria-labelledby="portal-purpose-title">
        <div className="portal-section-heading">
          <Landmark size={22} aria-hidden="true" />
          <h2 id="portal-purpose-title">Misión, visión y objetivos</h2>
        </div>

        <div className="portal-purpose-grid">
          <article>
            <h3>Misión</h3>
            <p>
              Representar y defender los derechos e intereses académicos, laborales y gremiales de
              los profesores de la FICH, promoviendo una gestión solidaria y participativa.
            </p>
          </article>
          <article>
            <h3>Visión</h3>
            <p>
              Consolidar una asociación referente dentro de la UAGRM, reconocida por su integridad,
              transparencia financiera y compromiso permanente con la excelencia universitaria.
            </p>
          </article>
          <article>
            <h3>Objetivos</h3>
            <ul>
              <li>Velar por el bienestar y la estabilidad profesional del plantel docente.</li>
              <li>Rendir cuentas de forma clara y oportuna sobre los aportes y egresos.</li>
              <li>Fomentar espacios de diálogo, integración académica y actividad gremial.</li>
            </ul>
          </article>
        </div>
      </section>

      {/* 3. Mensaje de la Presidencia */}
      <section className="portal-message" aria-labelledby="portal-presidencia-title">
        <div className="container portal-message-inner">
          <div className="portal-section-icon">
            <Quote size={20} aria-hidden="true" />
          </div>
          <div>
            <h2 id="portal-presidencia-title">Mensaje de la Presidencia</h2>
            <blockquote className="portal-quote">
              “Nuestro compromiso es mantener una Asociación abierta, transparente y cercana a
              cada docente. A través de este portal institucional facilitamos el acceso a
              comunicados oficiales, calendario de actividades y rendición de cuentas para
              fortalecer la unidad de nuestra Facultad.”
            </blockquote>
            <p className="portal-signature">
              <strong>{portada.presidente ?? 'Presidencia Institucional'}</strong>
              <span> · Mesa Directiva AUPFICH</span>
            </p>
          </div>
        </div>
      </section>

      {/* 4. Noticias/Comunicados recientes y Próximas actividades */}
      <section className="portal-section container" aria-label="Noticias y próximas actividades">
        <div className="portal-updates-grid">
          {/* Noticias y comunicados recientes */}
          <div>
            <div className="portal-section-heading">
              <FileText size={22} aria-hidden="true" />
              <h2>Noticias y comunicados recientes</h2>
            </div>

            {cargando ? (
              <p className="portal-empty-state">Cargando comunicados recientes…</p>
            ) : portada.noticias.length > 0 ? (
              <ul className="portal-update-list">
                {portada.noticias.map((aviso) => {
                  const clave = `not-${aviso.id}`;
                  const abierto = Boolean(abiertos[clave]);
                  const fecha = formatearFecha(aviso.fecha_publicacion ?? aviso.fecha_evento);

                  return (
                    <li key={aviso.id} className="portal-update-item">
                      <div className="portal-update-top">
                        <span className="portal-tag">{ETIQUETAS_TIPO[aviso.tipo]}</span>
                        {fecha && <time>{fecha}</time>}
                      </div>
                      <h3>{aviso.titulo}</h3>
                      <p>{abierto ? aviso.contenido : resumirTexto(aviso.contenido, 150)}</p>
                      {aviso.contenido.length > 150 && (
                        <button
                          type="button"
                          className="portal-read-toggle"
                          onClick={() => alternarDetalle(clave)}
                          aria-expanded={abierto}
                        >
                          <span>{abierto ? 'Leer menos' : 'Leer completo'}</span>
                          {abierto ? <ChevronUp size={15} /> : <ChevronDown size={15} />}
                        </button>
                      )}
                    </li>
                  );
                })}
              </ul>
            ) : (
              <p className="portal-empty-state">
                Aún no se publicaron noticias ni comunicados recientes.
              </p>
            )}
          </div>

          {/* Próximas actividades */}
          <div>
            <div className="portal-section-heading">
              <CalendarDays size={22} aria-hidden="true" />
              <h2>Próximas actividades</h2>
            </div>

            {cargando ? (
              <p className="portal-empty-state">Consultando agenda de actividades…</p>
            ) : portada.actividades.length > 0 ? (
              <ul className="portal-update-list">
                {portada.actividades.map((actividad) => {
                  const clave = `act-${actividad.id}`;
                  const abierto = Boolean(abiertos[clave]);
                  const fecha = formatearFecha(actividad.fecha_evento);

                  return (
                    <li key={actividad.id} className="portal-update-item">
                      <div className="portal-update-top">
                        <span className="portal-tag">{ETIQUETAS_TIPO[actividad.tipo]}</span>
                        {fecha && <time>{fecha}</time>}
                      </div>
                      <h3>{actividad.titulo}</h3>
                      {(actividad.hora_evento || actividad.lugar_evento) && (
                        <div className="portal-activity-meta">
                          {actividad.hora_evento && (
                            <span>
                              <Clock size={14} aria-hidden="true" /> {actividad.hora_evento}
                            </span>
                          )}
                          {actividad.lugar_evento && (
                            <span>
                              <MapPin size={14} aria-hidden="true" /> {actividad.lugar_evento}
                            </span>
                          )}
                        </div>
                      )}
                      <p>{abierto ? actividad.contenido : resumirTexto(actividad.contenido, 130)}</p>
                      {actividad.contenido.length > 130 && (
                        <button
                          type="button"
                          className="portal-read-toggle"
                          onClick={() => alternarDetalle(clave)}
                          aria-expanded={abierto}
                        >
                          <span>{abierto ? 'Ocultar detalles' : 'Ver detalles'}</span>
                          {abierto ? <ChevronUp size={15} /> : <ChevronDown size={15} />}
                        </button>
                      )}
                    </li>
                  );
                })}
              </ul>
            ) : (
              <p className="portal-empty-state">
                No hay actividades próximas programadas en el calendario público.
              </p>
            )}
          </div>
        </div>
      </section>

      {/* 5. Acceso al sistema para docentes */}
      <section className="portal-access" aria-labelledby="portal-access-title">
        <div className="container portal-access-inner">
          <div className="portal-access-copy">
            <div className="portal-section-heading mb-2">
              <ShieldCheck size={22} aria-hidden="true" />
              <h2 id="portal-access-title">Acceso al sistema para docentes</h2>
            </div>
            <p>
              Los docentes afiliados pueden ingresar con su <strong>código de docente</strong> y su
              contraseña (C.I. en el primer ingreso) para consultar transparencia financiera mensual,
              documentos institucionales, calendario completo y buzón de atención.
            </p>
          </div>
          <Link
            to={isLoggedIn ? rutaInicioInterno : '/login'}
            className="btn btn-primary px-4 py-2 d-inline-flex align-items-center gap-2 flex-shrink-0"
          >
            <LogIn size={18} aria-hidden="true" />
            <span>{isLoggedIn ? 'Ingresar al panel' : 'Iniciar sesión docente'}</span>
          </Link>
        </div>
      </section>

      {/* 6. Datos de contacto */}
      <section
        id="contacto-institucional"
        className="portal-contact"
        aria-labelledby="portal-contact-title"
      >
        <div className="container portal-contact-inner">
          <div>
            <div className="portal-section-heading">
              <Mail size={22} aria-hidden="true" />
              <h2 id="portal-contact-title">Datos de contacto</h2>
            </div>
            <div className="portal-contact-grid">
              <div className="portal-contact-item">
                <MapPin size={17} aria-hidden="true" />
                <div>
                  <strong>Dirección institucional</strong>
                  <p>Campus Facultad Integral del Chaco (FICH) — UAGRM, Camiri, Santa Cruz.</p>
                </div>
              </div>
              <div className="portal-contact-item">
                <Mail size={17} aria-hidden="true" />
                <div>
                  <strong>Correo electrónico</strong>
                  <p>directiva@aupfich.org</p>
                </div>
              </div>
              <div className="portal-contact-item">
                <Clock size={17} aria-hidden="true" />
                <div>
                  <strong>Horario de atención</strong>
                  <p>Lunes a viernes, 08:30 a 12:30 y 14:30 a 18:00.</p>
                </div>
              </div>
            </div>
          </div>

          <Link to={rutaBuzon} className="portal-contact-link">
            <span>{isLoggedIn ? 'Ir al Buzón Institucional' : 'Buzón de consultas docente'}</span>
            <ArrowRight size={17} aria-hidden="true" />
          </Link>
        </div>
      </section>
    </div>
  );
};
