export type UserRole = 'user' | 'organization' | 'admin';

export interface User {
  id: number;
  name: string;
  email: string;
  role: UserRole;
  email_verified: boolean;
  created_at: string | null;
}
