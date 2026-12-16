<?php

namespace App\Http\Controllers;

use App\Models\resuman;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ResumanController extends Controller
{
    /**
     * Daftar role yang tersedia untuk user.
     */
    private array $roles = ['kadin', 'kabid', 'kasi', 'staff', 'walidata'];

    /**
     * Menampilkan daftar user.
     */
    public function index(Request $request)
    {
        $query = resuman::query();

        if ($request->filled('q')) {
            $keyword = $request->input('q');
            $query->where(function ($sub) use ($keyword) {
                $sub->where('name', 'like', "%{$keyword}%")
                    ->orWhere('email', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->input('role'));
        }

        $users = $query->orderBy('id')->paginate(10)->withQueryString();

        return view('resuman.index', [
            'users' => $users,
            'roles' => $this->roles,
        ]);
    }

    /**
     * Menampilkan form tambah user.
     */
    public function create()
    {
        return view('resuman.create', [
            'roles' => $this->roles,
        ]);
    }

    /**
     * Menyimpan user baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')],
            'password' => ['required', 'string', 'min:6'],
            'role'     => ['nullable', 'string', 'max:50'],
        ]);

        resuman::create($validated);

        return redirect()
            ->route('resuman.index')
            ->with('success', 'User berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail user.
     */
    public function show(resuman $resuman)
    {
        return view('resuman.show', [
            'user' => $resuman,
        ]);
    }

    /**
     * Menampilkan form edit user.
     */
    public function edit(resuman $resuman)
    {
        return view('resuman.edit', [
            'user'  => $resuman,
            'roles' => $this->roles,
        ]);
    }

    /**
     * Memperbarui data user.
     */
    public function update(Request $request, resuman $resuman)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($resuman->id),
            ],
            'password' => ['nullable', 'string', 'min:6'],
            'role'     => ['nullable', 'string', 'max:50'],
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $resuman->update($validated);

        return redirect()
            ->route('resuman.show', $resuman->id)
            ->with('success', 'Data user berhasil diperbarui.');
    }

    /**
     * Menghapus user.
     */
    public function destroy(resuman $resuman)
    {
        if (auth()->check() && auth()->id() === $resuman->id) {
            return redirect()
                ->route('resuman.index')
                ->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        $resuman->delete();

        return redirect()
            ->route('resuman.index')
            ->with('success', 'User berhasil dihapus.');
    }
}
