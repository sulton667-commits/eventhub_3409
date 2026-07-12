<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // Menampilkan daftar pengguna (hanya yang memiliki role 'user')
    public function index(Request $request)
    {
        $query = User::where('role', 'user');

        // Fitur pencarian sederhana berdasarkan nama atau email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Ambil data dengan pagination
        $users = $query->latest()->paginate(10);

        // Menghitung total pengguna
        $totalUsers = User::where('role', 'user')->count();

        return view('admin.users.index', compact('users', 'totalUsers'));
    }

    // Menghapus pengguna (Opsional)
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        // Pastikan tidak menghapus admin
        if ($user->role === 'admin') {
            return back()->with('error', 'Tidak dapat menghapus akun Administrator.');
        }

        $user->delete();
        return back()->with('success', 'Pengguna berhasil dihapus dari sistem.');
    }
}