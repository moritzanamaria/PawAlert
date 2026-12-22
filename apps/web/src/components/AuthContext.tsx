import { createContext, type ReactNode } from 'react';
import { useQuery, useQueryClient } from '@tanstack/react-query';
import { useNavigate } from 'react-router-dom';
import { RouteNames } from '../constants';
import { ApiError } from '../lib/api';
import { fetchCurrentUser, login as loginRequest, logout as logoutRequest } from '../lib/auth';
import type { User } from '../types/user';
import useLoading from '../hooks/useLoading';
import useModal from '../hooks/useModal';

export interface AuthContextValue {
  authUser: User | null;
  isLoggedIn: boolean;
  isAdmin: boolean;
  isLoading: boolean;
  login: (email: string, password: string, povratak?: string) => Promise<void>;
  logout: () => Promise<void>;
}

export const AuthContext = createContext<AuthContextValue | null>(null);

export const CURRENT_USER_KEY = ['auth', 'me'];

export function AuthProvider({ children }: { children: ReactNode }) {
  const queryClient = useQueryClient();
  const navigate = useNavigate();
  const { showLoading, hideLoading } = useLoading();
  const { showModal } = useModal();

  // The session cookie lives in the browser, so the API tells us who is logged in.
  const { data: authUser = null, isPending } = useQuery({
    queryKey: CURRENT_USER_KEY,
    queryFn: fetchCurrentUser,
    staleTime: Infinity,
  });

  async function login(email: string, password: string, povratak: string = RouteNames.HOME) {
    showLoading();
    try {
      const user = await loginRequest({ email, password });
      queryClient.setQueryData(CURRENT_USER_KEY, user);
      navigate(povratak, { replace: true });
    } catch (error) {
      showModal(error instanceof ApiError ? error.message : 'Prijava trenutno nije moguća.');
    } finally {
      hideLoading();
    }
  }

  async function logout() {
    showLoading();
    try {
      await logoutRequest();
    } finally {
      // Forget all cached data that belonged to this user.
      queryClient.clear();
      queryClient.setQueryData(CURRENT_USER_KEY, null);
      hideLoading();
      navigate(RouteNames.HOME);
    }
  }

  const value: AuthContextValue = {
    authUser,
    isLoggedIn: authUser !== null,
    isAdmin: authUser?.role === 'admin',
    isLoading: isPending,
    login,
    logout,
  };

  return <AuthContext.Provider value={value}>{children}</AuthContext.Provider>;
}
