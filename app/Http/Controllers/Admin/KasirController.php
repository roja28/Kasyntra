<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class KasirController extends Controller
{
    public function index()
    {
        $kasirs = User::role('kasir')->latest()->paginate(10);
        return view('admin.kasir.index', compact('kasirs'));
    }

    public function create()
    {
        return view('admin.kasir.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $user->assignRole('kasir');

        return redirect()->route('admin.kasir.index')
            ->with('success', 'Kasir berhasil ditambahkan');
    }

    public function edit(User $kasir)
    {
        return view('admin.kasir.edit', compact('kasir'));
    }

    public function update(Request $request, User $kasir)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $kasir->id,
        ]);

        $kasir->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return redirect()->route('admin.kasir.index')
            ->with('success', 'Kasir berhasil diperbarui');
    }

    public function resetPassword(User $kasir)
    {
        return view('admin.kasir.reset-password', compact('kasir'));
    }

    public function updatePassword(Request $request, User $kasir)
    {
        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        $kasir->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admin.kasir.index')
            ->with('success', 'Password kasir berhasil direset');
    }

    public function destroy(User $kasir)
    {
        $kasir->removeRole('kasir');
        $kasir->delete();

        return redirect()->route('admin.kasir.index')
            ->with('success', 'Kasir berhasil dihapus');
    }
}