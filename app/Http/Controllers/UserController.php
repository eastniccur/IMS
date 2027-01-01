<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    // Display users
    public function index()
    {
        $users = User::with('roles')
            ->orderBy('name')
            ->get();

        return view('users.index', compact('users'));
    }

    // Display creation form
    public function create()
    {
        $roles = Role::where('guard_name', 'web')
            ->whereIn('name', ['Administrator', 'Storekeeper'])
            ->orderBy('name')
            ->get();

        return view('users.create', compact('roles'));
    }

    // Store new user
    public function store(Request $request)
    {
        // Lowercase the email first, so the unique check below
        // also catches the same email typed with capital letters
        $request->merge([
            'email' => strtolower((string) $request->input('email')),
        ]);

        $validated = $request->validate([

            'name' => 'required|string|max:255',

            'email' => 'required|email|max:255|unique:users,email',

            'password' => 'required|string|min:12|confirmed',

            'role' => [
                'required',
                Rule::in(['Administrator', 'Storekeeper']),
            ],

            'is_active' => 'required|boolean',

        ]);

        DB::transaction(function () use ($validated) {

            $user = new User();

            $user->name = $validated['name'];

            $user->email = $validated['email'];

            $user->password = $validated['password'];

            $user->is_active = $validated['is_active'];

            $user->save();

            $user->assignRole($validated['role']);

        });

        return redirect()
            ->route('users.index')
            ->with('success', 'User created successfully.');
    }

    // Display editing form
    public function edit(User $user)
    {
        abort_if(auth()->id() === $user->id, 403);

        $roles = Role::where('guard_name', 'web')
            ->whereIn('name', ['Administrator', 'Storekeeper'])
            ->orderBy('name')
            ->get();

        return view(
            'users.edit',
            compact('user', 'roles')
        );
    }

    // Update user details
    public function update(Request $request, User $user)
    {
        abort_if(auth()->id() === $user->id, 403);

        // Lowercase the email first, so the unique check below
        // also catches the same email typed with capital letters
        $request->merge([
            'email' => strtolower((string) $request->input('email')),
        ]);

        $validated = $request->validate([

            'name' => 'required|string|max:255',

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user),
            ],

            'role' => [
                'required',
                Rule::in(['Administrator', 'Storekeeper']),
            ],

            'is_active' => 'required|boolean',

        ]);

        DB::transaction(function () use ($validated, $user) {

            $user->name = $validated['name'];

            $user->email = $validated['email'];

            if ($user->isDirty('email')) {
                $user->email_verified_at = null;
            }

            $user->is_active = $validated['is_active'];

            if (!$user->is_active) {
                $user->setRememberToken(null);
            }

            $user->save();

            $user->syncRoles([$validated['role']]);

            if (!$user->is_active &&
                config('session.driver') === 'database') {

                DB::table(config('session.table', 'sessions'))
                    ->where('user_id', $user->id)
                    ->delete();
            }

        });

        return redirect()
            ->route('users.index')
            ->with('success', 'User updated successfully.');
    }
}
