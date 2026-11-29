# Product Requirements Document

## Product

**Working name:** Web Application Development Rubric System

## Purpose

Give instructors a consistent way to assess Web Application Development projects by team, explain each score with feedback, and share results only after publication.

## Users

- **Instructor:** Sets up classes/projects and teams, assesses team projects, and publishes results.
- **Team member:** Views the team's published assessment and feedback. The exact sign-in/access method is an open decision.

## Goals

- Apply the supplied 10-criterion rubric consistently to each team project.
- Support integer scores from 0 to 5 for every criterion and calculate a total out of 50.
- Let instructors add feedback for each criterion and an overall team comment.
- Keep draft assessments private and show them to the team only after the instructor publishes them.
- Preserve the rubric text used for each assessment so later rubric edits do not rewrite assessment history.

## Out of scope for the first release

- Individual student scoring or peer assessment.
- Student self-enrollment or self-managed teams.
- Payments, notifications, and integrations with an LMS.
- PDF/CSV exports and advanced analytics, pending instructor need.

## Core workflow

1. An instructor signs in to the Filament admin panel.
2. The instructor creates a class/course and project, then creates teams and assigns team members.
3. The instructor opens an assessment for a team/project and scores each criterion from 0 to 5.
4. The instructor may save an incomplete assessment as a private draft.
5. The system calculates the total from the criterion scores (maximum 50).
6. The instructor adds criterion-level feedback and an overall team comment, then publishes.
7. Team members can view the published scores, total, and feedback. They cannot see draft data.
8. The instructor can review prior assessment state if an already-published result needs correction; the correction/audit policy is an open decision.

## Assessment rubric

Each criterion is worth up to 5 points. A score of 0 means no evidence or not attempted. Scores 1 and 2 both use the Poor performance description; the instructor chooses the exact integer score.

| # | Criterion | Excellent (5) | Good (4) | Satisfactory (3) | Poor (1-2) |
|---|---|---|---|---|---|
| 1 | Backend Architecture (Laravel MVC) | Flawless MVC separation. Controllers are slim and routes are well-organized with proper middleware. | Good MVC structure, but minor business logic leakage into routes or views. | Basic MVC structure. Heavy controllers or inconsistent use of middleware. | Spaghetti code. Logic heavily mixed in routes/views. Poor routing. |
| 2 | Database Design (MySQL & ORM) | Excellent 3NF normalization. Seamless use of Eloquent ORM, relationships, and migrations. | Mostly normalized. Good use of ORM, but lacks some foreign key constraints or indices. | Redundant data structures. Occasional fallback to raw SQL where ORM should be used. | Poorly designed database. Missing relationships, no migrations used. |
| 3 | Frontend Framework Integration | Seamless integration of a frontend framework (Vue/React) or robust Blade/component ecosystem. | Functional integration of frontend tools, but code organization lacks polish. | Heavy reliance on unmodified standard templates. Limited custom frontend logic. | No distinct frontend framework used. Extremely poor component structure. |
| 4 | UI/UX & Responsiveness | Highly responsive, accessible, and intuitive UI. Professional visual design across all devices. | UI is responsive but lacks visual polish. Minor usability or navigation issues. | Functional but not fully responsive. Usability is clunky or unintuitive on mobile. | Broken UI elements. Extremely poor user experience and navigation. |
| 5 | Core CRUD Operations | Complete, bug-free CRUD. Robust server-side and client-side form validation with CSRF protection. | CRUD works well. Basic validation present, but UX on error handling could be better. | Missing some CRUD features (e.g., Delete is bugged). Weak validation. | CRUD is fundamentally broken. Major data integrity or security issues. |
| 6 | Search & Filtering | Complex, multi-parameter search using advanced Eloquent features (e.g., local scopes, dynamic queries). | Functional search/filter, but limited to single parameters or basic LIKE queries. | Rudimentary search implementation. Buggy when combining filters. | No search or filter capabilities implemented. |
| 7 | Data Reporting | Dynamic, relevant reports providing strong business value. Neatly formatted and exportable (PDF/CSV). | Reports generated correctly but lack deep analytical value or export options. | Basic tabular reports only. Hardcoded parameters or minimal data aggregation. | No reporting feature, or reports fail to pull correct data. |
| 8 | Data Visualization (Charts) | Beautiful, interactive charts (Chart.js/ApexCharts) fetching dynamic, aggregated data via API. | Charts display accurately but are static or lack interactive tooltips. | Simple, rudimentary charts. Minimal aggregation mapping. | Charts are missing, hardcoded, or broken. |
| 9 | Self-Exploration & Innovation | Exceptional independent learning. Integrates advanced features (e.g., APIs, WebSockets, 2FA). | Good effort to include one self-explored feature, implemented correctly with minor flaws. | Attempted to include an external library, but execution is buggy or incomplete. | No independent exploration. Strictly adhered to basic lecture materials. |
| 10 | Engineering Practices (Git & Docs) | Excellent Git workflow (branching, PRs), equal teamwork. Professional README and ERD provided. | Good use of Git. Basic setup instructions and ERD included in documentation. | Minimal Git usage. Missing crucial diagrams (ERD) or setup instructions are unclear. | No version control used (zip upload). No documentation. Unequal team contribution. |

