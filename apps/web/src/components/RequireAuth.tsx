import { Navigate, Outlet, useLocation } from 'react-router-dom';
import { RouteNames } from '../constants';
import useAuth from '../hooks/useAuth';
import type { UserRole } from '../types/user';

interface RequireAuthProps {
  role?: UserRole;
}

export default function RequireAuth({ role }: RequireAuthProps) {
  const { authUser, isLoading } = useAuth();
  const location = useLocation();

  // Wait for /me before deciding, so a page refresh does not log the user out.
  if (isLoading) {
    return null;
  }

  if (!authUser) {
    return <Navigate to={RouteNames.LOGIN} replace state={{ povratak: location.pathname }} />;
  }

  if (role && authUser.role !== role) {
    return <Navigate to={RouteNames.HOME} replace />;
  }

  return <Outlet />;
}
