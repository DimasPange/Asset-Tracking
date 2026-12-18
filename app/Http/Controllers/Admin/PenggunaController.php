<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PenggunaController extends Controller
{
    public function index(Request $request): View
    {
        $currentRole = $request->get('role', 'semua');
        $searchQuery = trim((string) $request->get('q', ''));

        $query = User::query()
            ->withCount([
                'loans as pinjaman_aktif_count' => function ($q) {
                    $q->whereIn('status', ['disetujui', 'dipinjam']);
                },
            ])
            ->withSum([
                'loans as tunggakan_total' => function ($q) {
                    $q->join('fines', 'fines.loan_id', '=', 'loans.id')
                        ->where('fines.status_bayar', 'belum_bayar');
                },
            ], 'fines.total_denda');

        if (in_array($currentRole, ['admin', 'petugas', 'peminjam'], true)) {
            $query->where('role', $currentRole);
        }

        if ($searchQuery !== '') {
            $query->where(function ($q) use ($searchQuery) {
                $q->where('name', 'like', "%{$searchQuery}%")
                    ->orWhere('email', 'like', "%{$searchQuery}%")
                    ->orWhere('nim_nip', 'like', "%{$searchQuery}%")
                    ->orWhere('no_hp', 'like', "%{$searchQuery}%");
            });
        }

        $users = $query->orderBy('name')->get();

        $roleCounts = [
            'admin' => User::where('role', 'admin')->count(),
            'petugas' => User::where('role', 'petugas')->count(),
            'peminjam' => User::where('role', 'peminjam')->count(),
        ];

        $totalAccountCount = User::count();

        return view('admin.pengguna', compact(
            'users',
            'roleCounts',
            'totalAccountCount',
            'currentRole',
            'searchQuery'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'role' => ['required', 'in:admin,petugas,peminjam'],
            'nim_nip' => ['nullable', 'string', 'max:50'],
            'no_hp' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'nim_nip' => $validated['nim_nip'] ?? null,
            'no_hp' => $validated['no_hp'] ?? null,
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', 'in:admin,petugas,peminjam'],
            'nim_nip' => ['nullable', 'string', 'max:50'],
            'no_hp' => ['nullable', 'string', 'max:30'],
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'nim_nip' => $validated['nim_nip'] ?? null,
            'no_hp' => $validated['no_hp'] ?? null,
        ]);

        return back()->with('success', "Data pengguna {$user->name} berhasil diperbarui.");
    }

    public function destroy(User $user): RedirectResponse
    {
        if (auth()->id() === $user->id) {
            return back()->withErrors(['delete' => 'Anda tidak dapat menghapus akun sendiri yang sedang aktif.']);
        }

        $nama = $user->name;
        $user->delete();

        return back()->with('success', "Pengguna {$nama} berhasil dihapus.");
    }
}