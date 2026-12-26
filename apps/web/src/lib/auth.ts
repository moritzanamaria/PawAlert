import { api, ApiError } from './api';
import type { User } from '../types/user';
import type { LoginInput, RegisterInput } from '../schemas/authSchemas';

// TanStack Query cache key for the logged-in user.
export const CURRENT_USER_KEY = ['auth', 'me'];

// Laravel API Resources wrap the payload in a "data" key.
type Resource<T> = { data: T };

export async function fetchCurrentUser(): Promise<User | null> {
  try {
    const response = await api.get<Resource<User>>('/me');

    return response.data;
  } catch (error) {
    // 401 simply means nobody is logged in.
    if (error instanceof ApiError && error.status === 401) {
      return null;
    }

    throw error;
  }
}

export async function login(credentials: LoginInput): Promise<User> {
  const response = await api.post<Resource<User>>('/login', credentials);

  return response.data;
}

export async function register(input: RegisterInput): Promise<User> {
  const response = await api.post<Resource<User>>('/register', input);

  return response.data;
}

export async function logout(): Promise<void> {
  await api.post<void>('/logout');
}
 