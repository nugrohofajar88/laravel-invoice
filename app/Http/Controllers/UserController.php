<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Groups;
use App\Models\Offices;
use App\Models\UserGroups;
use Illuminate\Support\Arr;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    private $access = [];

    public function __construct()
    {
        set_parent_url('user');
        $this->access = build_access('user');
    }

    public function index()
    {
        $data = [
            "title" => "User",
            "users" => (is_admin()) ?
                User::with('office')->with('group')->where("active", 1)->get() : (is_center_admin() ?
                    User::excludeAdministrator()->with('office')->with('group')->where("active", 1)->get() :
                    User::excludeAdministrator()->with('office')->with('group')->where("active", 1)->where('id_office', '=', Auth::user()->id_office)->get()),
            "allowed" => $this->access
        ];

        if (!is_admin() && !is_center_admin() && !is_branch_admin())
            return redirect()->route('userEdit', Auth::user()->id);

        return view('admin.user.index', $data);
    }

    public function create()
    {
        $data = [
            "title" => "Tambah User",
            "offices" => Offices::notDeleted()->orderBy('name', 'asc')->get(),
            "groups" => Groups::orderBy('name', 'asc')->get(),
            "allowed" => $this->access
        ];

        return view('admin.user.create', $data);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|unique:users,username',
            'password' => 'required|string',
            'id_office' => 'required|exists:offices,id',
            'group_id' => 'required|exists:groups,id',
        ], [
            'name.required' => 'Nama harus diisi',
            'username.required' => 'Username harus diisi',
            'username.unique' => 'Username sudah terdaftar',
            'password.required' => 'Password harus diisi',
            'id_office.required' => 'Kantor Cabang harus dipilih',
            'group_id.required' => 'Posisi harus dipilih',
        ]);

        try {

            $user = new User();
            $user->first_name = $validated['name'];
            $user->username = $validated['username'];
            $user->password = Hash::make($validated['password']); //bcrypt($validated['password']);
            $user->id_office = $validated['id_office'];
            $user->active = 1;
            $user->ip_address = $request->ip();
            $user->created_on = Carbon::now()->timestamp;
            $user->email = "";
            $user->save();

            $userGroup = new UserGroups();
            $userGroup->user_id = $user->id;
            $userGroup->group_id = $validated['group_id'];
            $userGroup->save();

            return redirect()->route('user.index')->with('success', 'User berhasil ditambahkan.');
        } catch (\Exception  $e) {
            Log::error('Gagal menambah user: ' . $e->getMessage());
            return back()->with('error', 'Gagal menambah user. Silakan coba lagi.');
        }
    }

    public function edit($id)
    {
        $data = [
            "title" => "Edit User",
            "offices" => Offices::notDeleted()->orderBy('name', 'asc')->get(),
            "groups" => Groups::orderBy('name', 'asc')->get(),
            "user" => User::with('group')->findOrFail($id),
            "allowed" => $this->access
        ];

        return view('admin.user.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|unique:users,username,' . $id,
            'id_office' => 'required|exists:offices,id',
            'group_id' => 'required|exists:groups,id',
        ], [
            'name.required' => 'Nama harus diisi',
            'username.required' => 'Username harus diisi',
            'username.unique' => 'Username sudah terdaftar',
            'id_office.required' => 'Kantor Cabang harus dipilih',
            'group_id.required' => 'Posisi harus dipilih',
        ]);

        try {
            $user = User::findOrFail($id);
            $user->first_name = $validated['name'];
            $user->username = $validated['username'];
            $user->id_office = $validated['id_office'];

            if ($request->filled('password')) {
                $user->password = Hash::make($request->input('password'));
            }

            $user->save();

            $userGroup = UserGroups::where('user_id', $user->id)->first();
            if ($userGroup) {
                $userGroup->group_id = $validated['group_id'];
                $userGroup->save();
            }

            return redirect()->route('user.index')->with('success', 'User berhasil diperbarui.');
        } catch (\Exception  $e) {
            Log::error('Gagal mengupdate user: ' . $e->getMessage());
            return back()->with('error', 'Gagal mengupdate user. Silakan coba lagi.');
        }
    }

    public function destroy($id)
    {
        try {
            $userGroup = UserGroups::where('user_id', $id)->first();
            if ($userGroup) {
                $userGroup->delete();
            }
            $user = User::find($id);
            if ($user) {
                $user->delete();
            }

            return response()->json(['error' => true]);
        } catch (\Exception $e) {
            Log::error('Gagal menghapus sales: ' . $e->getMessage());
        }
    }
}
