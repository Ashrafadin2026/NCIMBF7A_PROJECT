# Implementation Tasks

Tasks are ordered by prerequisites; complete and verify each phase before moving to dependent work. Items remain unchecked until implemented and tested.

## Phase 0 — Confirm decisions and environment

- [x] Confirm PHP, Composer, Node.js, and MySQL versions available in Laragon.
- [x] Choose Laravel 12 and a compatible Filament release with Laravel authentication.
- [x] Confirm authenticated student accounts and a team results portal for the MVP.
- [x] Confirm one assessment per project/team and direct edits of published results with audit history.
- [x] Confirm rubric editing, multiple rubrics, exports, and class summaries/charts for the MVP.
- [x] Update `PRD.md` and `ARCHITECTURE.md` with decisions before implementation.

## Phase 1 — Initialize the application

- [x] Scaffold the Laravel application in this workspace using the confirmed versions.
- [x] Configure the Laragon local host and MySQL database through local environment settings.
- [x] Install and configure Filament and the selected authentication approach.
- [x] Add basic health/setup documentation and verify the app boots locally.
- [x] Add the project's standard test and formatting commands to the documentation.

## Phase 2 — Build domain and persistence

- [x] Implement migrations and Eloquent models for courses, projects, teams, team members, rubric, criteria, assessments, scores, and assessment history as needed.
- [x] Add foreign keys, indexes, and the agreed uniqueness constraints.
- [x] Seed the 10 rubric criteria and all supplied performance descriptions.
- [x] Include the score scale: 0 = no evidence/not attempted, 1-2 = Poor, 3 = Satisfactory, 4 = Good, 5 = Excellent.
- [x] Implement assessment-time rubric snapshots so past assessment text remains stable.
- [ ] Add unit tests for score validation, total calculation, and snapshot behavior.

## Phase 3 — Instructor administration

- [x] Create Filament management screens for courses, projects, teams, and team membership.
- [ ] Implement instructor authorization and scope records to the appropriate course/project.
- [ ] Build the assessment workflow with 10 criterion scores and criterion-level feedback.
- [ ] Add the overall team comment and automatically calculated total out of 50.
- [ ] Support saving incomplete assessments as drafts.
- [ ] Validate that all required scores are present before publication.
- [ ] Add feature tests for CRUD, score boundaries, draft behavior, and instructor access.

## Phase 4 — Publication and team results

- [ ] Implement the explicit draft-to-published transition with publisher and timestamp.
- [ ] Enforce draft privacy and prevent unauthorized status changes.
- [x] Implement team results access using the agreed student identity/access approach.
- [x] Show published criterion scores, descriptions, feedback, total, and overall comment.
- [x] Verify a team cannot view another team's results or any draft result.
- [ ] Add feature tests for publish rules, team membership, and denied access.

## Phase 5 — Quality and handoff

- [x] Run migrations and rubric seed on a clean local database.
- [x] Run focused tests, then the full configured test suite.
- [ ] Review accessibility, responsive behavior, validation messages, and empty states.
- [ ] Verify local Laragon setup from a clean checkout without committing secrets.
- [ ] Update this task list and setup/product/architecture documentation to match the implemented behavior.

## Later / optional

- [ ] Add CSV/PDF exports if required.
- [ ] Add class-level score summaries and charts if required.
- [ ] Add student notifications for publication if required.
- [ ] Add richer revision history for published assessment corrections if required.
