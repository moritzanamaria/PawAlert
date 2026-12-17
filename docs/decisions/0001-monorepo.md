# 0001. Use a monorepo for web and API

- Status: Accepted
- Date: 2026-12-17

## Context

PawAlert v1 was a React single-page app with Firebase and no backend of its own.
Version 2 adds a Laravel REST API, a PostgreSQL database and background jobs.
The project is developed by one person, and frontend and API changes often belong
to the same feature (for example a new endpoint and the page that uses it).

## Decision

Keep everything in the existing `pawalert` repository, organised as a monorepo:

- `apps/web` for the React frontend (moved with `git mv` to keep its history)
- `apps/api` for the Laravel API
- `docker/` and `docker-compose.yml` for the local environment
- `docs/` for architecture notes and decision records

The v1 course version stays available under the tag `v1.0-edunova`.

## Consequences

- One pull request can contain a full feature across API and frontend.
- One `docker compose up` starts the whole stack locally.
- The history of v1 and v2 stays in one place.
- CI has to run separate jobs for `apps/api` and `apps/web`.
- Each app keeps its own dependencies (`composer.json`, `package.json`),
  so there is no shared tooling between PHP and JavaScript.