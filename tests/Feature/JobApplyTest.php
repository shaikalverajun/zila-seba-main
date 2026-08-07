<?php

namespace Tests\Feature;

use App\Mail\JobApplicationReceivedMail;
use App\Models\District;
use App\Models\Division;
use App\Models\JobCategory;
use App\Models\JobPost;
use App\Models\JobApplication;
use App\Models\Upazila;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class JobApplyTest extends TestCase
{
    use RefreshDatabase;

    protected $employer;
    protected $applicant;
    protected $category;
    protected $division;
    protected $district;
    protected $upazila;
    protected $job;

    protected function setUp(): void
    {
        parent::setUp();

        $this->employer = User::factory()->create([
            'email' => 'employer@admin.com',
            'user_type' => 'merchant',
            'phone' => '1234567890',
        ]);

        $this->applicant = User::factory()->create([
            'email' => 'applicant@gmail.com',
            'user_type' => 'user',
            'phone' => '0987654321',
        ]);

        $this->category = JobCategory::create([
            'name' => 'IT & Software',
            'bn_name' => 'আইটি',
            'slug' => 'it-software',
        ]);

        $this->division = Division::create(['name' => 'Dhaka', 'bn_name' => 'ঢাকা']);
        $this->district = District::create(['division_id' => $this->division->id, 'name' => 'Dhaka', 'bn_name' => 'ঢাকা']);
        $this->upazila = Upazila::create(['district_id' => $this->district->id, 'name' => 'Mirpur', 'bn_name' => 'মিরপুর']);

        $this->job = JobPost::create([
            'user_id' => $this->employer->id,
            'job_category_id' => $this->category->id,
            'division_id' => $this->division->id,
            'district_id' => $this->district->id,
            'upazila_id' => $this->upazila->id,
            'title' => 'Laravel Developer',
            'slug' => 'laravel-developer',
            'company_name' => 'Tech Corp',
            'description' => 'We are looking for a Laravel developer.',
            'employment_status' => 'Full-time',
            'application_deadline' => now()->addDays(10),
            'contact_email' => 'employer@admin.com',
            'contact_phone' => '1234567890',
            'vacancy_count' => 2,
            'skills_required' => 'Laravel, Vue',
            'working_hours' => '9 AM - 5 PM',
            'office_address' => 'Mirpur, Dhaka',
            'map_location' => '<iframe></iframe>',
            'status' => 'approved',
        ]);
    }

    public function test_apply_now_button_renders_when_user_has_not_applied(): void
    {
        $this->actingAs($this->applicant);

        $response = $this->get(route('jobs.show', $this->job->slug));

        $response->assertStatus(200);
        $response->assertSee('Apply Now');
        $response->assertDontSee('Already Applied');
    }

    public function test_already_applied_button_renders_when_user_has_applied(): void
    {
        $this->actingAs($this->applicant);

        JobApplication::create([
            'job_post_id' => $this->job->id,
            'user_id' => $this->applicant->id,
            'email' => $this->applicant->email,
            'phone' => '01700000000',
            'cv_path' => 'job_applications/cvs/test.pdf',
            'status' => 'pending',
        ]);

        $response = $this->get(route('jobs.show', $this->job->slug));

        $response->assertStatus(200);
        $response->assertSee('Already Applied');
        $response->assertDontSee('Apply Now');
    }

    public function test_user_cannot_apply_multiple_times(): void
    {
        $this->actingAs($this->applicant);

        JobApplication::create([
            'job_post_id' => $this->job->id,
            'user_id' => $this->applicant->id,
            'email' => $this->applicant->email,
            'phone' => '01700000000',
            'cv_path' => 'job_applications/cvs/test.pdf',
            'status' => 'pending',
        ]);

        $response = $this->get(route('jobs.apply', $this->job->id));
        $response->assertRedirect(route('jobs.show', $this->job->slug));
        $response->assertSessionHas('error', 'You have already applied for this position.');

        Storage::fake('public');
        $cv = UploadedFile::fake()->create('cv.pdf', 100);

        $responseStore = $this->post(route('jobs.apply.store', $this->job->id), [
            'email' => 'applicant@gmail.com',
            'phone' => '01700000000',
            'cv' => $cv,
            'terms' => 'on',
        ]);

        $responseStore->assertRedirect(route('jobs.show', $this->job->slug));
        $responseStore->assertSessionHas('error', 'You have already applied for this position.');

        $this->assertEquals(1, JobApplication::count());
    }

    public function test_job_owner_notified_on_new_application(): void
    {
        Mail::fake();
        Storage::fake('public');

        $this->actingAs($this->applicant);
        $cv = UploadedFile::fake()->create('cv.pdf', 100);

        $response = $this->post(route('jobs.apply.store', $this->job->id), [
            'email' => 'applicant@gmail.com',
            'phone' => '01700000000',
            'cv' => $cv,
            'terms' => 'on',
        ]);

        $response->assertRedirect(route('jobs.apply.success', $this->job));
        $response->assertSessionHas('success');

        $this->assertEquals(1, JobApplication::count());

        Mail::assertQueued(JobApplicationReceivedMail::class, function ($mail) {
            return $mail->hasTo($this->employer->email) &&
                   $mail->application->job_post_id === $this->job->id;
        });
    }

    public function test_owner_can_access_applications_list(): void
    {
        $application = JobApplication::create([
            'job_post_id' => $this->job->id,
            'user_id' => $this->applicant->id,
            'email' => $this->applicant->email,
            'phone' => '01700000000',
            'cv_path' => 'job_applications/cvs/test.pdf',
            'status' => 'pending',
        ]);

        // Non-owner gets 403
        $this->actingAs($this->applicant);
        $response = $this->get(route('jobs.applications', $this->job->id));
        $response->assertStatus(403);

        // Owner gets 200
        $this->actingAs($this->employer);
        $responseOwner = $this->get(route('jobs.applications', $this->job->id));
        $responseOwner->assertStatus(200);
        $responseOwner->assertSee($this->applicant->name);
        $responseOwner->assertSee($application->email);
    }

    public function test_owner_can_update_application_status(): void
    {
        $application = JobApplication::create([
            'job_post_id' => $this->job->id,
            'user_id' => $this->applicant->id,
            'email' => $this->applicant->email,
            'phone' => '01700000000',
            'cv_path' => 'job_applications/cvs/test.pdf',
            'status' => 'pending',
        ]);

        // Non-owner gets 403
        $this->actingAs($this->applicant);
        $response = $this->patch(route('jobs.applications.update-status', $application->id), [
            'status' => 'reviewed',
        ]);
        $response->assertStatus(403);

        // Owner can update
        $this->actingAs($this->employer);
        $responseOwner = $this->patch(route('jobs.applications.update-status', $application->id), [
            'status' => 'accepted',
        ]);
        $responseOwner->assertRedirect();
        
        $this->assertEquals('accepted', $application->fresh()->status);
    }

    public function test_employer_can_access_job_requests_dashboard(): void
    {
        $application = JobApplication::create([
            'job_post_id' => $this->job->id,
            'user_id' => $this->applicant->id,
            'email' => $this->applicant->email,
            'phone' => '01700000000',
            'cv_path' => 'job_applications/cvs/test.pdf',
            'status' => 'pending',
        ]);

        // Employer gets 200 and sees the candidate name
        $this->actingAs($this->employer);
        $response = $this->get(route('dashboard.job-requests'));
        $response->assertStatus(200);
        $response->assertSee($this->applicant->name);

        // A normal user (applicant) can access the page and gets 200
        $this->actingAs($this->applicant);
        $responseUser = $this->get(route('dashboard.job-requests'));
        $responseUser->assertStatus(200);
    }

    public function test_job_requests_dashboard_search_and_filters(): void
    {
        $app1 = JobApplication::create([
            'job_post_id' => $this->job->id,
            'user_id' => $this->applicant->id,
            'email' => 'app1@example.com',
            'phone' => '01711111111',
            'cv_path' => 'job_applications/cvs/test1.pdf',
            'status' => 'pending',
        ]);

        $otherApplicant = User::factory()->create([
            'email' => 'otherapp@gmail.com',
            'user_type' => 'user',
            'phone' => '01988888888',
        ]);

        $app2 = JobApplication::create([
            'job_post_id' => $this->job->id,
            'user_id' => $otherApplicant->id,
            'email' => 'app2@example.com',
            'phone' => '01722222222',
            'cv_path' => 'job_applications/cvs/test2.pdf',
            'status' => 'accepted',
        ]);

        $this->actingAs($this->employer);

        // Filter by status=accepted
        $response = $this->get(route('dashboard.job-requests', ['status' => 'accepted']));
        $response->assertStatus(200);
        $response->assertSee('app2@example.com');
        $response->assertDontSee('app1@example.com');

        // Search by candidate name keyword
        $responseSearch = $this->get(route('dashboard.job-requests', ['search' => $otherApplicant->name]));
        $responseSearch->assertStatus(200);
        $responseSearch->assertSee('app2@example.com');
        $responseSearch->assertDontSee('app1@example.com');
    }

    public function test_employer_cannot_see_other_employers_applications(): void
    {
        $otherEmployer = User::factory()->create([
            'email' => 'other_employer@admin.com',
            'user_type' => 'merchant',
            'phone' => '1122334455',
        ]);

        $application = JobApplication::create([
            'job_post_id' => $this->job->id,
            'user_id' => $this->applicant->id,
            'email' => 'target_applicant@example.com',
            'phone' => '01700000000',
            'cv_path' => 'job_applications/cvs/test.pdf',
            'status' => 'pending',
        ]);

        // Second employer cannot see application belonging to first employer
        $this->actingAs($otherEmployer);
        $response = $this->get(route('dashboard.job-requests'));
        $response->assertStatus(200);
        $response->assertDontSee('target_applicant@example.com');
    }
}
