import { useForm } from 'react-hook-form';
import { zodResolver } from '@hookform/resolvers/zod';
import { useMutation } from '@tanstack/react-query';
import { Alert, Button, Card, Col, Container, Form, Row } from 'react-bootstrap';
import { Link, useNavigate, useSearchParams } from 'react-router-dom';
import { RouteNames } from '../../constants';
import { ApiError } from '../../lib/api';
import { resetPassword } from '../../lib/auth';
import { applyServerErrors } from '../../lib/formErrors';
import { resetPasswordSchema, type ResetPasswordInput } from '../../schemas/authSchemas';

export default function ResetPassword() {
  const navigate = useNavigate();
  const [searchParams] = useSearchParams();
  const token = searchParams.get('token') ?? '';
  const email = searchParams.get('email') ?? '';
  const mutation = useMutation({ mutationFn: resetPassword });

  const {
    register,
    handleSubmit,
    setError,
    formState: { errors },
  } = useForm<ResetPasswordInput>({
    resolver: zodResolver(resetPasswordSchema),
    defaultValues: { password: '', password_confirmation: '' },
  });

  // Without a token and e-mail from the reset link there is nothing to reset.
  if (!token || !email) {
    return (
      <Container className="mt-4">
        <Alert variant="warning">
          Poveznica nije ispravna. <Link to={RouteNames.FORGOT_PASSWORD}>Zatražite novu</Link>.
        </Alert>
      </Container>
    );
  }

  function onSubmit(values: ResetPasswordInput) {
    mutation.mutate(
      { ...values, token, email },
      {
        onSuccess: () => navigate(`${RouteNames.LOGIN}?reset=1`, { replace: true }),
        onError: (error) => {
          // The API reports an expired or already used link as an error on "email".
          if (error instanceof ApiError && error.errors.email) {
            setError('root.link', { type: 'server' });

            return;
          }

          applyServerErrors(error, setError);
        },
      },
    );
  }

  return (
    <Container className="mt-4">
      <Form onSubmit={handleSubmit(onSubmit)} noValidate>
        <Card className="shadow-sm">
          <Card.Body>
            <Card.Title className="mb-3">Nova lozinka</Card.Title>
            <p className="text-muted">
              Račun: <strong>{email}</strong>
            </p>

            {errors.root?.server && (
              <Alert variant="danger">{errors.root.server.message}</Alert>
            )}

            {errors.root?.link && (
              <Alert variant="danger">
                Poveznica je istekla ili je već iskorištena.{' '}
                <Link to={RouteNames.FORGOT_PASSWORD}>Zatražite novu</Link>.
              </Alert>
            )}

            <Row>
              <Col md={6}>
                <Form.Group controlId="password" className="mb-3">
                  <Form.Label className="fw-bold">Nova lozinka</Form.Label>
                  <Form.Control
                    type="password"
                    placeholder="Najmanje 8 znakova, slova i brojevi"
                    autoComplete="new-password"
                    isInvalid={!!errors.password}
                    {...register('password')}
                  />
                  <Form.Control.Feedback type="invalid">{errors.password?.message}</Form.Control.Feedback>
                </Form.Group>
              </Col>
              <Col md={6}>
                <Form.Group controlId="password_confirmation" className="mb-3">
                  <Form.Label className="fw-bold">Potvrdi lozinku</Form.Label>
                  <Form.Control
                    type="password"
                    placeholder="Ponovite lozinku"
                    autoComplete="new-password"
                    isInvalid={!!errors.password_confirmation}
                    {...register('password_confirmation')}
                  />
                  <Form.Control.Feedback type="invalid">
                    {errors.password_confirmation?.message}
                  </Form.Control.Feedback>
                </Form.Group>
              </Col>
            </Row>

            <div className="d-flex justify-content-end mt-3">
              <Button type="submit" variant="success" className="px-4" disabled={mutation.isPending}>
                {mutation.isPending ? 'Spremanje…' : 'Spremi lozinku'}
              </Button>
            </div>
          </Card.Body>
        </Card>
      </Form>
    </Container>
  );
}
 