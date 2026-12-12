<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Contracts\View\View;

class ServiceController extends Controller
{
    /**
     * Display a listing of services with pagination.
     */
    public function index(): View
    {
        $services = Service::query()
            ->where('is_active', true)
            ->orderBy('id', 'asc')
            ->paginate(6);

        return view('page.service', [
            'services' => $services,
        ]);
    }

    /**
     * Display the specified service detail.
     */
    public function show(string $slug): View
    {
        $service = Service::where('slug', $slug)->where('is_active', true)->firstOrFail();

        return view('page.service-detail', compact('service'));
    }
}
