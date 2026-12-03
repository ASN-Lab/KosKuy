<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\KosListing;
use App\Models\ThriftProduct;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function index()
    {
        if (KosListing::count() === 0 && ThriftProduct::count() === 0) {
            try { (new \Database\Seeders\SampleContentSeeder())->run(); } catch (\Throwable $e) { \Log::error('Sample seed failed: '.$e->getMessage()); }
        }
        if (KosListing::count() > 0) {
            Cache::forget('home_stats');
        }
        $kosListings = KosListing::where('is_available', true)
            ->with(['images', 'facilities', 'owner'])
            ->latest()
            ->take(6)
            ->get();

        $thriftProducts = ThriftProduct::where('is_sold', false)
            ->with(['images', 'category', 'seller'])
            ->latest()
            ->take(8)
            ->get();

        $categories = Category::orderBy('name')->get();

        // Cache stats for 5 minutes to reduce DB load
        $stats = Cache::remember('home_stats', 300, function () use ($categories) {
            return [
                'kos' => KosListing::where('is_available', true)->count(),
                'thrift' => ThriftProduct::where('is_sold', false)->count(),
                'categories' => $categories->count(),
            ];
        });

        return view('home.index', compact('kosListings', 'thriftProducts', 'categories', 'stats'));
    }
}