<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index()
    {
        return view('admin.users.index', ['users' => User::orderBy('name')->get()]);
    }

    public function create()
    {
        return view('admin.users.form', ['user' => new User]);
    }

    public function store(Request $request)
    {
        $this->save($request, new User);

        return redirect()->route('admin.users.index')->with('ok', 'Akun admin ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('admin.users.form', ['user' => $user]);
    }

    public function update(Request $request, User $user)
    {
        $this->save($request, $user);

        return redirect()->route('admin.users.index')->with('ok', 'Akun disimpan.');
    }

    public function destroy(Request $request, User $user)
    {
        // Karena tidak bisa menghapus diri sendiri, minimal selalu ada satu admin.
        if ($user->is($request->user())) {
            return back()->withErrors(['user' => 'Anda tidak bisa menghapus akun yang sedang dipakai.']);
        }
        $user->delete();

        return back()->with('ok', 'Akun dihapus.');
    }

    private function save(Request $request, User $user): void
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users')->ignore($user)],
            'password' => [$user->exists ? 'nullable' : 'required', 'confirmed', Password::min(10)],
        ]);

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->role = User::ROLE_ADMIN;
        if (! empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }
        $user->save();
    }
}
