import { useState, useEffect, useCallback } from 'react';

export type ModoColor = 'light' | 'dark';
export type PerfilTema = 'ninos' | 'jovenes' | 'adultos';

export const useTema = () => {
  const [modo, setModo] = useState<ModoColor>(() => {
    return (localStorage.getItem('aupfich_tema_modo') as ModoColor) || 'light';
  });

  const [perfil, setPerfil] = useState<PerfilTema>(() => {
    return (localStorage.getItem('aupfich_tema_perfil') as PerfilTema) || 'adultos';
  });

  const aplicarTema = useCallback((nuevoModo: ModoColor, nuevoPerfil: PerfilTema) => {
    document.documentElement.setAttribute('data-bs-theme', nuevoModo);
    document.documentElement.setAttribute('data-theme-profile', nuevoPerfil);
    localStorage.setItem('aupfich_tema_modo', nuevoModo);
    localStorage.setItem('aupfich_tema_perfil', nuevoPerfil);
  }, []);

  const toggleModo = useCallback(() => {
    const siguiente = modo === 'light' ? 'dark' : 'light';
    setModo(siguiente);
    aplicarTema(siguiente, perfil);
  }, [modo, perfil, aplicarTema]);

  const cambiarPerfil = useCallback(
    (nuevoPerfil: PerfilTema) => {
      setPerfil(nuevoPerfil);
      aplicarTema(modo, nuevoPerfil);
    },
    [modo, aplicarTema]
  );

  useEffect(() => {
    aplicarTema(modo, perfil);
  }, [modo, perfil, aplicarTema]);

  return {
    modo,
    perfil,
    toggleModo,
    cambiarPerfil,
  };
};
