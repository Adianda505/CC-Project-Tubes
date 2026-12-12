<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dokter;
use App\Models\Poli;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DokterController extends Controller
{
    public function index(Request $request)
    {
        $query = Dokter::with('poli');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama_dokter', 'like', "%{$search}%");
                // ->orWhere('spesialisasi', 'like', "%{$search}%");
            });
        }

        if ($request->filled('poli_id')) {
            $query->where('poli_id', $request->poli_id);
        }

        $dokters = $query->latest()
            ->paginate(10)
            ->withQueryString();

        $polis = Poli::orderBy('nama_poli')->get();

        return view('admin.dokter.index', compact(
            'dokters',
            'polis'
        ));
    }

    public function create()
    {
        $polis = Poli::where('is_active', true)
            ->orderBy('nama_poli')
            ->get();

        return view('admin.dokter.create', compact('polis'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'poli_id' => [
                'required',
                Rule::exists('polis', 'id')->where('is_active', true),
            ],
            'nama_dokter' => ['required', 'string', 'max:255'],
            'nomor_telepon' => ['nullable', 'string', 'max:20'],
            'jadwal_praktik' => ['required', 'string', 'max:255'],
        ], [
            'poli_id.required' => 'Silakan pilih poli.',
            'poli_id.exists' => 'Poli tidak tersedia atau sudah nonaktif.',
            'nama_dokter.required' => 'Nama dokter wajib diisi.',
        ]);

        $validated['is_active'] = true;

        Dokter::create($validated);

        return redirect()
            ->route('admin.dokter.index')
            ->with('success', 'Data dokter berhasil ditambahkan.');
    }

    public function edit(Dokter $dokter)
    {
        $polis = Poli::orderBy('nama_poli')->get();

        return view('admin.dokter.edit', compact(
            'dokter',
            'polis'
        ));
    }

    public function update(Request $request, Dokter $dokter)
    {
        $validated = $request->validate([
            'poli_id' => [
                'required',
                Rule::exists('polis', 'id')->where('is_active', true),
            ],
            'nama_dokter' => ['required', 'string', 'max:255'],
            'nomor_telepon' => ['nullable', 'string', 'max:20'],
            'jadwal_praktik' => ['required', 'string', 'max:255'],
        ]);

        $dokter->update($validated);

        return redirect()
            ->route('admin.dokter.index')
            ->with('success', 'Data dokter berhasil diperbarui.');
    }

    public function destroy(Dokter $dokter)
    {
        $nama = $dokter->nama_dokter;

        try {
            $dokter->delete();
        } catch (QueryException $e) {
            return back()->with(
                'error',
                "Data dokter {$nama} tidak dapat dihapus karena masih terkait dengan data lain."
            );
        }

        return redirect()
            ->route('admin.dokter.index')
            ->with('success', "Data dokter {$nama} berhasil dihapus.");
    }

    public function toggleStatus(Dokter $dokter)
    {
        $dokter->update([
            'is_active' => ! $dokter->is_active,
        ]);

        return redirect()
            ->route('admin.dokter.index')
            ->with('success', 'Status dokter berhasil diperbarui.');
    }
}
