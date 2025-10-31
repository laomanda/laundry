<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\LogActivity;
use App\Models\Outlet;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    use LogActivity;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $users = User::with('outlet')->latest()->paginate(10);
            return response()->json($users);
        }
        $outlets = Outlet::all();
        return view('admin.users', ['outlets' => $outlets]);
    }

    public function search(Request $request)
    {
        $query = $request->input('query');
        $users = User::with('outlet')
                     ->where('nama', 'LIKE', "%{$query}%")
                     ->orWhere('username', 'LIKE', "%{$query}%")
                     ->latest()->paginate(10);
        return response()->json($users);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:30', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'outlet_id' => ['required', 'exists:outlets,id'],
            'role' => ['required', Rule::in(['admin', 'kasir', 'owner'])],
        ]);

        $validatedData['password'] = Hash::make($validatedData['password']);
        $user = User::create($validatedData);

        $this->logActivity("Membuat pengguna baru: {$user->username} (Role: {$user->role})");

        return response()->json(['message' => 'Pengguna Berhasil Ditambahkan!', 'data' => $user], 201);
    }

    public function show(User $user)
    {
        return response()->json($user->load('outlet'));
    }

    public function update(Request $request, User $user)
    {
        $validatedData = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:30', Rule::unique('users')->ignore($user->id)],
            'outlet_id' => ['required', 'exists:outlets,id'],
            'role' => ['required', Rule::in(['admin', 'kasir', 'owner'])],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
        ]);

        if (empty($validatedData['password'])) {
            unset($validatedData['password']);
        } else {
            $validatedData['password'] = Hash::make($validatedData['password']);
        }

        $user->update($validatedData);
        $this->logActivity("Memperbarui data pengguna: {$user->username}");

        return response()->json(['message' => 'Pengguna Berhasil Diperbarui!', 'data' => $user]);
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return response()->json(['message' => 'Anda tidak bisa menghapus akun Anda sendiri.'], 403);
        }
        $userName = $user->username;
        $user->delete();
        $this->logActivity("Menghapus pengguna: {$userName}");

        return response()->json(['message' => 'Pengguna Berhasil Dihapus!']);
    }
}
