import React, { createContext, useContext, useState, useEffect, useRef, useCallback, useMemo } from 'react';
import { api, setSessionExpiredCallback } from '@/services/api';
import { User, LoginResponse } from '@/types/auth';

interface AuthContextType {
  user: User | null;
  token: string | null;
  cargoActivo: string | null;
  roles: string[];
  permisos: string[];
  mustChangePassword: boolean;
  isLoggedIn: boolean;
  isLoading: boolean;
  isPresidente: boolean;
  isSecretarioGeneral: boolean;
  isSecretarioHacienda: boolean;
  isDocenteAfiliado: boolean;
  hasDirectivaRole: boolean;
  puede: (permiso: string) => boolean;
  login: (credentials: Record<string, any>) => Promise<LoginResponse>;
  logout: (mensaje?: string) => Promise<void>;
  fetchMe: () => Promise<User | null>;
  switchRole: (targetCargo: string) => Promise<any>;
  changePassword: (payload: {
    current_password: string;
    new_password: string;
    new_password_confirmation: string;
  }) => Promise<any>;
  setMustChangePasswordState: (val: boolean) => void;
}

const AuthContext = createContext<AuthContextType | null>(null);

const SESSION_TIMEOUT_MS = 15 * 60 * 1000; // 15 minutos

export const AuthProvider: React.FC<{ children: React.ReactNode }> = ({ children }) => {
  const [token, setToken] = useState<string | null>(() => localStorage.getItem('aupfich_token'));
  const [user, setUser] = useState<User | null>(null);
  const [cargoActivo, setCargoActivo] = useState<string | null>(null);
  const [roles, setRoles] = useState<string[]>([]);
  const [permisos, setPermisos] = useState<string[]>([]);
  const [mustChangePassword, setMustChangePassword] = useState<boolean>(false);
  const [isLoading, setIsLoading] = useState<boolean>(true);

  const inactivityTimerRef = useRef<ReturnType<typeof setTimeout> | null>(null);

  const clearSession = useCallback(() => {
    setToken(null);
    setUser(null);
    setCargoActivo(null);
    setRoles([]);
    setPermisos([]);
    setMustChangePassword(false);
    localStorage.removeItem('aupfich_token');

    if (inactivityTimerRef.current) {
      clearTimeout(inactivityTimerRef.current);
      inactivityTimerRef.current = null;
    }
  }, []);

  const logout = useCallback(
    async (mensaje?: string) => {
      try {
        if (token) {
          await api.post('/auth/logout');
        }
      } catch {
        // Silently continue if logout endpoint fails or times out
      } finally {
        clearSession();
        if (mensaje) {
          try {
            sessionStorage.setItem('aupfich_aviso_sesion', mensaje);
          } catch {}
        }
        window.location.href = '/login';
      }
    },
    [token, clearSession]
  );

  const resetInactivityTimer = useCallback(() => {
    if (inactivityTimerRef.current) {
      clearTimeout(inactivityTimerRef.current);
    }

    if (!token) {
      return;
    }

    inactivityTimerRef.current = setTimeout(() => {
      void logout('Tu sesión se ha cerrado por 15 minutos de inactividad.');
    }, SESSION_TIMEOUT_MS);
  }, [token, logout]);

  // Manejo de eventos de actividad de usuario
  useEffect(() => {
    if (!token) return;

    const eventos = ['mousemove', 'keydown', 'click', 'scroll'];
    const handler = () => resetInactivityTimer();

    eventos.forEach((e) => window.addEventListener(e, handler));
    resetInactivityTimer();

    return () => {
      eventos.forEach((e) => window.removeEventListener(e, handler));
      if (inactivityTimerRef.current) {
        clearTimeout(inactivityTimerRef.current);
      }
    };
  }, [token, resetInactivityTimer]);

  // Registrar callback cuando api.ts detecte 401
  useEffect(() => {
    setSessionExpiredCallback(() => {
      clearSession();
    });
  }, [clearSession]);

  const aplicarDatosUsuario = useCallback((userData: any) => {
    setUser(userData);
    const cargo = userData.cargo_activo || userData.cargo || null;
    setCargoActivo(cargo);
    setRoles(userData.roles || (cargo ? [cargo] : []));
    setPermisos(userData.permisos || []);
    setMustChangePassword(!!userData.must_change_password);
  }, []);

  const fetchMe = useCallback(async (): Promise<User | null> => {
    const currentToken = localStorage.getItem('aupfich_token');
    if (!currentToken) {
      setIsLoading(false);
      return null;
    }

    try {
      const res = await api.get('/auth/me');
      aplicarDatosUsuario(res.data);
      return res.data;
    } catch {
      clearSession();
      return null;
    } finally {
      setIsLoading(false);
    }
  }, [aplicarDatosUsuario, clearSession]);

  // Carga inicial al montar
  useEffect(() => {
    if (token) {
      void fetchMe();
    } else {
      setIsLoading(false);
    }
  }, [token, fetchMe]);

  const login = useCallback(
    async (credentials: Record<string, any>): Promise<LoginResponse> => {
      const res = await api.post('/auth/login', credentials);
      const data: LoginResponse = res.data;

      localStorage.setItem('aupfich_token', data.token);
      setToken(data.token);
      aplicarDatosUsuario(data.user);

      if (data.cargo_activo) {
        setCargoActivo(data.cargo_activo);
      }
      if (data.roles) {
        setRoles(data.roles);
      }
      if (data.permisos) {
        setPermisos(data.permisos);
      }

      return data;
    },
    [aplicarDatosUsuario]
  );

  const switchRole = useCallback(
    async (targetCargo: string) => {
      const res = await api.post('/auth/switch-role', { cargo: targetCargo });
      const newToken = res.data.token;

      if (newToken) {
        localStorage.setItem('aupfich_token', newToken);
        setToken(newToken);
      }

      if (res.data.user) {
        aplicarDatosUsuario(res.data.user);
      }

      // Refrescar permisos actualizados
      await fetchMe();
      return res.data;
    },
    [aplicarDatosUsuario, fetchMe]
  );

  const changePassword = useCallback(
    async (payload: {
      current_password: string;
      new_password: string;
      new_password_confirmation: string;
    }) => {
      const res = await api.post('/auth/change-password', payload);
      setMustChangePassword(false);
      setUser((prev) => (prev ? { ...prev, must_change_password: false } : null));
      return res.data;
    },
    []
  );

  const setMustChangePasswordState = useCallback((val: boolean) => {
    setMustChangePassword(val);
    setUser((prev) => (prev ? { ...prev, must_change_password: val } : null));
  }, []);

  const puede = useCallback(
    (permiso: string): boolean => {
      if (!permiso) return true;
      return permisos.includes(permiso);
    },
    [permisos]
  );

  const isLoggedIn = useMemo(() => !!token && !!user, [token, user]);
  const isPresidente = useMemo(() => cargoActivo === 'presidente', [cargoActivo]);
  const isSecretarioGeneral = useMemo(() => cargoActivo === 'secretario_general', [cargoActivo]);
  const isSecretarioHacienda = useMemo(() => cargoActivo === 'secretario_hacienda', [cargoActivo]);
  const isDocenteAfiliado = useMemo(() => cargoActivo === 'docente_afiliado', [cargoActivo]);
  const hasDirectivaRole = useMemo(
    () => !!cargoActivo && cargoActivo !== 'docente_afiliado',
    [cargoActivo]
  );

  const value = useMemo(
    () => ({
      user,
      token,
      cargoActivo,
      roles,
      permisos,
      mustChangePassword,
      isLoggedIn,
      isLoading,
      isPresidente,
      isSecretarioGeneral,
      isSecretarioHacienda,
      isDocenteAfiliado,
      hasDirectivaRole,
      puede,
      login,
      logout,
      fetchMe,
      switchRole,
      changePassword,
      setMustChangePasswordState,
    }),
    [
      user,
      token,
      cargoActivo,
      roles,
      permisos,
      mustChangePassword,
      isLoggedIn,
      isLoading,
      isPresidente,
      isSecretarioGeneral,
      isSecretarioHacienda,
      isDocenteAfiliado,
      hasDirectivaRole,
      puede,
      login,
      logout,
      fetchMe,
      switchRole,
      changePassword,
      setMustChangePasswordState,
    ]
  );

  return <AuthContext.Provider value={value}>{children}</AuthContext.Provider>;
};

export const useAuth = () => {
  const context = useContext(AuthContext);
  if (!context) {
    throw new Error('useAuth debe usarse dentro de un AuthProvider');
  }
  return context;
};
