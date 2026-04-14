<?php

namespace App\Http\Controllers\Staff;

use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        $users = User::where('role', 'staff')->get();
        return view('staff.users.staff.index', ['users' => $users]);
    }

    public function create()
    {
        return view('staff.users.staff.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ], [
            'name.required' => 'Nama harus diisi',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'password.required' => 'Password harus diisi',
            'password.min' => 'Password minimal 6 karakter',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => 'staff',
            'password' => Hash::make($validated['password']),
            'password_changed' => false,
            'initial_password' => $validated['password'],
        ]);

        return redirect('/staff/users/staff')->with('success', 'Staff berhasil ditambahkan');
    }

    public function edit($id)
    {
        $user = User::where('role', 'staff')->findOrFail($id);
        return view('staff.users.staff.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::where('role', 'staff')->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|string|min:6',
        ], [
            'name.required' => 'Nama harus diisi',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'password.min' => 'Password minimal 6 karakter',
        ]);

        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
            $updateData['password_changed'] = true;
        }

        $user->update($updateData);

        return redirect('/staff/users/staff')->with('success', 'Staff berhasil diperbarui');
    }

    public function destroy($id)
    {
        if (Auth::id() == $id) {
            return redirect('/staff/users/staff')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        User::where('role', 'staff')->findOrFail($id)->delete();
        return redirect('/staff/users/staff')->with('success', 'Staff berhasil dihapus');
    }

    public function export()
    {
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\StaffUsersExport, 'Kelola_Staff.xlsx');
    }
}
