<?php

namespace App\Http\Controllers\Perusahaan;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Lowongan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LowonganController extends Controller
{
    public function index()
    {
        $company = auth()->user()->perusahaan;

        $items = Lowongan::where('perusahaan_id', auth()->user()->perusahaan->id)
            ->with([
                'lamarans' => function ($q) {
                    $q->latest();
                }
            ])
            ->latest()
            ->paginate(10);
        return view('perusahaan.lowongans.index', compact('items'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('perusahaan.lowongans.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $company = auth()->user()->perusahaan;

        $data = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'deskripsi' => ['required', 'string'],
            'kualifikasi' => ['required', 'string'],
            'tipe_kerja' => ['nullable', 'in:full_time,part_time,internship,contract'],
            'tipe_lokasi' => ['required', 'in:onsite,hybrid,remote'],
            'lokasi' => ['required', 'string', 'max:120'],
            'gaji_min' => ['nullable', 'integer', 'min:0'],
            'gaji_max' => ['nullable', 'integer', 'min:0'],
            'deadline' => ['nullable', 'date'],
            'status' => ['required', 'in:draft,published,closed'],
            'categories' => ['nullable', 'array'],
            'categories.*' => ['integer', 'exists:categories,id'],
        ]);

        $slugBase = Str::slug($data['judul']);
        $slug = $slugBase;
        $i = 2;
        while (Lowongan::where('slug', $slug)->exists()) {
            $slug = $slugBase . '-' . $i;
            $i++;
        }

        $lowongan = Lowongan::create([
            'perusahaan_id' => $company->id,
            'judul' => $data['judul'],
            'slug' => $slug,
            'deskripsi' => $data['deskripsi'],
            'kualifikasi' => $data['kualifikasi'],
            'tipe_kerja' => $data['tipe_kerja'] ?? null,
            'tipe_lokasi' => $data['tipe_lokasi'],
            'lokasi' => $data['lokasi'],
            'gaji_min' => $data['gaji_min'] ?? null,
            'gaji_max' => $data['gaji_max'] ?? null,
            'deadline' => $data['deadline'] ?? null,
            'status' => $data['status'],
            'published_at' => ($data['status'] === 'published') ? now() : null,
        ]);

        $lowongan->categories()->sync($data['categories'] ?? []);

        return redirect()
            ->route('perusahaan.lowongans.index')
            ->with('success', 'Lowongan berhasil dibuat.');
    }

    public function edit(int $id)
    {
        $company = auth()->user()->perusahaan;

        $lowongan = Lowongan::where('perusahaan_id', $company->id)->findOrFail($id);
        $categories = Category::orderBy('name')->get();
        $selected = $lowongan->categories()->pluck('categories.id')->toArray();

        return view('perusahaan.lowongans.edit', compact('lowongan', 'categories', 'selected'));
    }

    public function update(Request $request, int $id)
    {
        $company = auth()->user()->perusahaan;

        $lowongan = Lowongan::where('perusahaan_id', $company->id)->findOrFail($id);

        $data = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'deskripsi' => ['required', 'string'],
            'kualifikasi' => ['required', 'string'],
            'tipe_kerja' => ['nullable', 'in:full_time,part_time,internship,contract'],
            'tipe_lokasi' => ['required', 'in:onsite,hybrid,remote'],
            'lokasi' => ['required', 'string', 'max:120'],
            'gaji_min' => ['nullable', 'integer', 'min:0'],
            'gaji_max' => ['nullable', 'integer', 'min:0'],
            'deadline' => ['nullable', 'date'],
            'status' => ['required', 'in:draft,published,closed'],
            'categories' => ['nullable', 'array'],
            'categories.*' => ['integer', 'exists:categories,id'],
        ]);

        // slug hanya berubah kalau judul berubah
        if ($lowongan->judul !== $data['judul']) {
            $slugBase = Str::slug($data['judul']);
            $slug = $slugBase;
            $i = 2;
            while (Lowongan::where('slug', $slug)->where('id', '!=', $lowongan->id)->exists()) {
                $slug = $slugBase . '-' . $i;
                $i++;
            }
            $lowongan->slug = $slug;
        }

        $lowongan->fill([
            'judul' => $data['judul'],
            'deskripsi' => $data['deskripsi'],
            'kualifikasi' => $data['kualifikasi'],
            'tipe_kerja' => $data['tipe_kerja'] ?? null,
            'tipe_lokasi' => $data['tipe_lokasi'],
            'lokasi' => $data['lokasi'],
            'gaji_min' => $data['gaji_min'] ?? null,
            'gaji_max' => $data['gaji_max'] ?? null,
            'deadline' => $data['deadline'] ?? null,
            'status' => $data['status'],
            'published_at' => ($data['status'] === 'published') ? ($lowongan->published_at ?? now()) : null,
        ])->save();

        $lowongan->categories()->sync($data['categories'] ?? []);

        return redirect()
            ->route('perusahaan.lowongans.index')
            ->with('success', 'Lowongan berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $company = auth()->user()->perusahaan;

        $lowongan = Lowongan::where('perusahaan_id', $company->id)->findOrFail($id);
        $lowongan->delete();

        return back()->with('success', 'Lowongan dihapus.');
    }
}