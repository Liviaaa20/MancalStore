<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Portfolio;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Testimonial;

class PublicController extends Controller
{
    public function index()
    {
        $services = Service::where('is_active', true)
            ->orderBy('order_number')
            ->get();

        $portfolios = Portfolio::where('is_active', true)
            ->latest()
            ->take(6)
            ->get();

        $testimonials = Testimonial::where('is_active', true)
            ->latest()
            ->take(5)
            ->get();

        $articles = Article::where('is_published', true)
            ->latest('published_at')
            ->take(3)
            ->get();

        $companyName = Setting::get('company_name', 'Mancal Store');
        $companyDescription = Setting::get('company_description', 'Usaha bordir dan konveksi terpercaya');
        $companyPhone = Setting::get('company_phone', '');
        $companyEmail = Setting::get('company_email', '');
        $companyAddress = Setting::get('company_address', '');

        return view('public.home', [
            'services' => $services,
            'portfolios' => $portfolios,
            'testimonials' => $testimonials,
            'articles' => $articles,
            'companyName' => $companyName,
            'companyDescription' => $companyDescription,
            'companyPhone' => $companyPhone,
            'companyEmail' => $companyEmail,
            'companyAddress' => $companyAddress,
        ]);
    }
}