## Functional requirements

### Setup and team management

- Instructors can create and manage classes/courses, projects, teams, and team membership.
- A team belongs to a class/course; a project belongs to a class/course.
- The instructor can identify which team is being assessed for which project.
- The first release is instructor-managed; students do not create or join teams.

### Rubric and scoring

- The initial rubric contains the 10 criteria and descriptions above.
- Each criterion score is an integer from 0 through 5.
- The score form communicates that 0 means no evidence/not attempted; 1-2 are Poor, 3 Satisfactory, 4 Good, and 5 Excellent.
- The total is the sum of criterion scores and is displayed out of 50. It is never manually entered.
- Each criterion has an optional feedback field; an overall team comment is also supported.
- An assessment can be saved as a draft before all scores or feedback are complete.

### Publication and visibility

- Assessments have at least Draft and Published states.
- Draft scores and feedback are visible to authorized instructors only.
- Only published assessments are visible to the assessed team.
- Publishing is an explicit instructor action.
- Access checks must enforce team membership and assessment visibility on the server, not only in the interface.

### History

- Each assessment records the rubric wording/version used when it was created.
- Assessment changes record who made the change and when.
- The precise behavior for editing a published assessment is to be confirmed; see Open decisions.

## Non-functional requirements

- Use Laravel conventions, Filament for instructor administration, and MySQL for persistence.
- Enforce authentication and authorization on all administrative and team-facing data.
- Validate score bounds and assessment state transitions server-side.
- Use database transactions where multi-record assessment changes must remain consistent.
- Keep totals derived from persisted criterion scores to avoid mismatches.
- Work locally in Laragon; environment-specific secrets and database credentials belong in `.env`, never in committed documentation or code.

## Success criteria

- An instructor can create a class, project, team, and assessment without editing database records directly.
- The system accepts only integer criterion scores in the range 0-5 and shows the correct total out of 50.
- Draft assessment data is unavailable to team members.
- A published assessment is visible to the intended team with all scores and feedback.
- Existing assessment rubric wording remains unchanged if the reusable rubric is later updated.

## Assumptions and open decisions

Confirmed MVP decisions:

1. **Team access:** Each student has an account and an authenticated team results portal.
2. **Published corrections:** Instructors may edit published assessments directly; every correction is retained in append-only assessment history.
3. **Rubric lifecycle:** Rubric editing and multiple rubrics are included in the MVP. Each assessment retains its rubric snapshot.
4. **Assessment uniqueness:** One assessment is allowed per project/team pair.
5. **Published score completeness:** Publishing requires all 10 criteria to have scores.
6. **Exports and reports:** CSV/PDF exports and class-level summaries/charts are included as MVP requirements.
7. **Framework versions:** Laravel 12, the latest compatible Filament 4/5 release, PHP 8.3.36, Composer 2.11.2, Node.js 22.12.0, npm 10.9.0, and MySQL 8.4.3.
