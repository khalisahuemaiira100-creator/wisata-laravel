<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Permission, Role, User};
use Illuminate\Http\Request;

class PenggunaController extends Controller
{
    public function index() { return view('admin.pengguna', ['users' => User::with('role')->paginate(20), 'roles' => Role::all()]); }

    public function store(Request $r)
    {
        User::create($r->validate([
            'nama' => 'required|max:100', 'email' => 'required|email|unique:users', 'password' => 'required|min:8',
            'role_id' => 'required|exists:roles,id', 'no_hp' => 'nullable|max:20',
        ]));
        return back()->with('sukses', 'Pengguna ditambahkan.');
    }

    public function update(Request $r, User $user)
    {
        $user->update($r->validate(['nama' => 'required|max:100', 'role_id' => 'required|exists:roles,id']));
        return back()->with('sukses', 'Pengguna diperbarui.');
    }

    public function destroy(Request $r, User $user)
    {
        abort_if($user->id === $r->user()->id, 422, 'Tidak dapat menghapus akun sendiri.');
        $user->delete();
        return back()->with('sukses', 'Pengguna dihapus.');
    }

    /** Atur hak akses per fitur (Permission * -- * Role) */
    public function izin() { return view('admin.izin', ['roles' => Role::with('permissions')->get(), 'permissions' => Permission::all()]); }

    public function simpanIzin(Request $r, Role $role)
    {
        abort_if($role->nama_role === 'admin', 422, 'Hak akses admin tidak dapat diubah.');
        $role->permissions()->sync($r->input('permissions', []));
        return back()->with('sukses', "Hak akses {$role->nama_role} diperbarui.");
    }
}
