import React, { useState, useRef, useEffect } from 'react';
import { Sun, Moon, Sliders, Check } from 'lucide-react';
import { useTema } from '@/hooks/useTema';

export const ControlesTema: React.FC = () => {
  const {
    modo,
    perfil,
    fontSize,
    altoContraste,
    modoEfectivo,
    cambiarModo,
    toggleModo,
    cambiarPerfil,
    cambiarFontSize,
    toggleAltoContraste,
  } = useTema();

  const [abierto, setAbierto] = useState<boolean>(false);
  const dropdownRef = useRef<HTMLDivElement>(null);

  useEffect(() => {
    const handleClickOutside = (e: MouseEvent) => {
      if (dropdownRef.current && !dropdownRef.current.contains(e.target as Node)) {
        setAbierto(false);
      }
    };
    document.addEventListener('mousedown', handleClickOutside);
    return () => {
      document.removeEventListener('mousedown', handleClickOutside);
    };
  }, []);

  return (
    <div className="d-flex align-items-center gap-1" ref={dropdownRef}>
      {/* Botón rápido Día / Noche */}
      <button
        type="button"
        className="btn btn-sm btn-outline-secondary d-flex align-items-center justify-content-center"
        onClick={toggleModo}
        title={modoEfectivo === 'light' ? 'Cambiar a modo noche' : 'Cambiar a modo día'}
        aria-label="Alternar modo día y noche"
        style={{ width: '34px', height: '34px', padding: 0 }}
      >
        {modoEfectivo === 'light' ? (
          <Moon size={16} />
        ) : (
          <Sun size={16} className="text-warning" />
        )}
      </button>

      {/* Botón de panel de accesibilidad y perfiles */}
      <div className="position-relative">
        <button
          type="button"
          className={`btn btn-sm ${abierto ? 'btn-primary' : 'btn-outline-secondary'} d-flex align-items-center justify-content-center`}
          onClick={() => setAbierto(!abierto)}
          title="Opciones de accesibilidad y temas"
          aria-label="Opciones de tema y accesibilidad"
          aria-expanded={abierto}
          style={{ width: '34px', height: '34px', padding: 0 }}
        >
          <Sliders size={16} />
        </button>

        {abierto && (
          <div
            className="dropdown-menu dropdown-menu-end navbar-dropdown-panel show position-absolute end-0 mt-2 shadow-lg border rounded-3 p-3 bg-body"
            style={{ zIndex: 1060, width: '290px', maxWidth: 'calc(100vw - 24px)' }}
          >
            {/* Perfil de Audiencia */}
            <div className="mb-3">
              <div id="tema-perfil-label" className="form-label small fw-bold text-secondary text-uppercase mb-2">
                Perfil de Audiencia
              </div>
              <div className="btn-group btn-group-sm w-100 controles-tema-grupo" role="group" aria-labelledby="tema-perfil-label">
                <button
                  type="button"
                  className={`btn ${perfil === 'ninos' ? 'btn-primary' : 'btn-outline-secondary'}`}
                  onClick={() => cambiarPerfil('ninos')}
                >
                  Niños
                </button>
                <button
                  type="button"
                  className={`btn ${perfil === 'jovenes' ? 'btn-primary' : 'btn-outline-secondary'}`}
                  onClick={() => cambiarPerfil('jovenes')}
                >
                  Jóvenes
                </button>
                <button
                  type="button"
                  className={`btn ${perfil === 'adultos' ? 'btn-primary' : 'btn-outline-secondary'}`}
                  onClick={() => cambiarPerfil('adultos')}
                >
                  Adultos
                </button>
              </div>
            </div>

            {/* Modo de Iluminación */}
            <div className="mb-3">
              <div id="tema-modo-label" className="form-label small fw-bold text-secondary text-uppercase mb-2">
                Modo de Color
              </div>
              <div className="btn-group btn-group-sm w-100" role="group" aria-labelledby="tema-modo-label">
                <button
                  type="button"
                  className={`btn ${modo === 'light' ? 'btn-primary' : 'btn-outline-secondary'}`}
                  onClick={() => cambiarModo('light')}
                >
                  Día
                </button>
                <button
                  type="button"
                  className={`btn ${modo === 'dark' ? 'btn-primary' : 'btn-outline-secondary'}`}
                  onClick={() => cambiarModo('dark')}
                >
                  Noche
                </button>
                <button
                  type="button"
                  className={`btn ${modo === 'auto' ? 'btn-primary' : 'btn-outline-secondary'}`}
                  onClick={() => cambiarModo('auto')}
                  title="Automático según la hora (18:00 a 06:00 noche)"
                >
                  Auto
                </button>
              </div>
            </div>

            {/* Tamaño del Texto (Accesibilidad) */}
            <div className="mb-3">
              <div id="tema-texto-label" className="form-label small fw-bold text-secondary text-uppercase mb-2">
                Tamaño del Texto
              </div>
              <div className="btn-group btn-group-sm w-100" role="group" aria-labelledby="tema-texto-label">
                <button
                  type="button"
                  className={`btn ${fontSize === 'sm' ? 'btn-primary' : 'btn-outline-secondary'}`}
                  onClick={() => cambiarFontSize('sm')}
                  title="Tamaño normal compacto"
                >
                  A
                </button>
                <button
                  type="button"
                  className={`btn ${fontSize === 'md' ? 'btn-primary' : 'btn-outline-secondary'}`}
                  onClick={() => cambiarFontSize('md')}
                  title="Tamaño estándar"
                >
                  A+
                </button>
                <button
                  type="button"
                  className={`btn ${fontSize === 'lg' ? 'btn-primary' : 'btn-outline-secondary'}`}
                  onClick={() => cambiarFontSize('lg')}
                  title="Tamaño accesible grande"
                >
                  A++
                </button>
              </div>
            </div>

            {/* Alto Contraste */}
            <div className="d-flex align-items-center justify-content-between pt-2 border-top">
              <span className="small fw-semibold">Alto Contraste</span>
              <button
                type="button"
                className={`btn btn-sm ${altoContraste ? 'btn-primary' : 'btn-outline-secondary'} d-flex align-items-center gap-1 py-1 px-2`}
                onClick={toggleAltoContraste}
              >
                {altoContraste && <Check size={14} />}
                <span>{altoContraste ? 'Activado' : 'Desactivado'}</span>
              </button>
            </div>
          </div>
        )}
      </div>
    </div>
  );
};
