<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Faq;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class ContentManagementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::latest()->get();
        $faqs = Faq::orderBy('sort_order')->orderBy('id')->get();
        $testimonials = Testimonial::with('user')->latest()->get();

        return view('admin.content.index', compact('announcements', 'faqs', 'testimonials'));
    }

    public function storeAnnouncement(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string', 'min:10'],
        ]);

        Announcement::create([
            'created_by' => auth()->id(),
            'title' => $validated['title'],
            'content' => $validated['content'],
            'is_active' => true,
            'published_at' => now(),
        ]);

        return back()->with('success', 'Pengumuman baru berhasil diterbitkan.');
    }

    public function destroyAnnouncement(Announcement $announcement)
    {
        $announcement->delete();
        return back()->with('success', 'Pengumuman berhasil dihapus.');
    }

    public function storeFaq(Request $request)
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string', 'min:5'],
            'category' => ['required', 'string', 'max:80'],
        ]);

        Faq::create([
            'question' => $validated['question'],
            'answer' => $validated['answer'],
            'category' => $validated['category'],
            'is_active' => true,
        ]);

        return back()->with('success', 'FAQ baru berhasil ditambahkan.');
    }

    public function destroyFaq(Faq $faq)
    {
        $faq->delete();
        return back()->with('success', 'FAQ berhasil dihapus.');
    }

    public function destroyTestimonial(Testimonial $testimonial)
    {
        $testimonial->delete();
        return back()->with('success', 'Testimoni berhasil dihapus.');
    }
}
