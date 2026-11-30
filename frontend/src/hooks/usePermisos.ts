import { useAuth } from '@/context/AuthContext';

export const usePermisos = () => {
  const {
    puede,
    permisos,
    roles,
    cargoActivo,
    isPresidente,
    isSecretarioGeneral,
    isSecretarioHacienda,
    isDocenteAfiliado,
    hasDirectivaRole,
  } = useAuth();

  return {
    puede,
    permisos,
    roles,
    cargoActivo,
    isPresidente,
    isSecretarioGeneral,
    isSecretarioHacienda,
    isDocenteAfiliado,
    hasDirectivaRole,
  };
};
