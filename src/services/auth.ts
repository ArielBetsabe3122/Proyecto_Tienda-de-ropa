// =====================================================
// SERVICIO DE AUTENTICACION
// Funciones para login, registro y logout.
// Todas usan el axios configurado en api.ts
// =====================================================

import api from './api';

export interface LoginPayload {
  email: string;
  password: string;
}

export interface RegisterPayload {
  name: string;
  email: string;
  password: string;
  password_confirmation: string;
  telefono?: string;
}

export interface User {
  id: number;
  name: string;
  email: string;
  rol: 'admin' | 'cliente';
}

export interface AuthResponse {
  user: User;
  token: string;
}

// Iniciar sesion
export async function login(payload: LoginPayload): Promise<AuthResponse> {
  const { data } = await api.post<AuthResponse>('/login', payload);
  // Guardamos token y usuario en localStorage para uso futuro
  localStorage.setItem('auth_token', data.token);
  localStorage.setItem('auth_user', JSON.stringify(data.user));
  return data;
}

// Registrar nuevo usuario
export async function register(payload: RegisterPayload): Promise<AuthResponse> {
  const { data } = await api.post<AuthResponse>('/register', payload);
  localStorage.setItem('auth_token', data.token);
  localStorage.setItem('auth_user', JSON.stringify(data.user));
  return data;
}

// Cerrar sesion
export async function logout(): Promise<void> {
  try {
    await api.post('/logout');
  } catch (e) {
    // Aunque falle, limpiamos local
  }
  localStorage.removeItem('auth_token');
  localStorage.removeItem('auth_user');
}

// Saber si hay un usuario logeado
export function getCurrentUser(): User | null {
  const raw = localStorage.getItem('auth_user');
  if (!raw) return null;
  try {
    return JSON.parse(raw) as User;
  } catch {
    return null;
  }
}

export function isLoggedIn(): boolean {
  return !!localStorage.getItem('auth_token');
}
