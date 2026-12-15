<?php

namespace Tests\Feature;

use App\Mail\ActivityNotificationMail;
use App\Models\ContributorProfile;
use App\Models\Need;
use App\Models\NeedCategory;
use App\Models\Notification;
use App\Models\Pledge;
use App\Models\Region;
use App\Models\SchoolProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class EmailNotificationTest extends TestCase
{
    use DatabaseTransactions;

    public function test_creating_notification_automatically_sends_email_to_user()
    {
        Mail::fake();

        $user = User::factory()->create([
            'email' => 'relawan.test@sambungasa.id',
            'role' => 'contributor',
            'status' => 'active',
        ]);

        $notification = Notification::create([
            'user_id' => $user->id,
            'title' => 'Komitmen Bantuan Anda Disetujui',
            'message' => 'Pengajuan bantuan Anda telah disetujui administrator.',
            'type' => 'pledge_approved',
            'link' => '/contributor/pledges/1',
        ]);

        Mail::assertSent(ActivityNotificationMail::class, function (ActivityNotificationMail $mail) use ($user, $notification) {
            return $mail->hasTo($user->email)
                && $mail->notification->id === $notification->id;
        });
    }

    public function test_school_verification_and_pledge_approval_trigger_email_notifications()
    {
        Mail::fake();

        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $region = Region::where('is_3t', true)->first();
        $category = NeedCategory::first();

        $schoolUser = User::factory()->create([
            'email' => 'kepsek.papua@sambungasa.sch.id',
            'role' => 'school',
            'status' => 'active',
        ]);

        $school = SchoolProfile::create([
            'user_id' => $schoolUser->id,
            'school_name' => 'SDN 01 Ilaga',
            'region_id' => $region->id,
            'address' => 'Ilaga, Papua',
            'verification_status' => 'pending',
        ]);

        // 1. Admin verifies school -> email sent to school
        $this->actingAs($admin)->post("/admin/schools/{$school->id}/verify", [
            'notes' => 'Terverifikasi 3T.',
        ])->assertRedirect();

        Mail::assertSent(ActivityNotificationMail::class, function (ActivityNotificationMail $mail) use ($schoolUser) {
            return $mail->hasTo($schoolUser->email)
                && $mail->notification->type === 'school_verified';
        });

        // 2. Admin approves pledge -> emails sent to contributor & school
        $contributorUser = User::factory()->create([
            'email' => 'donatur.baik@sambungasa.id',
            'role' => 'contributor',
            'status' => 'active',
        ]);
        $contributor = ContributorProfile::create([
            'user_id' => $contributorUser->id,
            'contributor_type' => 'donor',
            'verification_status' => 'verified',
        ]);
        $need = Need::create([
            'school_profile_id' => $school->id,
            'need_category_id' => $category->id,
            'title' => 'Paket Buku Bacaan',
            'description' => 'Buku cerita bergambar untuk perpustakaan sekolah.',
            'assistance_type' => 'material',
            'priority' => 'tinggi',
            'quantity_required' => 10,
            'status' => 'published',
        ]);
        $pledge = Pledge::create([
            'need_id' => $need->id,
            'contributor_profile_id' => $contributor->id,
            'tracking_code' => 'SA-202612-MAIL',
            'quantity' => 5,
            'notes' => 'Pengiriman buku bacaan.',
            'status' => 'submitted',
        ]);

        $this->actingAs($admin)->post("/admin/pledges/{$pledge->id}/approve")->assertRedirect();

        Mail::assertSent(ActivityNotificationMail::class, function (ActivityNotificationMail $mail) use ($contributorUser) {
            return $mail->hasTo($contributorUser->email)
                && $mail->notification->type === 'pledge_approved';
        });
    }
}
