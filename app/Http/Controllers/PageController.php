<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Service;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Display the home page with featured services and company highlights.
     */
    public function home(): View
    {
        $featuredServices = Service::query()
            ->where('is_active', true)
            ->limit(6)
            ->get();

        return view('page.home', [
            'featuredServices' => $featuredServices,
        ]);
    }

    /**
     * Display the about us page.
     */
    public function about(): View
    {
        $profile = CompanyProfile::current();

        return view('page.about', compact('profile'));
    }

    /**
     * Display the public gallery page.
     */
    public function gallery(): View
    {
        $galleries = Gallery::latest()->get();

        return view('page.gallery', compact('galleries'));
    }

    /**
     * Display the contact us page.
     */
    public function contact(): View
    {
        return view('page.contact');
    }

    /**
     * Handle incoming contact form submissions.
     */
    public function sendContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:150',
            'message' => 'required|string|max:2000',
        ]);

        return back()->with('success', 'Terima kasih, pesan Anda telah berhasil dikirim! Tim konsultan kami akan segera menghubungi Anda.');
    }
}
