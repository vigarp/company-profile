<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Gallery;
use App\Models\Service;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $totalServices = Service::count();
        $totalArticles = Article::count();
        $totalGalleries = Gallery::count();
        $latestServices = Service::latest()->take(5)->get();

        return view('admin.home', compact(
            'totalServices',
            'totalArticles',
            'totalGalleries',
            'latestServices',
        ));
    }
}
