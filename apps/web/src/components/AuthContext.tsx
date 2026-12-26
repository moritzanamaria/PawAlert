import { createContext, type ReactNode } from 'react';
import { useQuery, useQueryClient } from '@tanstack/react-query';
import { useNavigate } from 'react-router-dom';
import { RouteNames } from '../constants';
import { CURRENT_USER_KEY, fetchCurrentUser, logout as logoutRequest } from '../lib/auth';
import type { User } from '../types/user';
import useLoading from '../hooks/useLoading';

export interface AuthContextValue {
  authUser: User | null;
  isLoggedIn: boolean;
  isAdmin: boolean;
  isLoading: boolean;
  logout: () => Promise<void>;
}

export const AuthContext = createContext<AuthContextValue | null>(null);

export function AuthProvider({ children }: { children: ReactNode }) {
  const queryClient = useQueryClient();
  const navigate = useNavigate();
  const { showLoading, hideLoading } = useLoading();

  // The session cookie lives in the browser, so the API tells us who is logged in.
  const { data: authUser = null, isPending } = useQuery({
    queryKey: CURRENT_USER_KEY,
    queryFn: fetchCurrentUser,
    staleTime: Infinity,
  });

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
    logout,
  };

  return <AuthContext.Provider value={value}>{children}</AuthContext.Provider>;
}
 