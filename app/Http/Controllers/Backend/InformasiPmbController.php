<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\InformasiPmb;
use App\Services\ImageOptimizerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InformasiPmbController extends Controller
{
    public function index(Request $request)
    {
        $statusFilter = $request->query('status', 'all');
        $tahunFilter = $request->query('tahun', '');

        $query = InformasiPmb::ordered();

        if ($statusFilter === 'active') {
            $query->where('is_active', true);
        } elseif ($statusFilter === 'inactive') {
            $query->where('is_active', false);
        }

        if ($tahunFilter !== '') {
            $query->where('tahun_akademik', $tahunFilter);
        }

        $informasis = $query->get();

        $counts = [
            'all' => InformasiPmb::count(),
            'active' => InformasiPmb::where('is_active', true)->count(),
            'inactive' => InformasiPmb::where('is_active', false)->count(),
        ];

        $tahunList = InformasiPmb::whereNotNull('tahun_akademik')
            ->where('tahun_akademik', '!=', '')
            ->distinct()
            ->orderByDesc('tahun_akademik')
            ->pluck('tahun_akademik');

        $pmbIsOpen = \App\Models\Setting::get_value('pmb_is_open', '1') === '1';

        return view('backend.admin.pmb.informasi.index', compact(
            'informasis',
            'counts',
            'statusFilter',
            'tahunFilter',
            'tahunList',
            'pmbIsOpen'
        ));
    }

    public function create()
    {
        $categories = InformasiPmb::DEFAULT_CATEGORIES;
        $nextOrder = (int) InformasiPmb::max('order') + 1;
        $defaultTahun = date('Y') . '/' . (date('Y') + 1);

        return view('backend.admin.pmb.informasi.create', compact('categories', 'nextOrder', 'defaultTahun'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:60',
            'tahun_akademik' => 'nullable|string|max:30',
            'description' => 'nullable|string|max:3000',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
            'order' => 'required|integer|min:0|max:9999',
        ], [
            'title.required' => 'Judul informasi wajib diisi.',
            'image.required' => 'Gambar informasi atau brosur wajib diunggah.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPEG, PNG, JPG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 5 MB.',
        ]);

        $imagePath = ImageOptimizerService::storeAsWebp($request->file('image'), 'direct_informasi_pmb', 1400, 84);

        InformasiPmb::create([
            'title' => $validated['title'],
            'category' => trim($validated['category']) ?: 'Umum',
            'tahun_akademik' => $validated['tahun_akademik'] ? trim($validated['tahun_akademik']) : null,
            'description' => $validated['description'],
            'image' => $imagePath,
            'is_active' => $request->has('is_active'),
            'order' => (int) $validated['order'],
        ]);

        return redirect()
            ->route('backend.admin.pmb.informasi.index')
            ->with('success', 'Informasi PMB berhasil ditambahkan.');
    }

    public function edit(InformasiPmb $informasi)
    {
        $categories = InformasiPmb::DEFAULT_CATEGORIES;

        return view('backend.admin.pmb.informasi.edit', compact('informasi', 'categories'));
    }

    public function update(Request $request, InformasiPmb $informasi)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:60',
            'tahun_akademik' => 'nullable|string|max:30',
            'description' => 'nullable|string|max:3000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'order' => 'required|integer|min:0|max:9999',
        ], [
            'title.required' => 'Judul informasi wajib diisi.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPEG, PNG, JPG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 5 MB.',
        ]);

        $data = [
            'title' => $validated['title'],
            'category' => trim($validated['category']) ?: 'Umum',
            'tahun_akademik' => $validated['tahun_akademik'] ? trim($validated['tahun_akademik']) : null,
            'description' => $validated['description'],
            'is_active' => $request->has('is_active'),
            'order' => (int) $validated['order'],
        ];

        if ($request->hasFile('image')) {
            if ($informasi->image && Storage::disk('direct_informasi_pmb')->exists($informasi->image)) {
                Storage::disk('direct_informasi_pmb')->delete($informasi->image);
            }
            $data['image'] = ImageOptimizerService::storeAsWebp($request->file('image'), 'direct_informasi_pmb', 1400, 84);
        }

        $informasi->update($data);

        return redirect()
            ->route('backend.admin.pmb.informasi.index')
            ->with('success', 'Informasi PMB berhasil diperbarui.');
    }

    public function toggleStatus(InformasiPmb $informasi)
    {
        $informasi->update([
            'is_active' => !$informasi->is_active,
        ]);

        $statusLabel = $informasi->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Informasi \"{$informasi->title}\" berhasil {$statusLabel}.");
    }

    public function destroy(InformasiPmb $informasi)
    {
        if ($informasi->image && Storage::disk('direct_informasi_pmb')->exists($informasi->image)) {
            Storage::disk('direct_informasi_pmb')->delete($informasi->image);
        }

        $informasi->delete();

        return redirect()
            ->route('backend.admin.pmb.informasi.index')
            ->with('success', 'Informasi PMB berhasil dihapus.');
    }
}

