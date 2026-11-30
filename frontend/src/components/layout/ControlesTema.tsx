import React from 'react';
import { Sun, Moon } from 'lucide-react';
import { useTema } from '@/hooks/useTema';

export const ControlesTema: React.FC = () => {
  const { modo, perfil, toggleModo, cambiarPerfil } = useTema();

  return (
    <div className="d-flex align-items-center gap-2">
      {/* Selector de perfil de tema */}
      <div className="btn-group btn-group-sm" role="group" aria-label="Perfil de audiencia">
        <button
          type="button"
          className={`btn ${perfil === 'ninos' ? 'btn-primary' : 'btn-outline-secondary'}`}
          onClick={() => cambiarPerfil('ninos')}
          title="Tema Niños"
          style={{ fontSize: '0.8rem', padding: '0.25rem 0.5rem' }}
        >
          Niños
        </button>
        <button
          type="button"
          className={`btn ${perfil === 'jovenes' ? 'btn-primary' : 'btn-outline-secondary'}`}
          onClick={() => cambiarPerfil('jovenes')}
          title="Tema Jóvenes"
          style={{ fontSize: '0.8rem', padding: '0.25rem 0.5rem' }}
        >
          Jóvenes
        </button>
        <button
          type="button"
          className={`btn ${perfil === 'adultos' ? 'btn-primary' : 'btn-outline-secondary'}`}
          onClick={() => cambiarPerfil('adultos')}
          title="Tema Adultos"
          style={{ fontSize: '0.8rem', padding: '0.25rem 0.5rem' }}
        >
          Adultos
        </button>
      </div>

      {/* Botón Día / Noche */}
      <button
        type="button"
        className="btn btn-sm btn-outline-secondary d-flex align-items-center justify-content-center"
        onClick={toggleModo}
        title={modo === 'light' ? 'Cambiar a modo noche' : 'Cambiar a modo día'}
        aria-label="Cambiar modo de color"
        style={{ width: '32px', height: '32px', padding: 0 }}
      >
        {modo === 'light' ? <Moon size={16} /> : <Sun size={16} className="text-warning" />}
      </button>
    </div>
  );
};
