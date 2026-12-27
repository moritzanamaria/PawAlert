import { z } from 'zod';

const email = z
  .string()
  .trim()
  .min(1, 'Email je obavezan.')
  .pipe(z.email('Unesite ispravan email.'));

export const loginSchema = z.object({
  email,
  password: z.string().min(1, 'Lozinka je obavezna.'),
});

// Same rules as Password::defaults() in the API: at least 8 characters, letters and numbers.
const newPassword = z
  .string()
  .min(8, 'Lozinka mora imati najmanje 8 znakova.')
  .regex(/[a-zA-Z]/, 'Lozinka mora sadržavati barem jedno slovo.')
  .regex(/\d/, 'Lozinka mora sadržavati barem jedan broj.');

const passwordsMatch = {
  check: (data: { password: string; password_confirmation: string }) =>
    data.password === data.password_confirmation,
  error: { message: 'Lozinke se ne podudaraju.', path: ['password_confirmation'] },
};

export const registerSchema = z
  .object({
    name: z.string().trim().min(1, 'Ime je obavezno.').max(255, 'Ime je predugačko.'),
    email,
    password: newPassword,
    password_confirmation: z.string(),
  })
  .refine(passwordsMatch.check, passwordsMatch.error);

export const forgotPasswordSchema = z.object({ email });

export const resetPasswordSchema = z
  .object({
    password: newPassword,
    password_confirmation: z.string(),
  })
  .refine(passwordsMatch.check, passwordsMatch.error);

export type LoginInput = z.infer<typeof loginSchema>;
export type RegisterInput = z.infer<typeof registerSchema>;
export type ForgotPasswordInput = z.infer<typeof forgotPasswordSchema>;
export type ResetPasswordInput = z.infer<typeof resetPasswordSchema>;
 