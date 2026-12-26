import { useForm } from 'react-hook-form';
import { zodResolver } from '@hookform/resolvers/zod';
import { Alert, Button, Card, Col, Container, Form, Row } from 'react-bootstrap';
import { Link, Navigate, useNavigate } from 'react-router-dom';
import { RouteNames } from '../../constants';
import useAuth from '../../hooks/useAuth';
import { useRegister } from '../../hooks/useAuthMutations';
import useModal from '../../hooks/useModal';
import { applyServerErrors } from '../../lib/formErrors';
import { registerSchema, type RegisterInput } from '../../schemas/authSchemas';

export default function Registracija() {
  const { isLoggedIn } = useAuth();
  const navigate = useNavigate();
  const { showModal } = useModal();
  const registerMutation = useRegister();

  const {
    register,
    handleSubmit,
    setError,
    formState: { errors },
  } = useForm<RegisterInput>({
    resolver: zodResolver(registerSchema),
    defaultValues: { name: '', email: '', password: '', password_confirmation: '' },
  });

  // A logged-in user has nothing to do here (unless they have just registered).
  if (isLoggedIn && !registerMutation.isSuccess) {
    return <Navigate to={RouteNames.HOME} replace />;
  }

  function onSubmit(values: RegisterInput) {
    registerMutation.mutate(values, {
      onSuccess: () => {
        navigate(RouteNames.MOJ_PROFIL, { replace: true });
        showModal('Račun je kreiran. Poslali smo vam email s poveznicom za potvrdu adrese.');
      },
      onError: (error) => applyServerErrors(error, setError),
    });
  }

  return (
    <Container className="mt-4">
      <Form onSubmit={handleSubmit(onSubmit)} noValidate>
        <Card className="shadow-sm">
          <Card.Body>
            <Card.Title className="mb-4">Podaci za registraciju</Card.Title>

            {errors.root?.server && (
              <Alert variant="danger">{errors.root.server.message}</Alert>
            )}

            <Row>
              <Col md={6}>
                <Form.Group controlId="name" className="mb-3">
                  <Form.Label className="fw-bold">Ime</Form.Label>
                  <Form.Control
                    type="text"
                    placeholder="Ime i prezime ili naziv udruge"
                    autoComplete="name"
                    isInvalid={!!errors.name}
                    {...register('name')}
                  />
                  <Form.Control.Feedback type="invalid">{errors.name?.message}</Form.Control.Feedback>
                </Form.Group>
              </Col>
              <Col md={6}>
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
              </Col>
            </Row>

            <Row>
              <Col md={6}>
                <Form.Group controlId="password" className="mb-3">
                  <Form.Label className="fw-bold">Lozinka</Form.Label>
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

            <hr />

            <div className="d-flex flex-column flex-md-row gap-2 justify-content-between align-items-md-center mt-4">
              <small className="text-muted">
                Već imate račun? <Link to={RouteNames.LOGIN}>Prijavite se</Link>
              </small>
              <Button type="submit" variant="success" className="px-4" disabled={registerMutation.isPending}>
                {registerMutation.isPending ? 'Registracija…' : 'Registriraj se'}
              </Button>
            </div>
          </Card.Body>
        </Card>
      </Form>
    </Container>
  );
}
 