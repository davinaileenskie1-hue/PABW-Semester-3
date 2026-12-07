<?php

namespace Modules\User\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    /**
     * Kelola user & role (khusus admin).
     */
    public function index(Request $request): Response
    {
        $keyword = trim((string) $request->query('q', ''));

        $users = User::query()
            ->withCount('loans')
            ->when($keyword, function ($query) use ($keyword) {
                $query->where(function ($inner) use ($keyword) {
                    $inner->where('name', 'like', "%{$keyword}%")
                        ->orWhere('email', 'like', "%{$keyword}%");
                });
            })
            ->orderByRaw("FIELD(role, 'admin', 'petugas', 'anggota')")
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('users/index', [
            'users' => $users,
            'filters' => ['q' => $keyword],
            'rekap' => [
                'admin' => User::where('role', User::ROLE_ADMIN)->count(),
                'petugas' => User::where('role', User::ROLE_PETUGAS)->count(),
                'anggota' => User::where('role', User::ROLE_ANGGOTA)->count(),
            ],
            'currentUserId' => $request->user()->id,
        ]);
    }

    /**
     * Ubah role user.
     */
    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', Rule::in([User::ROLE_ADMIN, User::ROLE_PETUGAS, User::ROLE_ANGGOTA])],
        ], [
            'role.required' => 'Role wajib dipilih.',
            'role.in' => 'Role tidak valid.',
        ]);

        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat mengubah role akun sendiri.');
        }

        $user->update(['role' => $validated['role']]);

        return back()->with('success', 'Role ' . $user->name . ' berhasil diubah menjadi ' . ucfirst($validated['role']) . '.');
    }
}
