import { useMutation } from '@tanstack/react-query';
import { Alert, Button } from 'react-bootstrap';
import useAuth from '../hooks/useAuth';
import { resendVerificationEmail } from '../lib/auth';

// Reminds a logged-in user to confirm their e-mail and lets them ask for a new link.
export default function VerifyEmailBanner() {
  const { authUser } = useAuth();
  const mutation = useMutation({ mutationFn: resendVerificationEmail });

  if (!authUser || authUser.email_verified) {
    return null;
  }

  return (
    <Alert variant="warning" className="d-flex flex-column flex-md-row gap-2 justify-content-between align-items-md-center mt-3">
      <span>
        {mutation.isSuccess
          ? `Nova poveznica je poslana na ${authUser.email}.`
          : `Potvrdite email adresu (${authUser.email}). Poveznicu smo vam poslali emailom.`}
      </span>
      {!mutation.isSuccess && (
        <Button size="sm" variant="outline-dark" onClick={() => mutation.mutate()} disabled={mutation.isPending}>
          {mutation.isPending ? 'Slanje…' : 'Pošalji ponovno'}
        </Button>
      )}
    </Alert>
  );
}
 