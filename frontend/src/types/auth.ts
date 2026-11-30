export interface User {
  id: number;
  name: string;
  email: string;
  cargo: string;
  cargo_institucional?: string | null;
  cargo_activo?: string;
  roles?: string[];
  permisos?: string[];
  abilities?: string[];
  must_change_password?: boolean;
  docente_id?: number | null;
  docente?: {
    id: number;
    codigo_docente?: string;
    ci?: string;
    nombres?: string;
    apellidos?: string;
    [key: string]: any;
  } | null;
}

export interface LoginResponse {
  token: string;
  user: User;
  cargo_activo?: string;
  roles?: string[];
  permisos?: string[];
}

export interface MenuItemData {
  id: number;
  etiqueta: string;
  ruta: string;
  icono: string;
  orden: number;
  padre_id: number | null;
  permiso_requerido: string | null;
  activo: boolean;
  children?: MenuItemData[];
}
