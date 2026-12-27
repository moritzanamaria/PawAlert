import { useForm } from 'react-hook-form';
import { zodResolver } from '@hookform/resolvers/zod';
import { useMutation } from '@tanstack/react-query';
import { Alert, Button, Card, Container, Form } from 'react-bootstrap';
import { Link } from 'react-router-dom';
import { RouteNames } from '../../constants';
import { forgotPassword } from '../../lib/auth';
import { applyServerErrors } from '../../lib/formErrors';
import { forgotPasswordSchema, type ForgotPasswordInput } from '../../schemas/authSchemas';

export default function ForgotPassword() {
  const mutation = useMutation({ mutationFn: forgotPassword });

  const {
    register,
    handleSubmit,
    setError,
    formState: { errors },
  } = useForm<ForgotPasswordInput>({
    resolver: zodResolver(forgotPasswordSchema),
    defaultValues: { email: '' },
  });

  function onSubmit(values: ForgotPasswordInput) {
    mutation.mutate(values, {
      onError: (error) => applyServerErrors(error, setError),
    });
  }

  return (
    <Container className="mt-4">
      <Card className="shadow-sm">
        <Card.Body>
          <Card.Title className="mb-3">Zaboravljena lozinka</Card.Title>

          {mutation.isSuccess ? (
            // The API gives the same answer for every e-mail, so we do too.
            <Alert variant="success" className="mb-0">
              Ako postoji račun s tom adresom, poslali smo poveznicu za novu lozinku. Provjerite email.
            </Alert>
          ) : (
            <Form onSubmit={handleSubmit(onSubmit)} noValidate>
              <p className="text-muted">Upišite email s kojim ste se registrirali i poslat ćemo vam poveznicu za novu lozinku.</p>

              {errors.root?.server && (
                <Alert variant="danger">{errors.root.server.message}</Alert>
              )}

              <Form.Group controlId="email" className="mb-3">
                <Form.Label className="fw-bold">Email</Form.Label>
                <Form.Control
                  type="email"
                  placeholder="vas@email.hr"
                  autoComplete="email"
                  isInvalid={!!errors.email}
                  {...register('email')}
                />
                <Form.Control.Feedback type="invalid">{errors.email?.message}</Form.Control.Feedback>
              </Form.Group>

              <div className="d-flex flex-column flex-md-row gap-2 justify-content-between align-items-md-center mt-4">
                <small>
                  <Link to={RouteNames.LOGIN}>Natrag na prijavu</Link>
                </small>
                <Button type="submit" variant="success" className="px-4" disabled={mutation.isPending}>
                  {mutation.isPending ? 'Slanje…' : 'Pošalji poveznicu'}
                </Button>
              </div>
            </Form>
          )}
        </Card.Body>
      </Card>
    </Container>
  );
}
 