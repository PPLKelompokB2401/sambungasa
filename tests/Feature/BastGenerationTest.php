<?php

namespace Tests\Feature;

use App\Mail\ActivityNotificationMail;
use App\Models\BastDocument;
use App\Models\ContributorProfile;
use App\Models\Need;
use App\Models\NeedCategory;
use App\Models\Pledge;
use App\Models\Region;
use App\Models\SchoolProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BastGenerationTest extends TestCase
{
    use DatabaseTransactions;

    protected User $admin;
    protected User $schoolUser;
    protected User $contributorUser;
    protected User $otherUser;
    protected Pledge $pledge;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        Mail::fake();

        $this->admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $this->otherUser = User::factory()->create(['role' => 'contributor', 'status' => 'active']);
        ContributorProfile::create(['user_id' => $this->otherUser->id, 'contributor_type' => 'donor']);

        $region = Region::where('is_3t', true)->first();
        $category = NeedCategory::first();

        $this->schoolUser = User::factory()->create(['role' => 'school', 'status' => 'active']);
        $school = SchoolProfile::create([
            'user_id' => $this->schoolUser->id,
            'school_name' => 'SDN Pulau Miangas',
            'npsn' => '40103981',
            'principal_name' => 'Maria Pontoh, S.Pd.',
            'region_id' => $region->id,
            'address' => 'Desa Miangas',
            'latitude' => 5.5562100,
            'longitude' => 126.5824100,
            'verification_status' => 'verified',
        ]);

        $this->contributorUser = User::factory()->create(['role' => 'contributor', 'status' => 'active']);
        $contributor = ContributorProfile::create([
            'user_id' => $this->contributorUser->id,
            'contributor_type' => 'organization',
            'organization_name' => 'Yayasan Pelita Bangsa',
            'verification_status' => 'verified',
        ]);

        $need = Need::create([
            'school_profile_id' => $school->id,
            'need_category_id' => $category->id,
            'title' => 'Laptop ANBK Sekolah',
            'description' => 'Perangkat laptop untuk asesmen nasional siswa.',
            'assistance_type' => 'material',
            'priority' => 'mendesak',
            'quantity_required' => 3,
            'status' => 'published',
        ]);

        $this->pledge = Pledge::create([
            'need_id' => $need->id,
            'contributor_profile_id' => $contributor->id,
            'tracking_code' => 'SA-202612-BAST',
            'quantity' => 3,
            'notes' => '3 unit laptop baru lengkap dengan tas.',
            'status' => 'received',
        ]);
    }

    public function test_admin_can_generate_official_bast_pdf_automatically()
    {
        $response = $this->actingAs($this->admin)->post("/admin/pledges/{$this->pledge->id}/bast/generate", [
            'school_representative' => 'Maria Pontoh, S.Pd.',
            'condition_notes' => '3 unit laptop diterima baik dan berfungsi normal.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $bast = BastDocument::where('pledge_id', $this->pledge->id)->first();
        $this->assertNotNull($bast);
        $this->assertStringStartsWith('BAST/SA/', $bast->bast_number);
        $this->assertNotNull($bast->evidence_file_id);

        Storage::disk('local')->assertExists($bast->evidenceFile->file_path);

        // Notifications + emails sent to contributor and school
        Mail::assertSent(ActivityNotificationMail::class, fn ($m) => $m->hasTo($this->contributorUser->email));
        Mail::assertSent(ActivityNotificationMail::class, fn ($m) => $m->hasTo($this->schoolUser->email));
    }

    public function test_authorized_users_can_download_and_preview_bast_while_unauthorized_are_blocked()
    {
        $this->actingAs($this->admin)->post("/admin/pledges/{$this->pledge->id}/bast/generate")->assertRedirect();

        $downloadAdmin = $this->actingAs($this->admin)->get("/pledges/{$this->pledge->id}/bast/download");
        $downloadAdmin->assertStatus(200);
        $downloadAdmin->assertHeader('content-type', 'application/pdf');

        $downloadSchool = $this->actingAs($this->schoolUser)->get("/pledges/{$this->pledge->id}/bast/download");
        $downloadSchool->assertStatus(200);

        $previewContributor = $this->actingAs($this->contributorUser)->get("/pledges/{$this->pledge->id}/bast/preview");
        $previewContributor->assertStatus(200);

        $unauthorized = $this->actingAs($this->otherUser)->get("/pledges/{$this->pledge->id}/bast/download");
        $unauthorized->assertStatus(403);
    }

    public function test_marking_pledge_completed_automatically_generates_bast()
    {
        $this->actingAs($this->admin)->post("/admin/pledges/{$this->pledge->id}/status", [
            'status' => 'completed',
            'notes' => 'Serah terima selesai diverifikasi.',
        ])->assertRedirect();

        $this->assertDatabaseHas('bast_documents', [
            'pledge_id' => $this->pledge->id,
        ]);
    }
}
