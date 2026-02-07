<?php

namespace App\Http\Controllers;

use App\Domain\Admin\Content\Product\Product;
use App\Domain\Admin\Content\News\News;
use App\Domain\Admin\Content\Gallery\Gallery;
use App\Domain\Admin\Content\Service\Service;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Get products for Services Section (max 3)
        $products = Product::where('status', 'Y')->latest()->take(3)->get();
        
        // Get services for Keunggulan Section (max 3)
        $services = Service::where('status', 'Y')->latest()->take(3)->get();
        
        // Get latest news for Latest News Section (max 3)
        $latestNews = News::where('status', 'Y')->latest()->take(3)->get();
        
        return view('home', compact('products', 'services', 'latestNews'));
    }

    public function services()
    {
        $products = Product::where('status', 'Y')->get();
        return view('services', compact('products'));
    }

    public function gallery()
    {
        $galleries = Gallery::where('status', 'Y')->latest()->get();
        return view('gallery', compact('galleries'));
    }

    public function contact()
    {
        return view('contact');
    }

    public function news()
    {
        $allNews = News::where('status', 'Y')->latest()->paginate(10);
        return view('news', compact('allNews'));
    }

    public function newsDetail($id)
    {
        $news = News::where('id', $id)->where('status', 'Y')->first();
        
        if (!$news) {
            abort(404);
        }
        
        // Get related news (same category, exclude current)
        $relatedNews = News::where('status', 'Y')
            ->where('category', $news->category)
            ->where('id', '!=', $news->id)
            ->latest()
            ->take(4)
            ->get();
        
        return view('news-detail', compact('news', 'relatedNews'));
    }
}

