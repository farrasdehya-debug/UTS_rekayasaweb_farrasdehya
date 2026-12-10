<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Photo;
use App\Models\Service;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'photos' => Photo::count(),
            'articles' => Article::count(),
            'services' => Service::count(),
            'profiles' => CompanyProfile::count(),
        ];

        $recentPhotos = Photo::latest()->take(5)->get();
        $recentArticles = Article::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentPhotos', 'recentArticles'));
    }
}
