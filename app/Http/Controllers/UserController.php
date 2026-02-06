<?php

namespace App\Http\Controllers;

use App\User;
use App\Models\Role;
use App\Http\Requests\UserRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;


class UserController extends Controller
{
    /**
     * Display a listing of the users
     *
     * @param  \App\User  $model
     * @return \Illuminate\View\View
     */
    public function index(User $model)
    {
        $query = $model->query();

        // Search by name or email
        if (request()->has('search') && !empty(request()->search)) {
            $search = request()->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by role
        if (request()->has('role_id') && !empty(request()->role_id)) {
            $roleId = request()->role_id;
            $query->whereHas('roles', function ($q) use ($roleId) {
                $q->where('id', $roleId);
            });
        }

        $users = $query->paginate(20)->appends(request()->query()); // Important to append filters to pagination links
        $roles = \Spatie\Permission\Models\Role::all();

        return view('users.index', compact('users', 'roles'));
    }

    /**
     * Show the form for creating a new user
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        $roles = Role::all();
        return view('users.create', compact('roles'));
    }

    /**
     * Store a newly created user in storage
     *
     * @param  \App\Http\Requests\UserRequest  $request
     * @param  \App\User  $model
     * @return \Illuminate\Http\RedirectResponse
     */
    // public function store(UserRequest $request, User $model)
    // {
    //     $model->create($request->merge(['password' => Hash::make($request->get('password'))])->all());

    //     return redirect()->route('user.index')->withStatus(__('User successfully created.'));
    // }

    public function store(UserRequest $request, User $model)
    {
        $request->validate([
            'role_id' => 'required|exists:roles,id',
        ]);

        // No need to manually hash the password
        $user = $model->create($request->all());

        // Assign the role to the user
        $role = \Spatie\Permission\Models\Role::find($request->role_id);
        if ($role) {
            $user->assignRole($role->name);
        }

        return redirect()->route('user.index')->withStatus(__('User successfully created.'));
    }

    /**
     * Show the form for editing the specified user
     *
     * @param  \App\User  $user
     * @return \Illuminate\View\View
     */
    public function edit(User $user)
    {
        $roles = Role::all();
        return view('users.edit', compact('user', 'roles'));
    }

    /**
     * Update the specified user in storage
     *
     * @param  \App\Http\Requests\UserRequest  $request
     * @param  \App\User  $user
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(UserRequest $request, User $user)
    {
        $request->validate([
            'role_id' => 'required|exists:roles,id',
        ]);

        // Update user attributes
        $data = $request->all();

        // If password is not filled, remove it so it doesn't overwrite with null
        if (!$request->filled('password')) {
            unset($data['password']);
        }

        // Update user data — model mutator will hash password automatically
        $user->update($data);

        // Sync roles
        $role = \Spatie\Permission\Models\Role::find($request->role_id);
        if ($role) {
            $user->syncRoles([$role->name]);
        }

        return redirect()->route('user.index')->withStatus(__('User successfully updated.'));
    }


    // public function update(UserRequest $request, User  $user)
    // {
    //     $request->validate([
    //         'role_id' => 'required|exists:roles,id',
    //     ]);

    //     // Prepare the data for update
    //     $updateData = [
    //         'role_id' => $request->role_id,
    //     ];

    //     // If password is provided, hash and update it
    //     if ($request->filled('password')) {
    //         $updateData['password'] = Hash::make($request->password);
    //     }

    //     // Update the user record
    //     $user->update($updateData);

    //     // $user->update(
    //     //     $request->merge(['password' => Hash::make($request->get('password'))])
    //     //         ->except(
    //     //             [$request->get('password') ? '' : 'password']
    //     //         )
    //     // );

    //     return redirect()->route('user.index')->withStatus(__('User successfully updated.'));
    // }

    /**
     * Remove the specified user from storage
     *
     * @param  \App\User  $user
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(User  $user)
    {
        $user->delete();

        return redirect()->route('user.index')->withStatus(__('User successfully deleted.'));
    }
    public function pp()
    {
        return view('pp.index', ['pp' => null]);
    }
}
