<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Lowongan;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $lokasi = trim((string) $request->query('lokasi', ''));

        $lowongans = Lowongan::query()
            ->with('perusahaan')
            ->where('status', 'published')

            // FILTER KEYWORD
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('judul', 'like', "%{$q}%")
                        ->orWhereHas('perusahaan', function ($p) use ($q) {
                            $p->where('nama_perusahaan', 'like', "%{$q}%");
                        });
                });
            })

            // FILTER LOKASI
            ->when($lokasi !== '', function ($query) use ($lokasi) {
                $query->where('lokasi', 'like', "%{$lokasi}%");
            })

            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();


        return view('public.home', compact('lowongans', 'categories', 'q'));
    }
}