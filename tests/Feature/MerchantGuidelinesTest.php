<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\MerchantGuideline;
use App\Models\MerchantGuidelineVersion;
use App\Models\MerchantGuidelineAcceptance;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MerchantGuidelinesTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed basic geographic details to avoid database issues
        $this->user = User::factory()->create([
            'user_type' => 'customer',
            'phone' => '01712345678',
        ]);
        
        // Seed some sample guidelines
        MerchantGuideline::create([
            'title' => 'Merchant Eligibility',
            'icon' => 'user',
            'content' => 'Sample content here',
            'sort_order' => 1,
            'is_active' => true,
        ]);
    }

    public function test_guests_are_redirected_to_login()
    {
        $response = $this->get(route('merchant.guidelines'));
        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_users_without_acceptance_are_redirected_from_apply_to_guidelines()
    {
        $latest = MerchantGuidelineVersion::create([
            'version' => 1,
            'changelog' => 'Initial version',
            'guidelines_snapshot' => [['title' => 'Eligible', 'content' => 'Text', 'icon' => 'user', 'sort_order' => 1]],
            'require_reacceptance' => false,
        ]);

        $response = $this->actingAs($this->user)->get(route('merchant.apply'));
        $response->assertRedirect(route('merchant.guidelines'));
    }

    public function test_user_can_view_merchant_guidelines_page()
    {
        $latest = MerchantGuidelineVersion::create([
            'version' => 1,
            'changelog' => 'Initial version',
            'guidelines_snapshot' => [['title' => 'Eligible', 'content' => 'Text', 'icon' => 'user', 'sort_order' => 1]],
            'require_reacceptance' => false,
        ]);

        $response = $this->actingAs($this->user)->get(route('merchant.guidelines'));
        $response->assertStatus(200);
        $response->assertSee('Merchant Guidelines & Terms');
        $response->assertSee('Eligible');
    }

    public function test_user_can_accept_guidelines_and_proceed_to_apply()
    {
        $latest = MerchantGuidelineVersion::create([
            'version' => 1,
            'changelog' => 'Initial version',
            'guidelines_snapshot' => [['title' => 'Eligible', 'content' => 'Text', 'icon' => 'user', 'sort_order' => 1]],
            'require_reacceptance' => false,
        ]);

        $response = $this->actingAs($this->user)->post(route('merchant.guidelines.accept'), [
            'agree' => '1',
        ]);

        $response->assertRedirect(route('merchant.apply'));

        $this->assertDatabaseHas('merchant_guideline_acceptances', [
            'user_id' => $this->user->id,
            'version' => 1,
            'status' => 'accepted',
        ]);

        // Accessing apply route should now load successfully (returning 200 view)
        $applyResponse = $this->actingAs($this->user)->get(route('merchant.apply'));
        $applyResponse->assertStatus(200);
    }

    public function test_user_is_redirected_if_new_version_requires_reacceptance()
    {
        // Accept version 1
        MerchantGuidelineVersion::create([
            'version' => 1,
            'changelog' => 'v1',
            'guidelines_snapshot' => [],
            'require_reacceptance' => false,
        ]);

        MerchantGuidelineAcceptance::create([
            'user_id' => $this->user->id,
            'version' => 1,
            'status' => 'accepted',
            'accepted_date' => now()->toDateString(),
            'accepted_time' => now()->toTimeString(),
        ]);

        // Ensure user can access apply
        $response = $this->actingAs($this->user)->get(route('merchant.apply'));
        $response->assertStatus(200);

        // Publish version 2 with reacceptance required
        MerchantGuidelineVersion::create([
            'version' => 2,
            'changelog' => 'v2 updates',
            'guidelines_snapshot' => [],
            'require_reacceptance' => true,
        ]);

        // Attempting to access apply route should now redirect to guidelines again
        $responsev2 = $this->actingAs($this->user)->get(route('merchant.apply'));
        $responsev2->assertRedirect(route('merchant.guidelines'));
    }
}
