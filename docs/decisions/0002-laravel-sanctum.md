# 0002. Use Laravel with Sanctum SPA authentication

- Status: Accepted
- Date: 2026-12-17

## Context

In v1 all data lived in Firebase and login was done in the browser: the app
loaded user records, including password hashes, and compared them with bcrypt
on the client. This exposed the hashes and could not enforce permissions.

Version 2 needs a real backend with:

- server-side authentication and role-based permissions (user, organization, admin)
- validation, file uploads, background jobs and e-mail
- geographic search ("near me"), which needs PostgreSQL with PostGIS
- good support for automated tests

## Decision

- Build the API with **Laravel** (latest stable version) under `/api/v1`.
- Authenticate with **Laravel Sanctum in SPA mode**: the React app logs in
  through the API and receives an HttpOnly session cookie protected by CSRF.
- Authorise with Laravel **Policies** and user roles.
- Validate input with Form Requests and shape output with API Resources.

## Consequences

- Passwords and hashes never leave the server.
- Session cookies are HttpOnly, so JavaScript cannot read them (safer than
  storing tokens in `localStorage`).
- Frontend and API must share the same top-level domain in production
  (for example `pawalert.hr` and `api.pawalert.hr`), so a custom domain is needed.
- The frontend has to request `/sanctum/csrf-cookie` before logging in and send
  requests with credentials.
- Laravel brings queues, mail, storage and testing (Pest) out of the box,
  so less custom code is needed for these features.