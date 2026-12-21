<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\BastDocument;
use App\Models\EvidenceFile;
use App\Models\Notification;
use App\Models\Pledge;
use App\Models\TrackingLog;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class BastGeneratorService
{
    /**
     * Generate (or regenerate) a formal BAST PDF document for a pledge and archive it in private storage.
     */
    public function generate(Pledge $pledge, User $admin, array $overrides = [], bool $notify = true): BastDocument
    {
        $pledge->loadMissing([
            'need.schoolProfile.regency',
            'need.schoolProfile.province',
            'need.category',
            'contributorProfile.user',
            'trackingLogs',
            'bastDocument',
        ]);

        $school = $pledge->need->schoolProfile;
        $contributor = $pledge->contributorProfile;

        $existing = $pledge->bastDocument;
        $bastNumber = $existing?->bast_number ?? sprintf('BAST/SA/%s/%s/%04d', now()->format('Y'), now()->format('m'), $pledge->id);

        $latestReceivedLog = $pledge->trackingLogs
            ->where('new_status', 'received')
            ->last();

        $handoverDate = $overrides['handover_date']
            ?? ($latestReceivedLog?->created_at?->toDateString() ?? ($pledge->completed_at?->toDateString() ?? now()->toDateString()));

        $defaultLocation = $school->school_name . ' — ' . ($school->district ? 'Distrik/Kec. ' . $school->district . ', ' : '') . ($school->regency?->name ?? 'Wilayah 3T');
        $handoverLocation = $overrides['handover_location'] ?? ($latestReceivedLog?->location ?: $defaultLocation);

        $donorRep = $contributor->pic_name ?: $contributor->user->name;
        $donorOrg = $contributor->organization_name;
        $schoolRep = $overrides['school_representative'] ?? ($school->principal_name ?: $school->user->name);
        $schoolRepRole = $overrides['school_representative_role'] ?? 'Kepala Sekolah / Perwakilan Sekolah';

        $itemSummary = $pledge->notes;
        $conditionNotes = $overrides['condition_notes']
            ?? ($latestReceivedLog?->notes ?: 'Bantuan telah diterima dalam keadaan lengkap, baik, dan sesuai komitmen penyaluran.');

        $verificationCode = $existing?->verification_code
            ?? strtoupper(substr(hash('sha256', $bastNumber . '|' . $pledge->tracking_code . '|' . $pledge->id . '|' . config('app.key')), 0, 16));

        $bast = BastDocument::updateOrCreate(
            ['pledge_id' => $pledge->id],
            [
                'bast_number' => $bastNumber,
                'handover_date' => $handoverDate,
                'handover_location' => $handoverLocation,
                'donor_representative' => $donorRep,
                'donor_organization' => $donorOrg,
                'school_representative' => $schoolRep,
                'school_representative_role' => $schoolRepRole,
                'item_summary' => $itemSummary,
                'condition_notes' => $conditionNotes,
                'verification_code' => $verificationCode,
                'generated_by' => $admin->id,
                'generated_at' => now(),
            ]
        );

        $bast->load('generator');

        $pdfBinary = $this->renderPdfBinary($bast, $pledge);
        $fileName = 'BAST_' . $pledge->tracking_code . '.pdf';
        $storagePath = 'private/evidence/' . $fileName;

        Storage::put($storagePath, $pdfBinary);
        $fileSize = strlen($pdfBinary);

        if ($bast->evidence_file_id && $bast->evidenceFile) {
            $bast->evidenceFile->update([
                'uploaded_by' => $admin->id,
                'file_path' => $storagePath,
                'original_name' => $fileName,
                'mime_type' => 'application/pdf',
                'file_size' => $fileSize,
                'evidence_type' => 'handover_bast',
                'caption' => "Dokumen BAST Resmi Otomatis ({$bast->bast_number})",
            ]);
            $evidence = $bast->evidenceFile;
        } else {
            $evidence = EvidenceFile::create([
                'pledge_id' => $pledge->id,
                'uploaded_by' => $admin->id,
                'file_path' => $storagePath,
                'original_name' => $fileName,
                'mime_type' => 'application/pdf',
                'file_size' => $fileSize,
                'evidence_type' => 'handover_bast',
                'caption' => "Dokumen BAST Resmi Otomatis ({$bast->bast_number})",
            ]);

            $bast->update(['evidence_file_id' => $evidence->id]);
        }

        TrackingLog::create([
            'pledge_id' => $pledge->id,
            'old_status' => $pledge->status,
            'new_status' => $pledge->status,
            'notes' => "Dokumen Berita Acara Serah Terima (BAST) resmi diterbitkan otomatis dengan nomor {$bast->bast_number} (Kode Verifikasi: {$bast->verification_code}).",
            'location' => $bast->handover_location,
            'created_by' => $admin->id,
            'created_at' => now(),
        ]);

        ActivityLog::create([
            'user_id' => $admin->id,
            'action' => 'generate_bast',
            'entity_type' => 'BastDocument',
            'entity_id' => $bast->id,
            'description' => "Admin menerbitkan dokumen BAST otomatis {$bast->bast_number} untuk komitmen {$pledge->tracking_code}.",
            'ip_address' => request()?->ip(),
        ]);

        if ($notify) {
            Notification::create([
                'user_id' => $contributor->user_id,
                'title' => 'Dokumen BAST Resmi Telah Terbit',
                'message' => "Dokumen Berita Acara Serah Terima (BAST) nomor {$bast->bast_number} untuk bantuan {$pledge->tracking_code} telah diterbitkan otomatis dan siap diunduh.",
                'type' => 'bast_generated',
                'link' => route('contributor.pledges.show', $pledge->id),
            ]);

            Notification::create([
                'user_id' => $school->user_id,
                'title' => 'Dokumen BAST Resmi Sekolah Telah Terbit',
                'message' => "Dokumen BAST resmi nomor {$bast->bast_number} untuk bantuan {$pledge->tracking_code} telah diterbitkan oleh administrator SambungAsa.",
                'type' => 'bast_generated',
                'link' => route('school.pledges.show', $pledge->id),
            ]);
        }

        return $bast;
    }

    public function renderPdfBinary(BastDocument $bast, ?Pledge $pledge = null): string
    {
        $pledge = $pledge ?? $bast->pledge()->with([
            'need.schoolProfile.regency',
            'need.schoolProfile.province',
            'need.category',
            'contributorProfile.user',
        ])->first();

        $pdf = Pdf::loadView('pdf.bast', [
            'bast' => $bast,
            'pledge' => $pledge,
        ])->setPaper('a4', 'portrait');

        return $pdf->output();
    }
}
