<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminUser;
use App\Support\Roles;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Admin > Admin users (Admin role only, from the GoAustriaTours admin): name, email, password, role. Always at least one Admin. */
class UserController extends Controller
{
    public function index(): View
    {
        return view('admin.users.index', ['users' => AdminUser::orderBy('name')->get()]);
    }

    public function create(): View
    {
        return view('admin.users.form', ['user' => new AdminUser(['is_active' => true])]);
    }

    public function edit(AdminUser $user): View
    {
        return view('admin.users.form', ['user' => $user]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = new AdminUser;
        $this->save($request, $user);

        return redirect()->route('admin.users.index')->with('status', 'User added.');
    }

    public function update(Request $request, AdminUser $user): RedirectResponse
    {
        $this->save($request, $user);

        return redirect()->route('admin.users.index')->with('status', 'User saved.');
    }

    protected function save(Request $request, AdminUser $user): void
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', Rule::unique('admin_users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in(array_keys(Roles::ROLES))],
            'password' => [$user->exists ? 'nullable' : 'required', 'string', 'min:12', 'max:200'],
            'is_active' => ['boolean'],
        ]);
        $data['is_active'] = $request->boolean('is_active');
        if (blank($data['password'] ?? null)) {
            unset($data['password']); // keep existing; the model hashes new values
        }
        // Never leave the site without an active Admin (also stops you removing your own Admin role by accident).
        $losingAdmin = $user->exists && $user->isAdmin() && $user->is_active && ($data['role'] !== 'admin' || ! $data['is_active']);
        if ($losingAdmin && AdminUser::where('role', 'admin')->where('is_active', true)->count() <= 1) {
            back()->withInput()->withErrors(['role' => 'This is the only active Admin. Make someone else an Admin first.'])->throwResponse();
        }
        $user->fill($data)->save();
    }

    public function destroy(Request $request, AdminUser $user): RedirectResponse
    {
        if ($user->id === $request->user('admin')->id) {
            return back()->withErrors(['delete' => 'You cannot delete your own account.']);
        }
        if ($user->isAdmin() && AdminUser::where('role', 'admin')->count() <= 1) {
            return back()->withErrors(['delete' => 'You cannot delete the last Admin.']);
        }
        $user->delete();

        return back()->with('status', 'User deleted.');
    }
}
