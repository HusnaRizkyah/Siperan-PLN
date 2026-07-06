<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Spatie\Permission\Models\Role; 
use Illuminate\Support\Str;
use Illuminate\Validation\Rule; 
use App\Models\Unit;   
use App\Models\Jabatan;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('roles', 'unit', 'jabatan')->get();
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::where('name', '!=', 'Superadmin')->pluck('name', 'name');
        $units = Unit::where('is_for_admin', false)->pluck('nama_unit', 'id');
        $jabatans = Jabatan::where('is_for_admin', false)->pluck('nama_jabatan', 'id');

        return view('admin.users.create', compact('roles', 'units', 'jabatans'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'nip' => ['required', 'string', 'max:255', Rule::unique('users')->ignore($user->id)],
            'unit_id' => ['required', 'exists:units,id'],
            'jabatan_id' => ['required', 'exists:jabatans,id'],
            'roles' => ['required', 'array'],
            'password' => ['nullable', 'confirmed', Rules\Password::min(6)],
        ]);
    
        $dataToUpdate = [
            'nama' => $request->nama,
            'nip' => $request->nip,
            'unit_id' => $request->unit_id,
            'jabatan_id' => $request->jabatan_id,
        ];
    
        if ($request->filled('password')) {
            $dataToUpdate['password'] = $request->password;
        }
    
        $user->update($dataToUpdate);
    
        $user->syncRoles($request->roles);
    
        return redirect()->route('admin.users.index')->with('success', 'Data user berhasil diperbarui.');
    }
    
    public function edit(User $user)
    {
        $roles = Role::where('name', '!=', 'Superadmin')->pluck('name', 'name');
        $units = Unit::where('is_for_admin', false)->pluck('nama_unit', 'id');
        $jabatans = Jabatan::where('is_for_admin', false)->pluck('nama_jabatan', 'id');

        $userRoles = $user->roles->pluck('name', 'name')->all();

        return view('admin.users.edit', compact('user', 'roles', 'userRoles', 'units', 'jabatans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'nip' => ['required', 'string', 'max:255', 'unique:'.User::class],
            'unit_id' => ['required', 'exists:units,id'],
            'jabatan_id' => ['required', 'exists:jabatans,id'],
            'roles' => ['required', 'array']
        ]);

        $namaDepan = Str::lower(explode(' ', $request->nama)[0]);
        $passwordDefault = $namaDepan . '123';

        $user = User::create([
            'nama' => $request->nama,
            'nip' => $request->nip,
            'unit_id' => $request->unit_id,
            'jabatan_id' => $request->jabatan_id,
            'email' => null, 
            'password' => Hash::make($passwordDefault),
        ]);

        $user->assignRole($request->roles);

        return redirect()->route('admin.users.index')
            ->with('success', "User berhasil ditambahkan. Password default: {$passwordDefault}");
    }

    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'User berhasil dihapus.');
    }
}