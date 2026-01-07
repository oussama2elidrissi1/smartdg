<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pages = Page::latest()->paginate(10);
        return view('admin.pages.index', compact('pages'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.pages.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:pages,slug',
            'content' => 'nullable|string',
            'meta_title' => 'nullable|string|max:70',
            'meta_description' => 'nullable|string|max:160',
            'meta_keywords' => 'nullable|string|max:255',
            'og_title' => 'nullable|string|max:95',
            'og_description' => 'nullable|string|max:200',
            'og_image' => 'nullable|url|max:255',
            'og_type' => 'nullable|string|max:50',
            'twitter_card' => 'nullable|string|max:50',
            'twitter_title' => 'nullable|string|max:70',
            'twitter_description' => 'nullable|string|max:200',
            'twitter_image' => 'nullable|url|max:255',
            'schema_markup' => 'nullable|string',
            'canonical_url' => 'nullable|url|max:255',
            'noindex' => 'boolean',
            'nofollow' => 'boolean',
            'focus_keyword' => 'nullable|string|max:100',
            'seo_score' => 'nullable|integer|min:0|max:100',
            'is_active' => 'boolean',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        $validated['is_active'] = $request->has('is_active');
        $validated['noindex'] = $request->has('noindex');
        $validated['nofollow'] = $request->has('nofollow');

        Page::create($validated);

        return redirect()->route('admin.pages.index')
            ->with('success', 'Page créée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Page $page)
    {
        return view('admin.pages.show', compact('page'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Page $page)
    {
        return view('admin.pages.edit', compact('page'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Page $page)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:pages,slug,' . $page->id,
            'content' => 'nullable|string',
            'meta_title' => 'nullable|string|max:70',
            'meta_description' => 'nullable|string|max:160',
            'meta_keywords' => 'nullable|string|max:255',
            'og_title' => 'nullable|string|max:95',
            'og_description' => 'nullable|string|max:200',
            'og_image' => 'nullable|url|max:255',
            'og_type' => 'nullable|string|max:50',
            'twitter_card' => 'nullable|string|max:50',
            'twitter_title' => 'nullable|string|max:70',
            'twitter_description' => 'nullable|string|max:200',
            'twitter_image' => 'nullable|url|max:255',
            'schema_markup' => 'nullable|string',
            'canonical_url' => 'nullable|url|max:255',
            'noindex' => 'boolean',
            'nofollow' => 'boolean',
            'focus_keyword' => 'nullable|string|max:100',
            'seo_score' => 'nullable|integer|min:0|max:100',
            'is_active' => 'boolean',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        $validated['is_active'] = $request->has('is_active');
        $validated['noindex'] = $request->has('noindex');
        $validated['nofollow'] = $request->has('nofollow');

        $page->update($validated);

        return redirect()->route('admin.pages.index')
            ->with('success', 'Page mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Page $page)
    {
        $page->delete();

        return redirect()->route('admin.pages.index')
            ->with('success', 'Page supprimée avec succès.');
    }

    /**
     * Show the form for editing the home page SEO.
     */
    public function editHome()
    {
        $page = Page::where('slug', 'accueil')->first();
        
        if (!$page) {
            // Créer la page d'accueil si elle n'existe pas
            $page = Page::create([
                'title' => 'Accueil',
                'slug' => 'accueil',
                'is_active' => true,
            ]);
        }
        
        return view('admin.pages.edit-home', compact('page'));
    }

    /**
     * Update the home page SEO.
     */
    public function updateHome(Request $request)
    {
        $page = Page::where('slug', 'accueil')->firstOrFail();
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'meta_title' => 'nullable|string|max:70',
            'meta_description' => 'nullable|string|max:160',
            'meta_keywords' => 'nullable|string|max:255',
            'og_title' => 'nullable|string|max:95',
            'og_description' => 'nullable|string|max:200',
            'og_image' => 'nullable|url|max:255',
            'og_type' => 'nullable|string|max:50',
            'twitter_card' => 'nullable|string|max:50',
            'twitter_title' => 'nullable|string|max:70',
            'twitter_description' => 'nullable|string|max:200',
            'twitter_image' => 'nullable|url|max:255',
            'schema_markup' => 'nullable|string',
            'canonical_url' => 'nullable|url|max:255',
            'noindex' => 'boolean',
            'nofollow' => 'boolean',
            'focus_keyword' => 'nullable|string|max:100',
            'seo_score' => 'nullable|integer|min:0|max:100',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['noindex'] = $request->has('noindex');
        $validated['nofollow'] = $request->has('nofollow');

        $page->update($validated);

        return redirect()->route('admin.pages.edit-home')
            ->with('success', 'SEO de la page d\'accueil mis à jour avec succès.');
    }
}
