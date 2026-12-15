<?php

namespace Tests\Feature;

use App\Models\Region;
use App\Models\SchoolProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class SchoolMapLocationTest extends TestCase
{
    use DatabaseTransactions;

    protected User $schoolUser;
    protected User $admin;
    protected SchoolProfile $schoolProfile;
    protected Region $province;
    protected Region $regency;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $this->province = Region::where('level', 'province')->first();
        $this->regency = Region::where('level', 'regency')->where('is_3t', true)->first();

        $this->schoolUser = User::factory()->create([
            'role' => 'school',
            'status' => 'active',
        ]);

        $this->schoolProfile = SchoolProfile::create([
            'user_id' => $this->schoolUser->id,
            'school_name' => 'SD Inpres Puncak Jaya',
            'npsn' => '60309911',
            'address' => 'Distrik Mulia',
            'province_id' => $this->province->id,
            'regency_id' => $this->regency->id,
            'verification_status' => 'verified',
        ]);
    }

    public function test_school_manager_can_save_coordinates_from_interactive_map()
    {
        $response = $this->actingAs($this->schoolUser)->put('/school/profile', [
            'school_name' => 'SD Inpres Puncak Jaya',
            'npsn' => '60309911',
            'address' => 'Distrik Mulia, Kab. Puncak Jaya',
            'province_id' => $this->province->id,
            'regency_id' => $this->regency->id,
            'district' => 'Mulia',
            'latitude' => '-3.7261234',
            'longitude' => '137.9712345',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->schoolProfile->refresh();
        $this->assertEquals('-3.7261234', $this->schoolProfile->latitude);
        $this->assertEquals('137.9712345', $this->schoolProfile->longitude);
    }

    public function test_saved_coordinates_are_displayed_on_school_profile_public_and_admin_views()
    {
        $this->schoolProfile->update([
            'latitude' => -3.7261234,
            'longitude' => 137.9712345,
        ]);

        $editPage = $this->actingAs($this->schoolUser)->get('/school/profile');
        $editPage->assertStatus(200);
        $editPage->assertSee('-3.7261234');
        $editPage->assertSee('137.9712345');

        $publicPage = $this->get("/schools/{$this->schoolProfile->id}");
        $publicPage->assertStatus(200);
        $publicPage->assertSee('-3.7261234');
        $publicPage->assertSee('137.9712345');

        $adminPage = $this->actingAs($this->admin)->get("/admin/schools/{$this->schoolProfile->id}");
        $adminPage->assertStatus(200);
        $adminPage->assertSee('-3.7261234');
        $adminPage->assertSee('137.9712345');
    }
}
