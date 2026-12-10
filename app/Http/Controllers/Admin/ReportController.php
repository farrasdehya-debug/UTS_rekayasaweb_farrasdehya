<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use App\Models\Photo;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->query('category');
        $categories = Photo::select('category')->distinct()->pluck('category');

        $photos = Photo::query()
            ->when($category && $category !== 'all', fn ($q) => $q->where('category', $category))
            ->latest()
            ->get();

        return view('admin.reports.index', compact('photos', 'categories', 'category'));
    }

    public function exportPdf(Request $request)
    {
        $category = $request->query('category');

        $photos = Photo::query()
            ->when($category && $category !== 'all', fn ($q) => $q->where('category', $category))
            ->latest()
            ->get();

        $company = CompanyProfile::first();

        $pdf = Pdf::loadView('admin.reports.pdf', [
            'photos' => $photos,
            'category' => $category,
            'company' => $company,
            'generatedAt' => now()->format('d M Y, H:i'),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-galeri-foto-lensa-alam.pdf');
    }
}
