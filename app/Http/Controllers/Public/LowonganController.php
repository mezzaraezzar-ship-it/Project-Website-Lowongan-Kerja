<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Lowongan;
use Illuminate\Http\Request;

class LowonganController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $cat = $request->query('category');

        $lowongans = Lowongan::query()
            ->with(['perusahaan', 'categories'])
            ->where('status', 'published')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('judul', 'like', "%{$q}%")
                        ->orWhere('lokasi', 'like', "%{$q}%");
                });
            })
            ->when($cat, function ($query) use ($cat) {
                $query->whereHas('categories', fn ($q) => $q->where('slug', $cat));
            })
            ->latest('published_at')
            ->paginate(12)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('public.lowongans.index', compact('lowongans', 'categories', 'q', 'cat'));
    }

    public function show(Lowongan $lowongan)
    {
        abort_unless($lowongan->status === 'published', 404);

        $lowongan->load(['perusahaan', 'categories']);

        $isSaved = false;
        if (auth()->check() && auth()->user()->role === 'pelamar') {
            $isSaved = auth()->user()->savedLowongans()->where('lowongan_id', $lowongan->id)->exists();
        }

        $relatedLowongans = Lowongan::query()
            ->with('perusahaan')            
            ->where('status', 'published')
            ->where('id', '!=', $lowongan->id)
            ->latest('published_at')  
            ->take(5)                  
            ->get();

        return view('public.lowongans.show', compact('lowongan', 'isSaved', 'relatedLowongans'));
    }
}