import { z } from 'zod';

export const customErrorMap: z.ZodErrorMap = (issue: any) => {
  if (issue.code === 'invalid_type') {
    if (issue.input === undefined || issue.input === null) {
      return 'Este campo es obligatorio';
    }
    return `Tipo inválido, se esperaba ${issue.expected}`;
  }

  if (issue.code === 'too_small') {
    if (issue.origin === 'string') {
      if (issue.minimum === 1) {
        return 'Este campo es obligatorio';
      }
      return `Debe tener al menos ${issue.minimum} caracteres`;
    }
    if (issue.origin === 'number') {
      return `El valor mínimo permitido es ${issue.minimum}`;
    }
    if (issue.origin === 'array') {
      return `Debe seleccionar al menos ${issue.minimum} elementos`;
    }
  }

  if (issue.code === 'too_big') {
    if (issue.origin === 'string') {
      return `No puede superar los ${issue.maximum} caracteres`;
    }
    if (issue.origin === 'number') {
      return `El valor máximo permitido es ${issue.maximum}`;
    }
    if (issue.origin === 'array') {
      return `No puede superar los ${issue.maximum} elementos`;
    }
  }

  if (issue.code === 'invalid_format') {
    if (issue.format === 'email') {
      return 'El correo electrónico no es válido';
    }
    if (issue.format === 'url') {
      return 'La URL no es válida';
    }
  }

  if (issue.code === 'custom') {
    return issue.message || 'Valor inválido';
  }

  return issue.message || 'Campo inválido';
};

export const initZodSpanish = () => {
  z.setErrorMap(customErrorMap);
};

initZodSpanish();
