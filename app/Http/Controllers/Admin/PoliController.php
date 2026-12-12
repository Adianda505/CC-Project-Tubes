<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Poli;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PoliController extends Controller
{
    public function index(Request $request)
    {
        $query = Poli::withCount(['dokters', 'antrians']);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama_poli', 'like', "%{$search}%")
                    ->orWhere('kode_poli', 'like', "%{$search}%");
            });
        }

        $polis = $query->orderBy('nama_poli')
            ->paginate(10)
            ->withQueryString();

        return view('admin.poli.index', compact('polis'));
    }

    public function create()
    {
        return view('admin.poli.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_poli' => [
                'required', 'string', 'max:10', 'alpha_dash',
                'unique:polis,kode_poli',
            ],
            'nama_poli' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        $validated['kode_poli'] = strtoupper($validated['kode_poli']);
        $validated['is_active'] = true;

        Poli::create($validated);

        return redirect()
            ->route('admin.poli.index')
            ->with('success', 'Data poli berhasil ditambahkan.');
    }

    public function edit(Poli $poli)
    {
        return view('admin.poli.edit', compact('poli'));
    }

    public function update(Request $request, Poli $poli)
    {
        $validated = $request->validate([
            'kode_poli' => [
                'required', 'string', 'max:10', 'alpha_dash',
                Rule::unique('polis', 'kode_poli')->ignore($poli->id),
            ],
            'nama_poli' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        $validated['kode_poli'] = strtoupper($validated['kode_poli']);

        $poli->update($validated);

        return redirect()
            ->route('admin.poli.index')
            ->with('success', 'Data poli berhasil diperbarui.');
    }

    public function destroy(Poli $poli)
    {
        if ($poli->dokters()->exists()) {
            return back()->with(
                'error',
                'Poli tidak dapat dihapus karena masih memiliki dokter terdaftar.'
            );
        }

        if ($poli->antrians()->exists()) {
            return back()->with(
                'error',
                'Poli tidak dapat dihapus karena memiliki riwayat antrean.'
            );
        }

        if ($poli->petugasPoli()->exists()) {
            return back()->with(
                'error',
                'Poli tidak dapat dihapus karena masih ditugaskan ke petugas.'
            );
        }

        if ($poli->antrianCounters()->exists()) {
            return back()->with(
                'error',
                'Poli tidak dapat dihapus karena memiliki data counter antrean.'
            );
        }

        $nama = $poli->nama_poli;

        try {
            $poli->delete();
        } catch (QueryException $e) {
            return back()->with(
                'error',
                "Data poli {$nama} tidak dapat dihapus karena masih terkait dengan data lain."
            );
        }

        return redirect()
            ->route('admin.poli.index')
            ->with('success', "Data poli {$nama} berhasil dihapus.");
    }

    public function toggleStatus(Poli $poli)
    {
        $poli->update([
            'is_active' => ! $poli->is_active,
        ]);

        return redirect()
            ->route('admin.poli.index')
            ->with('success', 'Status poli berhasil diperbarui.');
    }
}
