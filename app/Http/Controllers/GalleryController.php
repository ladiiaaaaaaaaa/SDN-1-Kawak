<?php

namespace App\Http\Controllers;

use App\Models\Gallery;

class GalleryController extends Controller
{
    public function index()
    {
        $categories = Gallery::where('is_published', true)
            ->distinct()
            ->pluck('category')
            ->toArray();
        
        $category = request('category', $categories[0] ?? 'kegiatan');
        
        $galleries = Gallery::where('is_published', true)
            ->where('category', $category)
            ->orderBy('order', 'asc')
            ->paginate(12);
        
        return view('gallery.index', compact('galleries', 'categories', 'category'));
    }

    public function show(Gallery $gallery)
    {
        if (!$gallery->is_published) {
            abort(404);
        }
        return view('gallery.show', compact('gallery'));
    }
}
