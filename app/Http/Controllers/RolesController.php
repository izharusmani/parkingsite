<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\Menu;

class RolesController extends Controller
{
    public function index(Request $request)
    {
        $query = Role::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $roles = $query->with('permissions')->paginate(20)->appends($request->query());

        return view('roles.index', compact('roles'));
    }

    public function create()
    {
        $permissions = Permission::all();
        $menus = Menu::whereNull('parent_id')->with('submenus')->orderBy('order')->get();
        return view('roles.create', compact('permissions', 'menus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:roles', 
            'permissions' => 'array',
            'menus' => 'nullable|array',
        ]);

        $role = Role::create([
            'name' => $request->name,
            'menu_ids' => json_encode($request->menus ?? []),
        ]);
        $role->syncPermissions($request->permissions);

        return redirect()->route('roles.index')->with('success', 'Role created successfully.');
    }

    public function edit($id)
    {
        $role = Role::findOrFail($id);
        $permissions = Permission::all();
        $rolePermissions = $role->permissions->pluck('name')->toArray(); 

        $menus = Menu::whereNull('parent_id')->with('submenus')->orderBy('order')->get();
        $roleMenus = json_decode($role->menu_ids, true) ?? [];

        return view('roles.edit', compact('role', 'permissions', 'rolePermissions', 'menus', 'roleMenus'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|unique:roles,name,' . $id, 
            'permissions' => 'array',
            'menus' => 'nullable|array',
        ]);

        $role = Role::findOrFail($id);
        $role->update([
            'name' => $request->name,
            'menu_ids' => json_encode($request->menus ?? []),
        ]);
        $role->syncPermissions($request->permissions);

        return redirect()->route('roles.index')->with('success', 'Role updated successfully.');
    }

    public function destroy($id)
    {
        $role = Role::findOrFail($id);
        $role->delete();

        return redirect()->route('roles.index')->with('success', 'Role deleted successfully.');
    }

}
