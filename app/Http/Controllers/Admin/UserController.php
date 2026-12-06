<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(): View
    {
        return view('admin.users.index', ['users' => User::query()->orderBy('id')->get(['id', 'name', 'email', 'phone', 'role'])]);
    }

    public function create(): View
    {
        return view('admin.users.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());

        User::create($data + ['role' => 'user']);

        return redirect()->route('admin.users.index')->with('status', 'User Added Successfully');
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', ['user' => $user]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate($this->rules($user->id, passwordRequired: false) + [
            'role' => ['required', Rule::in(['admin', 'user'])],
        ]);

        // An empty password keeps the current one
        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }
        unset($data['password_confirmation']);

        $user->update($data);

        return redirect()->route('admin.users.edit', $user)->with('status', 'User Updated Successfully');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        // Guard against an admin locking themselves out
        if ($request->user()->is($user)) {
            return redirect()->route('admin.users.index')->with('status', 'You cannot delete your own account.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('status', 'User Deleted Successfully');
    }

    private function rules(?int $ignoreId = null, bool $passwordRequired = true): array
    {
        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('users', 'name')->ignore($ignoreId)],
            'phone' => ['required', 'string', 'max:30', Rule::unique('users', 'phone')->ignore($ignoreId)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($ignoreId)],
            'password' => [$passwordRequired ? 'required' : 'nullable', 'string', 'min:8', 'confirmed'],
        ];
    }
}
