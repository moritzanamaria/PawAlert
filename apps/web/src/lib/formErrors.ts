import type { FieldValues, Path, UseFormSetError } from 'react-hook-form';
import { ApiError } from './api';

// Shows Laravel validation errors (422, or 429 after too many logins)
// under the matching form fields, and anything else above the form.
export function applyServerErrors<T extends FieldValues>(
  error: unknown,
  setError: UseFormSetError<T>,
): void {
  if (error instanceof ApiError && Object.keys(error.errors).length > 0) {
    for (const [field, messages] of Object.entries(error.errors)) {
      setError(field as Path<T>, { type: 'server', message: messages[0] });
    }

    return;
  }

  setError('root.server', {
    type: 'server',
    message: 'Nešto je pošlo po zlu. Pokušajte ponovno za nekoliko trenutaka.',
  });
}
 