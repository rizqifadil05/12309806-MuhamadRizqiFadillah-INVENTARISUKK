<?php

namespace App\Http\Controllers\Admin;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{

    // ==================== ADMIN USERS ====================
    public function adminIndex()
    {
        $users = User::where('role', 'admin')->get();
        return view('admin.users.admin.index', ['users' => $users]);
    }

    public function adminCreate()
    {
        return view('admin.users.admin.create');
    }

    public function adminStore(Request $request)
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
            'role' => 'admin',
            'password' => Hash::make($validated['password']),
            'password_changed' => false,
            'initial_password' => $validated['password'],
        ]);

        return redirect('/admin/users/admin')->with('success', 'Admin berhasil ditambahkan');
    }

    public function adminEdit($id)
    {
        $user = User::where('role', 'admin')->findOrFail($id);
        return view('admin.users.admin.edit', compact('user'));
    }

    public function adminUpdate(Request $request, $id)
    {
        $user = User::where('role', 'admin')->findOrFail($id);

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

        // Jika password diisi, tambahkan ke update data
        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
            $updateData['password_changed'] = true;
        }

        $user->update($updateData);

        return redirect('/admin/users/admin')->with('success', 'Admin berhasil diperbarui');
    }

    public function adminDestroy($id)
    {
        User::where('role', 'admin')->findOrFail($id)->delete();
        return redirect('/admin/users/admin')->with('success', 'Admin berhasil dihapus');
    }

    public function adminExport()
    {
        $users = User::where('role', 'admin')->get();

        $csv = "Nama,Email,Password\n";
        foreach ($users as $u) {
            $passwordDisplay = $u->password_changed ? 'Password telah diubah' : $u->initial_password;
            $csv .= "{$u->name},{$u->email},\"$passwordDisplay\"\n";
        }

        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename=admin.csv');
    }


    // ==================== STAFF USERS ====================
    public function staffIndex()
    {
        $users = User::where('role', 'staff')->get();
        return view('admin.users.staff.index', ['users' => $users]);
    }

    public function staffCreate()
    {
        return view('admin.users.staff.create');
    }

    public function staffStore(Request $request)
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

        return redirect('/admin/users/staff')->with('success', 'Staff berhasil ditambahkan');
    }

    public function staffEdit($id)
    {
        $user = User::where('role', 'staff')->findOrFail($id);
        return view('admin.users.staff.edit', compact('user'));
    }

    public function staffUpdate(Request $request, $id)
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

        // Jika password diisi, tambahkan ke update data
        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
            $updateData['password_changed'] = true;
        }

        $user->update($updateData);

        return redirect('/admin/users/staff')->with('success', 'Staff berhasil diperbarui');
    }

    public function staffDestroy($id)
    {
        User::where('role', 'staff')->findOrFail($id)->delete();
        return redirect('/admin/users/staff')->with('success', 'Staff berhasil dihapus');
    }

    public function staffExport()
    {
        $users = User::where('role', 'staff')->get();

        $csv = "Nama,Email,Password\n";
        foreach ($users as $u) {
            $passwordDisplay = $u->password_changed ? 'Password telah diubah' : $u->initial_password;
            $csv .= "{$u->name},{$u->email},\"$passwordDisplay\"\n";
        }

        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename=staff.csv');
    }
}

