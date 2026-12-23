<?php

namespace App\Http\Controllers;

use App\Models\ImpactReport;
use App\Models\Need;
use App\Models\NeedBookmark;
use App\Models\NeedDiscussion;
use App\Models\NeedPhoto;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CommunityController extends Controller
{
    // F-32: Diskusi / Tanya Jawab pada Kebutuhan
    public function storeDiscussion(Request $request, Need $need)
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'min:3', 'max:1000'],
            'parent_id' => ['nullable', 'exists:need_discussions,id'],
        ]);

        NeedDiscussion::create([
            'need_id' => $need->id,
            'user_id' => auth()->id(),
            'parent_id' => $validated['parent_id'] ?? null,
            'message' => $validated['message'],
        ]);

        return back()->with('success', 'Komentar diskusi berhasil ditambahkan.');
    }

    public function destroyDiscussion(NeedDiscussion $discussion)
    {
        if ($discussion->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $discussion->delete();
        return back()->with('success', 'Komentar diskusi berhasil dihapus.');
    }

    // F-33: Bookmark / Pantau Kebutuhan
    public function bookmarks()
    {
        $bookmarks = NeedBookmark::with(['need.schoolProfile.regency', 'need.category'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(12);

        return view('contributor.bookmarks', compact('bookmarks'));
    }

    public function toggleBookmark(Need $need)
    {
        $existing = NeedBookmark::where('user_id', auth()->id())
            ->where('need_id', $need->id)
            ->first();

        if ($existing) {
            $existing->delete();
            return back()->with('success', 'Kebutuhan dihapus dari daftar pantau (bookmark).');
        }

        NeedBookmark::create([
            'user_id' => auth()->id(),
            'need_id' => $need->id,
            'notify_updates' => true,
        ]);

        return back()->with('success', 'Kebutuhan ditambahkan ke daftar pantau (bookmark).');
    }

    // F-31: Testimoni
    public function storeTestimonial(Request $request)
    {
        $validated = $request->validate([
            'content' => ['required', 'string', 'min:10', 'max:600'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        Testimonial::create([
            'user_id' => auth()->id(),
            'content' => $validated['content'],
            'rating' => $validated['rating'],
            'is_approved' => true,
        ]);

        return back()->with('success', 'Terima kasih! Testimoni Anda berhasil dipublikasikan.');
    }

    // F-30: Galeri Foto Kebutuhan (Sekolah)
    public function storeNeedPhoto(Request $request, Need $need)
    {
        $school = auth()->user()->schoolProfile;
        if (!$school || $need->school_profile_id !== $school->id) {
            abort(403);
        }

        $validated = $request->validate([
            'photo' => ['required', 'image', 'mimes:jpeg,png,jpg', 'max:5120'],
            'caption' => ['nullable', 'string', 'max:255'],
        ]);

        $path = $request->file('photo')->store('public/need-photos');

        NeedPhoto::create([
            'need_id' => $need->id,
            'uploaded_by' => auth()->id(),
            'file_path' => str_replace('public/', 'storage/', $path),
            'caption' => $validated['caption'] ?? null,
        ]);

        return back()->with('success', 'Foto kondisi sekolah berhasil ditambahkan ke galeri kebutuhan.');
    }

    public function destroyNeedPhoto(NeedPhoto $photo)
    {
        $school = auth()->user()->schoolProfile;
        if ((!$school || $photo->need->school_profile_id !== $school->id) && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $storagePath = str_replace('storage/', 'public/', $photo->file_path);
        if (Storage::exists($storagePath)) {
            Storage::delete($storagePath);
        }
        $photo->delete();

        return back()->with('success', 'Foto galeri berhasil dihapus.');
    }

    // F-29: Laporan Dampak / Dokumentasi Kegiatan
    public function impactReports()
    {
        $reports = ImpactReport::with(['user', 'pledge'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('community.impact-reports', compact('reports'));
    }

    public function storeImpactReport(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'summary' => ['required', 'string', 'min:15'],
            'participants_count' => ['nullable', 'integer', 'min:0'],
            'activity_date' => ['nullable', 'date'],
        ]);

        ImpactReport::create([
            'user_id' => auth()->id(),
            'title' => $validated['title'],
            'summary' => $validated['summary'],
            'participants_count' => $validated['participants_count'] ?? 0,
            'activity_date' => $validated['activity_date'] ?? now()->toDateString(),
        ]);

        return back()->with('success', 'Laporan dampak kegiatan berhasil disimpan.');
    }
}
