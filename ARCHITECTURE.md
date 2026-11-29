# Architecture

## Status

Architecture for the first release. The workspace was scaffolded with Laravel 12 and MySQL 8.4.3; Filament is the instructor presentation layer.

## Technology

- **Backend:** Laravel, using MVC and Laravel's validation, authentication, authorization, migrations, and Eloquent ORM.
- **Admin UI:** Filament panel for instructors.
- **Database:** MySQL managed locally through Laragon during development.
- **Team results UI:** A small authenticated Laravel page/route for team members, unless the open decision about student access selects another delivery method.
- **Frontend:** Use Filament components for instructor workflows; choose the team-facing frontend approach to match the Laravel starter/project conventions.

Choose framework/package versions only after checking the PHP version installed in Laragon and compatibility requirements. Do not assume a Laravel or Filament major version in application code before project bootstrap.

## Application boundaries

### Instructor panel

Filament resources/pages provide class, project, team, rubric, and assessment management. Filament is the presentation and workflow layer; authorization and domain rules must also be enforced in policies/services and validated server-side.

### Team results

The team-facing surface is read-only for the first release: authenticated team members can view published assessments for their own team. It must not expose drafts, other teams' records, or administrative actions.

### Domain/application layer

Keep business rules out of routes and Filament page callbacks where practical. Use Laravel policies for access checks and focused actions/services for meaningful operations such as publishing an assessment. Eloquent models own relationships and casts; controllers/pages coordinate requests and responses.

## Proposed domain model

```text
User
  ├── Instructor-created administrative identity
  └── Student identity (if authenticated student access is confirmed)

Course
  ├── Projects
  └── Teams
       └── TeamMembers -> Student/User

Rubric
  └── RubricCriteria (10 ordered criteria and performance descriptions)

Assessment
  ├── belongs to Course, Project, Team, Rubric, and creating Instructor
  ├── has status: draft | published
  ├── has rubric_snapshot (immutable wording used for this assessment)
  └── AssessmentScores (one per criterion)
       ├── integer score: 0..5
       └── optional criterion feedback
     + optional overall team comment
     + publication metadata
     + audit/history records
```

### Entity responsibilities

- **User:** Authenticated identity. Assign instructor/student capability using the project's chosen authorization pattern; do not rely on hidden navigation for access control.
- **Course:** Class/subject offering used to group projects and teams.
- **Project:** Work being assessed within a course.
- **Team:** Instructor-managed project group.
- **TeamMember:** Membership linking student identities to teams. If student sign-in is deferred, membership can initially be represented as roster records without portal credentials.
- **Rubric:** Reusable rubric definition.
- **RubricCriterion:** Criterion title, order, and performance descriptions, including the 0-score guidance.
- **Assessment:** Team/project scoring event, draft/published state, total derived from scores, overall feedback, rubric snapshot, and publication metadata.
- **AssessmentScore:** One criterion score and optional feedback for an assessment.
- **AssessmentEvent (proposed):** Minimal append-only record of important edits/publication events, actor, timestamp, and relevant before/after values. Keep detailed history policy aligned with the open decision in the PRD.

## Data integrity

- Use foreign keys for all relational associations.
- Restrict criterion scores to integer values from 0 through 5 using request validation and, where supported by the selected MySQL version, a database check constraint.
- Store one score row per assessment/criterion; enforce a unique `(assessment_id, rubric_criterion_id)` key for criteria referenced by the snapshot strategy. If rubric snapshots use copied criterion identifiers, keep those identifiers assessment-local.
- Enforce the agreed assessment uniqueness rule at the database level. Proposed MVP default: one assessment per `(project_id, team_id)`.
- Calculate total as the sum of assessment score rows; do not persist a separately editable total. If performance later requires a cached total, derive/update it transactionally and test consistency.
- Store rubric snapshots as structured JSON or normalized snapshot rows. Prefer snapshot rows if querying historical criterion text is needed; choose during implementation based on the selected Laravel/MySQL version and reporting needs.
- Use transactions when saving the complete score set or publishing.

## Assessment lifecycle

```text
Draft -- publish (all required scores present) --> Published
```

- Only an authorized instructor can create or edit an assessment.
- Drafts are instructor-only.
- Publication is an explicit action that records publisher and timestamp.
- Team queries must filter to published assessments and verify membership.
- Published edits/revisions require a confirmed policy; retain an audit trail if they are allowed.

## Authorization

- Require authentication for the instructor panel and team results.
- Use Laravel policies/gates for course, team, and assessment actions.
- Instructors may manage only the courses/projects they are assigned to (exact assignment model can be simplified if there is only one instructor in the initial deployment).
- A student can read only published assessments belonging to a team of which they are a member.
- Never accept a team identifier from the client as sufficient proof of access.

## Suggested Laravel structure

```text
app/
  Filament/Resources/          # Instructor CRUD and assessment workflows
  Http/Controllers/            # Team read-only results endpoints/pages
  Http/Requests/               # Request validation where applicable
  Models/                      # Eloquent entities and relationships
  Policies/                    # Authorization rules
  Actions/                     # Focused operations such as PublishAssessment
database/
  migrations/
  seeders/                      # Initial rubric seed data
resources/views/                # Team-facing pages if using Blade
routes/
  web.php
tests/
  Feature/
  Unit/
```

Adjust names to the Laravel/Filament version and conventions generated at bootstrap; avoid introducing layers for simple CRUD that add no value.

## Local development with Laragon

1. Confirm the Laragon PHP version satisfies the chosen Laravel and Filament versions.
2. Create/configure the MySQL database in Laragon and set local values in `.env`.
3. Install dependencies through Composer after the Laravel application is scaffolded.
4. Run migrations and seed the initial rubric.
5. Serve through Laragon's virtual host or Laravel's local development command, following the scaffolded project's standard workflow.
6. Keep `.env`, database dumps with real user data, and credentials out of version control.

## Testing strategy

- **Unit:** score bounds, total calculation, status rules, and rubric snapshot behavior.
- **Feature:** instructor CRUD/authorization, draft privacy, publish validation, team membership checks, published results visibility, and cross-team access denial.
- **Database:** foreign keys, uniqueness constraints, and transactional score updates.
- Run the repository's configured test/lint commands once the Laravel project is initialized.
