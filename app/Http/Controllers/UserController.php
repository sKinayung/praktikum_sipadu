<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::query()
            ->when($request->q, function ($query, $q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%")
                        ->orWhere('nik', 'like', "%{$q}%");
                });
            })
            ->when($request->role, fn($query, $role) => $query->where('role', $role))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();
        return view('users.index', compact('users'));
    }
    public function create()
    {
        return view('users.form', [
            'user' => new User(['role' => 'warga', 'is_active' => true]),
        ]);
    }
    public function store(Request $request)
    {
        User::create($this->validasi($request));
        return redirect()->route('users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }
    public function edit(User $user)
    {
        return view('users.form', compact('user'));
    }
    public function update(Request $request, User $user)
    {
        $data = $this->validasi($request, $user);
        // Password tidak diubah jika kolomnya dikosongkan
        if (empty($data['password'])) {
            unset($data['password']);
        }
        // Admin tidak boleh menurunkan role atau menonaktifkan akunnya sendiri
        if ($user->id == $request->user()->id) {
            $data['role'] = 'admin';
            $data['is_active'] = true;
        }
        $user->update($data);
        return redirect()->route('users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }
    public function destroy(Request $request, User $user)
    {
        if ($user->id == $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }
        if ($user->pengajuans()->exists()) {
            return back()->with(
                'error',
                'Pengguna ini memiliki data pengajuan. Nonaktifkan akunnya saja.'
            );
        }
        $user->delete();
        return back()->with('success', 'Pengguna berhasil dihapus.');
    }
    // Aturan validasi dipakai bersama oleh store() dan update()
    private function validasi(Request $request, ?User $user = null): array
    {
        $id = $user?->id;
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => [
                'required',
                'email',
                'max:100',
                Rule::unique('users', 'email')->ignore($id),
            ],
            'nik' => ['nullable', 'digits:16', Rule::unique('users', 'nik')->ignore($id)],
            'no_hp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string|max:255',
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:8'],
        ]);
        $data['is_active'] = $request->boolean('is_active');
        return $data;
    }
}
