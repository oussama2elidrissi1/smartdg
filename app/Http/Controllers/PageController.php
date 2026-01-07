<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function show($slug)
    {
        $page = Page::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return view('pages.show', compact('page'));
    }

    public function home()
    {
        $page = Page::where('slug', 'accueil')
            ->where('is_active', true)
            ->first();
        return view('home', compact('page'));
    }

    public function services()
    {
        $page = Page::where('slug', 'services')
            ->where('is_active', true)
            ->first();
        return view('services', compact('page'));
    }

    public function about()
    {
        $page = Page::where('slug', 'a-propos')
            ->where('is_active', true)
            ->first();
        return view('about', compact('page'));
    }

    public function contact()
    {
        $page = Page::where('slug', 'contact')
            ->where('is_active', true)
            ->first();
        return view('contact', compact('page'));
    }
}
