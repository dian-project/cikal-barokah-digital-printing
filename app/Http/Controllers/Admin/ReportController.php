<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Service;
use App\Models\Product;
use App\Models\Gallery;
use App\Models\CompanyProfile;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index()
    {
        return view('admin.reports.index');
    }

    public function pdf($type = 'semua')
    {
        // Memastikan jenis laporan valid
        if (!in_array($type, [
            'artikel',
            'layanan',
            'produk',
            'galeri',
            'semua'
        ])) {
            abort(404);
        }

        // Data awal
        $articles = collect();
        $services = collect();
        $products = collect();
        $galleries = collect();

        // Mengambil data sesuai pilihan laporan
        if ($type == 'artikel' || $type == 'semua') {
            $articles = Article::latest()->get();
        }

        if ($type == 'layanan' || $type == 'semua') {
            $services = Service::latest()->get();
        }

        if ($type == 'produk' || $type == 'semua') {
            $products = Product::latest()->get();
        }

        if ($type == 'galeri' || $type == 'semua') {
            $galleries = Gallery::latest()->get();
        }

        $profile = CompanyProfile::first();

        $titles = [
            'artikel' => 'LAPORAN ARTIKEL & BERITA',
            'layanan' => 'LAPORAN LAYANAN',
            'produk' => 'LAPORAN PRODUK',
            'galeri' => 'LAPORAN GALERI',
            'semua' => 'LAPORAN SELURUH DATA USAHA',
        ];

        $title = $titles[$type];

        $pdf = Pdf::loadView('admin.reports.pdf', compact(
            'articles',
            'services',
            'products',
            'galleries',
            'profile',
            'type',
            'title'
        ));

        $pdf->setPaper('a4', 'landscape');

        return $pdf->download('laporan-cikal-barokah-' . $type . '.pdf');
    }
}
