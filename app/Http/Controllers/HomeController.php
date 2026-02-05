<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\MitraUsaha;

class HomeController extends Controller
{
    public function index()
    {
    $carouselArtikel = Article::where('status', 'published')
        ->latest('created_at')
        ->limit(3)
        ->get();

    $artikelTerbaru = Article::where('status', 'published')
        ->withCount(['likes', 'bookmarks'])
        ->latest('created_at')
        ->limit(5)
        ->get();

    return view('public.home', compact(
        'carouselArtikel',
        'artikelTerbaru'
    ));
    }

    public function about()
    {
        return view('public.about');
    }

    public function lamaranSaya()
    {
        return view('public.lamaranSaya');
    }

    public function lamaranDetail()
    {
        return view('public.lamaranDetail');
    }

    public function applyLamaran()
    {
        return view('public.formLamar');
    }

    public function loginComplete()
    {
        return view('public.isLogin');
    }
    public function mitraList()
    {
        $usaha = MitraUsaha::orderBy('created_at', 'desc')->where('is_verify',1)->get();
        return view('public.mitraList', compact('usaha'));
    }
}