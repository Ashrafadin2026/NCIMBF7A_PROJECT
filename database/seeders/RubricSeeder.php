<?php

namespace Database\Seeders;

use App\Models\Rubric;
use Illuminate\Database\Seeder;

class RubricSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rubric = Rubric::firstOrCreate(['name' => 'Web Application Development Rubric']);
        $criteria = [
            ['Backend Architecture (Laravel MVC)','Flawless MVC separation. Controllers are slim and routes are well-organized with proper middleware.','Good MVC structure, but minor business logic leakage into routes or views.','Basic MVC structure. Heavy controllers or inconsistent use of middleware.','Spaghetti code. Logic heavily mixed in routes/views. Poor routing.'],
            ['Database Design (MySQL & ORM)','Excellent 3NF normalization. Seamless use of Eloquent ORM, relationships, and migrations.','Mostly normalized. Good use of ORM, but lacks some foreign key constraints or indices.','Redundant data structures. Occasional fallback to raw SQL where ORM should be used.','Poorly designed database. Missing relationships, no migrations used.'],
            ['Frontend Framework Integration','Seamless integration of a frontend framework (Vue/React) or robust Blade/component ecosystem.','Functional integration of frontend tools, but code organization lacks polish.','Heavy reliance on unmodified standard templates. Limited custom frontend logic.','No distinct frontend framework used. Extremely poor component structure.'],
            ['UI/UX & Responsiveness','Highly responsive, accessible, and intuitive UI. Professional visual design across all devices.','UI is responsive but lacks visual polish. Minor usability or navigation issues.','Functional but not fully responsive. Usability is clunky or unintuitive on mobile.','Broken UI elements. Extremely poor user experience and navigation.'],
            ['Core CRUD Operations','Complete, bug-free CRUD. Robust server-side and client-side form validation with CSRF protection.','CRUD works well. Basic validation present, but UX on error handling could be better.','Missing some CRUD features (e.g., Delete is bugged). Weak validation.','CRUD is fundamentally broken. Major data integrity or security issues.'],
            ['Search & Filtering','Complex, multi-parameter search using advanced Eloquent features (e.g., local scopes, dynamic queries).','Functional search/filter, but limited to single parameters or basic LIKE queries.','Rudimentary search implementation. Buggy when combining filters.','No search or filter capabilities implemented.'],
            ['Data Reporting','Dynamic, relevant reports providing strong business value. Neatly formatted and exportable (PDF/CSV).','Reports generated correctly but lack deep analytical value or export options.','Basic tabular reports only. Hardcoded parameters or minimal data aggregation.','No reporting feature, or reports fail to pull correct data.'],
            ['Data Visualization (Charts)','Beautiful, interactive charts (Chart.js/ApexCharts) fetching dynamic, aggregated data via API.','Charts display accurately but are static or lack interactive tooltips.','Simple, rudimentary charts. Minimal aggregation mapping.','Charts are missing, hardcoded, or broken.'],
            ['Self-Exploration & Innovation','Exceptional independent learning. Integrates advanced features (e.g., APIs, WebSockets, 2FA).','Good effort to include one self-explored feature, implemented correctly with minor flaws.','Attempted to include an external library, but execution is buggy or incomplete.','No independent exploration. Strictly adhered to basic lecture materials.'],
            ['Engineering Practices (Git & Docs)','Excellent Git workflow (branching, PRs), equal teamwork. Professional README and ERD provided.','Good use of Git. Basic setup instructions and ERD included in documentation.','Minimal Git usage. Missing crucial diagrams (ERD) or setup instructions are unclear.','No version control used (zip upload). No documentation. Unequal team contribution.'],
        ];
        foreach ($criteria as $index => [$title, $excellent, $good, $satisfactory, $poor]) {
            $rubric->criteria()->updateOrCreate(
                ['position' => $index + 1],
                ['title' => $title, 'excellent' => $excellent, 'good' => $good, 'satisfactory' => $satisfactory, 'poor' => $poor, 'zero_guidance' => 'No evidence or not attempted.']
            );
        }
    }
}
