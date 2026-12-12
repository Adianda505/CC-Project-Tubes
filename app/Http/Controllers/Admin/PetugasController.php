<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Poli;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PetugasController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'petugas')
            ->with('polis');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $petugas = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.petugas.index', compact('petugas'));
    }

    public function create()
    {
        $polis = Poli::where('is_active', true)
            ->orderBy('nama_poli')
            ->get();

        return view('admin.petugas.create', compact('polis'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'polis' => ['required', 'array', 'min:1'],
            'polis.*' => [
                'required',
                'integer',
                Rule::exists('polis', 'id')
                    ->where('is_active', true),
            ],
        ], [
            'polis.required' => 'Pilih minimal satu poli.',
            'polis.min' => 'Pilih minimal satu poli.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        DB::transaction(function () use ($validated) {
            $poliIds = $validated['polis'];

            $petugas = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'petugas',
                'is_active' => true,
            ]);

            $petugas->polis()->sync($poliIds);
        });

        return redirect()
            ->route('admin.petugas.index')
            ->with('success', 'Petugas berhasil ditambahkan.');
    }

    public function edit(User $petuga)
    {
        abort_unless($petuga->role === 'petugas', 404);

        $petuga->load('polis');

        $polis = Poli::orderBy('nama_poli')->get();

        $poliTerpilih = $petuga->polis
            ->pluck('id')
            ->toArray();

        return view('admin.petugas.edit', compact(
            'petuga',
            'polis',
            'poliTerpilih'
        ));
    }

    public function update(Request $request, User $petuga)
    {
        abort_unless($petuga->role === 'petugas', 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($petuga->id),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'polis' => ['required', 'array', 'min:1'],
            'polis.*' => [
                'required',
                'integer',
                Rule::exists('polis', 'id'),
            ],
        ], [
            'polis.required' => 'Pilih minimal satu poli.',
            'polis.min' => 'Pilih minimal satu poli.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        DB::transaction(function () use ($validated, $petuga) {
            $poliIds = $validated['polis'];

            $data = [
                'name' => $validated['name'],
                'email' => $validated['email'],
            ];

            if (! empty($validated['password'])) {
                $data['password'] = Hash::make($validated['password']);
            }

            $petuga->update($data);

            $petuga->polis()->sync($poliIds);
        });

        return redirect()
            ->route('admin.petugas.index')
            ->with('success', 'Data petugas berhasil diperbarui.');
    }

    public function toggleStatus(User $petuga)
    {
        abort_unless($petuga->role === 'petugas', 404);

        $petuga->update([
            'is_active' => ! $petuga->is_active,
        ]);

        $pesan = $petuga->is_active
            ? 'Petugas berhasil diaktifkan.'
            : 'Petugas berhasil dinonaktifkan.';

        return back()->with('success', $pesan);
    }
}
