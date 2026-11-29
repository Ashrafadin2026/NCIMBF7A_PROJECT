# Project Guidelines

## Project context

This workspace is intended for a Laravel rubric system for a Web Application Development subject. The target stack is Laravel, Filament for instructor administration, and MySQL; local development is through Laragon.

The workspace was empty when these planning documents were written. Do not assume an application, installed dependencies, framework version, or existing coding conventions until the project is scaffolded and inspected.

## Source of truth

- Read [PRD.md](./PRD.md) for product behavior, rubric criteria, scope, and unresolved decisions.
- Read [ARCHITECTURE.md](./ARCHITECTURE.md) for the proposed domain model, security boundaries, and technical direction.
- Track implementation work in [TASKS.md](./TASKS.md).
- If an open decision changes, update the relevant document before or alongside implementation.

## Engineering guidance

- Follow the generated Laravel and Filament conventions for the versions actually installed.
- Keep controllers, routes, and Filament UI callbacks focused; enforce domain rules in validated application operations and authorization policies.
- Use Eloquent relationships, migrations, foreign keys, and database transactions for related assessment writes.
- Enforce access on the server. Draft assessments are instructor-only; teams may read only their own published results.
- Scores are integers from 0 through 5. Zero means no evidence/not attempted. Calculate the total from criterion scores; maximum is 50.
- Published results must not leak to other teams. Test both authorized access and denied access.
- Preserve the rubric wording used by an assessment if the reusable rubric changes.
- Add or update focused tests for scoring, publication, authorization, and data integrity.
- Keep local secrets and credentials in `.env`; never commit them.
- Do not add dependencies, architecture layers, or unrelated features without a clear requirement.

## Environment

Use the PHP/MySQL versions provided by Laragon only after verifying they are compatible with the selected Laravel and Filament versions. Document actual setup and test commands after the application is scaffolded; do not invent commands as established project conventions.
