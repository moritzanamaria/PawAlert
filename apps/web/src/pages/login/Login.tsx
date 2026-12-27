import { useForm } from 'react-hook-form';
import { zodResolver } from '@hookform/resolvers/zod';
import { Alert, Button, Card, Col, Container, Form, Row } from 'react-bootstrap';
import { Link, Navigate, useLocation, useSearchParams } from 'react-router-dom';
import { RouteNames } from '../../constants';
import useAuth from '../../hooks/useAuth';
import { useLogin } from '../../hooks/useAuthMutations';
import { applyServerErrors } from '../../lib/formErrors';
import { loginSchema, type LoginInput } from '../../schemas/authSchemas';

// Accounts from the API's DatabaseSeeder, shown only in local development.
const DEMO_ACCOUNTS = [
  { label: 'Admin', email: 'admin@pawalert.test' },
  { label: 'Organizacija', email: 'shelter@pawalert.test' },
  { label: 'Korisnik', email: 'user@pawalert.test' },
];

export default function Login() {
  const { isLoggedIn } = useAuth();
  const location = useLocation();
  const [searchParams] = useSearchParams();
  const loginMutation = useLogin();

  const {
    register,
    handleSubmit,
    setValue,
    setError,
    clearErrors,
    formState: { errors },
  } = useForm<LoginInput>({
    resolver: zodResolver(loginSchema),
    defaultValues: { email: '', password: '' },
  });

  // After a successful login the user is in the cache and this sends them back.
  if (isLoggedIn) {
    const povratak = location.state?.povratak ?? RouteNames.HOME;

    return <Navigate to={povratak} replace />;
  }

  function onSubmit(values: LoginInput) {
    loginMutation.mutate(values, {
      onError: (error) => applyServerErrors(error, setError),
    });
  }

  function fillDemoAccount(email: string) {
    setValue('email', email);
    setValue('password', 'password');
    clearErrors();
  }

  return (
    <Container className="mt-4">
      {searchParams.get('verified') === '1' && (
        <Alert variant="success">Email je potvrđen. Sada se možete prijaviti.</Alert>
      )}


      {searchParams.get('reset') === '1' && (

        <Alert variant="success">Lozinka je promijenjena. Prijavite se novom lozinkom.</Alert>

      )}

      {import.meta.env.DEV && (
        <Row className="mb-3 g-2">
          {DEMO_ACCOUNTS.map((account) => (
            <Col md={4} key={account.email}>
              <button
                type="button"
                className="card p-2 bg-light text-center w-100"
                style={{ borderStyle: 'dashed' }}
                onClick={() => fillDemoAccount(account.email)}
              >
                <small className="text-muted">Klikni za: {account.label}</small>
                <span className="fw-bold">{account.email}</span>
              </button>
            </Col>
          ))}
        </Row>
      )}

      <Form onSubmit={handleSubmit(onSubmit)} noValidate>
        <Card className="shadow-sm">
          <Card.Body>
            <Card.Title className="mb-4">Podaci za prijavu</Card.Title>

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

            <Form.Group controlId="password" className="mb-3">
              <Form.Label className="fw-bold">Lozinka</Form.Label>
              <Form.Control
                type="password"
                placeholder="Unesite lozinku"
                autoComplete="current-password"
                isInvalid={!!errors.password}
                {...register('password')}
              />
              <Form.Control.Feedback type="invalid">{errors.password?.message}</Form.Control.Feedback>
            </Form.Group>


            <div className="text-end mt-1">
              <small>
                <Link to={RouteNames.FORGOT_PASSWORD}>Zaboravili ste lozinku?</Link>
              </small>
            </div>

            <hr />

            <div className="d-flex flex-column flex-md-row gap-2 justify-content-between align-items-md-center mt-4">
              <small className="text-muted">
                Nemate račun? <Link to={RouteNames.REGISTRACIJA}>Registrirajte se</Link>
              </small>
              <Button type="submit" variant="success" className="px-4" disabled={loginMutation.isPending}>
                {loginMutation.isPending ? 'Prijava…' : 'Prijavi se'}
              </Button>
            </div>
          </Card.Body>
        </Card>
      </Form>
    </Container>
  );
}
