import { useMutation, useQueryClient } from '@tanstack/react-query';
import { CURRENT_USER_KEY, login, register } from '../lib/auth';
import type { User } from '../types/user';

// After login or registration the API returns the user, so we store it
// in the cache instead of asking /me again.
function useStoreUser() {
  const queryClient = useQueryClient();

  return (user: User) => queryClient.setQueryData(CURRENT_USER_KEY, user);
}

export function useLogin() {
  const storeUser = useStoreUser();

  return useMutation({ mutationFn: login, onSuccess: storeUser });
}

export function useRegister() {
  const storeUser = useStoreUser();

  return useMutation({ mutationFn: register, onSuccess: storeUser });
}
 