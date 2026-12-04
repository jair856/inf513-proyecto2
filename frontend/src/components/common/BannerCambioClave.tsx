import React, { useState, useEffect } from 'react';
import { ShieldAlert, KeyRound } from 'lucide-react';
import { useAuth } from '@/hooks/useAuth';

interface BannerCambioClaveProps {
  onAbrirModal: () => void;
}

export const BannerCambioClave: React.FC<BannerCambioClaveProps> = ({ onAbrirModal }) => {
  const { mustChangePassword } = useAuth();
  const [descartado, setDescartado] = useState<boolean>(() => {
    return sessionStorage.getItem('aupfich_banner_clave_descartado') === 'true';
  });

  useEffect(() => {
    // Si ya no debe cambiar contraseña, limpiar bandera
    if (!mustChangePassword) {
      sessionStorage.removeItem('aupfich_banner_clave_descartado');
      setDescartado(false);
    }
  }, [mustChangePassword]);

  if (!mustChangePassword || descartado) {
    return null;
  }

  const descartar = () => {
    sessionStorage.setItem('aupfich_banner_clave_descartado', 'true');
    setDescartado(true);
  };

  return (
    <div
      className="alert alert-warning border-warning-subtle d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3 p-3 mb-4 rounded-3 shadow-sm position-relative"
      role="alert"
    >
      <div className="d-flex align-items-start align-items-sm-center gap-3 pe-4 pe-md-0">
        <div
          className="rounded-circle d-flex align-items-center justify-content-center bg-warning text-dark flex-shrink-0"
          style={{ width: '36px', height: '36px' }}
        >
          <ShieldAlert size={20} />
        </div>
        <div>
          <div className="fw-bold" style={{ fontSize: '0.98rem' }}>
            Recomendación de seguridad
          </div>
          <div className="text-secondary small">
            Su cuenta tiene asignada su contraseña inicial. Le recomendamos actualizarla por una contraseña personal.
          </div>
        </div>
      </div>

      <div className="d-flex align-items-center gap-2 flex-shrink-0 align-self-stretch align-self-md-center justify-content-end ms-md-3">
        <button
          type="button"
          className="btn btn-sm btn-warning d-inline-flex align-items-center justify-content-center gap-1 fw-medium px-3"
          onClick={onAbrirModal}
        >
          <KeyRound size={15} />
          Cambiar contraseña
        </button>
        <button
          type="button"
          className="btn-close"
          aria-label="Descartar aviso por esta sesión"
          onClick={descartar}
          title="Descartar por esta sesión"
        />
      </div>
    </div>
  );
};
