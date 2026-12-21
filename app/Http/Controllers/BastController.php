<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Pledge;
use App\Services\BastGeneratorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BastController extends Controller
{
    public function generate(Request $request, Pledge $pledge, BastGeneratorService $bastService)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Hanya administrator yang dapat menerbitkan dokumen BAST resmi.');
        }

        if (in_array($pledge->status, ['submitted', 'rejected', 'cancelled'])) {
            return back()->with('error', 'Dokumen BAST hanya dapat dibuat untuk komitmen bantuan yang telah disetujui atau disalurkan.');
        }

        $validated = $request->validate([
            'handover_date' => ['nullable', 'date'],
            'handover_location' => ['nullable', 'string', 'max:255'],
            'school_representative' => ['nullable', 'string', 'max:255'],
            'school_representative_role' => ['nullable', 'string', 'max:120'],
            'condition_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $overrides = array_filter($validated, fn ($v) => !is_null($v) && $v !== '');

        $bast = $bastService->generate($pledge, auth()->user(), $overrides, true);

        return back()->with('success', "Dokumen BAST resmi {$bast->bast_number} berhasil dibuat otomatis dan diarsipkan.");
    }

    /**
     * Download or stream the official BAST PDF document for authorized parties.
     */
    public function download(Pledge $pledge, BastGeneratorService $bastService)
    {
        $this->authorizeAccess($pledge);

        $bast = $pledge->bastDocument;
        if (!$bast) {
            abort(404, 'Dokumen BAST untuk komitmen bantuan ini belum diterbitkan.');
        }

        $bast->load(['generator', 'evidenceFile']);

        $fileName = 'BAST_' . $pledge->tracking_code . '.pdf';
        $pdfContent = null;

        if ($bast->evidenceFile && Storage::exists($bast->evidenceFile->file_path)) {
            $pdfContent = Storage::get($bast->evidenceFile->file_path);
        } else {
            $pdfContent = $bastService->renderPdfBinary($bast, $pledge);
        }

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'download_bast',
            'entity_type' => 'BastDocument',
            'entity_id' => $bast->id,
            'description' => "Pengguna " . auth()->user()->name . " mengunduh dokumen BAST {$bast->bast_number}.",
            'ip_address' => request()->ip(),
        ]);

        return response($pdfContent, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $fileName . '"',
        ]);
    }

    public function preview(Pledge $pledge)
    {
        $this->authorizeAccess($pledge);

        $bast = $pledge->bastDocument;
        if (!$bast) {
            abort(404, 'Dokumen BAST untuk komitmen bantuan ini belum diterbitkan.');
        }

        $pledge->load([
            'need.schoolProfile.regency',
            'need.schoolProfile.province',
            'need.category',
            'contributorProfile.user',
        ]);
        $bast->load('generator');

        return view('bast.preview', compact('bast', 'pledge'));
    }

    private function authorizeAccess(Pledge $pledge): void
    {
        $user = auth()->user();

        $isAdmin = $user->isAdmin();
        $isContributor = $user->isContributor() && $pledge->contributor_profile_id === $user->contributorProfile?->id;
        $isSchool = $user->isSchool() && $pledge->need->school_profile_id === $user->schoolProfile?->id;

        if (!$isAdmin && !$isContributor && !$isSchool) {
            abort(403, 'Anda tidak memiliki izin mengakses dokumen BAST ini.');
        }
    }
}
