<?php

namespace Tests\Feature;

use App\Models\Assessment;
use App\Models\AssessmentScore;
use App\Models\Course;
use App\Models\Project;
use App\Models\Rubric;
use App\Models\RubricCriterion;
use App\Models\Team;
use App\Models\TeamMember;
use App\Models\User;
use Database\Seeders\RubricSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RubricSystemTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeded_rubric_has_ten_criteria(): void
    {
        $this->seed(RubricSeeder::class);

        $rubric = Rubric::firstOrFail();

        $this->assertCount(10, $rubric->criteria);
    }

    public function test_team_member_only_sees_published_assessments_for_owned_team(): void
    {
        $this->seed(RubricSeeder::class);

        $student = User::factory()->create(['role' => 'student']);
        $course = Course::create(['code' => 'WEB101', 'name' => 'Web Application Development']);
        $project = Project::create(['course_id' => $course->id, 'title' => 'Student Portal']);
        $ownedTeam = Team::create(['course_id' => $course->id, 'name' => 'Team Alpha']);
        $otherTeam = Team::create(['course_id' => $course->id, 'name' => 'Team Beta']);
        TeamMember::create(['team_id' => $ownedTeam->id, 'user_id' => $student->id]);

        $rubric = Rubric::firstOrFail();
        $snapshot = $rubric->criteria->map(fn (RubricCriterion $criterion) => [
            'id' => $criterion->id,
            'position' => $criterion->position,
            'title' => $criterion->title,
        ])->all();

        $published = Assessment::create([
            'course_id' => $course->id,
            'project_id' => $project->id,
            'team_id' => $ownedTeam->id,
            'rubric_id' => $rubric->id,
            'instructor_id' => User::factory()->create(['role' => 'instructor'])->id,
            'status' => 'published',
            'rubric_snapshot' => $snapshot,
            'published_at' => now(),
        ]);
        foreach ($rubric->criteria as $criterion) {
            AssessmentScore::create([
                'assessment_id' => $published->id,
                'rubric_criterion_id' => $criterion->id,
                'score' => 5,
            ]);
        }

        $draft = Assessment::create([
            'course_id' => $course->id,
            'project_id' => $project->id,
            'team_id' => $otherTeam->id,
            'rubric_id' => $rubric->id,
            'instructor_id' => User::factory()->create(['role' => 'instructor'])->id,
            'status' => 'draft',
            'rubric_snapshot' => $snapshot,
        ]);

        $response = $this->actingAs($student)->get(route('results.index'));

        $response->assertOk();
        $response->assertSee('Student Portal');
        $response->assertSee('50 / 50');
        $response->assertDontSee($draft->team->name);
    }
}
