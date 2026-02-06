<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use Spatie\Permission\Models\Role; // Import Role model

class MenuController extends Controller {
    //Index function
    public function index() {
        $menus = Menu::whereNull('parent_id')->with('submenus')->orderBy('order')->get();
        return view('menus.index', compact('menus'));
    }

    public function create() {
        $menus = Menu::whereNull('parent_id')->get(); // Parent menus
        $roles = Role::all(); // Fetch all available roles
        return view('menus.create', compact('menus', 'roles'));
    }

    public function store(Request $request) {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'icon' => 'nullable|string|max:255',
                'route' => 'nullable|string|max:255',
                'order' => 'nullable|integer',
                'parent_id' => 'nullable|exists:menus,id',
                'roles' => 'nullable|array',
            ]);
    
            $validated['roles'] = json_encode($validated['roles'] ?? []);
    
            $menu = Menu::create([
                'name' => $validated['name'],
                'icon' => $validated['icon'],
                'route' => $validated['route'] ?? '/',
                'order' => $validated['order'] ?? 0,
                'parent_id' => $validated['parent_id'] ?: null,
                'status' => 1,
                'roles' => $validated['roles'],
            ]);
    
            return redirect()->route('menus.index')->with('success', 'Menu created successfully.');
        } catch (Exception $e) {
            return back()->with('error', 'Something went wrong!');
        }
    }

    public function edit(Menu $menu) {
        $menus = Menu::whereNull('parent_id')->get(); // Parent menus
        $roles = Role::all(); // Fetch all available roles
        $selectedRoles = json_decode($menu->roles, true) ?? []; // Decode stored roles

        return view('menus.edit', compact('menu', 'menus', 'roles', 'selectedRoles'));
    }

    public function update(Request $request, Menu $menu) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'route' => 'nullable|string|max:255',
            'icon' => 'nullable|string|max:255',
            'order' => 'nullable|integer',
            'parent_id' => 'nullable|exists:menus,id',
            'roles' => 'nullable|array',
        ]);
    
        // Ensure roles is JSON-encoded
        $validated['roles'] = json_encode($validated['roles'] ?? []);
    
        // Perform update manually
        $menu->name = $validated['name'];
        $menu->icon = $validated['icon'];
        $menu->route = $validated['route'] ?? '/';
        $menu->order = $validated['order'] ?? 0;
        $menu->parent_id = $validated['parent_id'] ?: null;
        $menu->status = 1;
        $menu->roles = $validated['roles'];
        $menu->save();

        return redirect()->route('menus.index')->with('success', 'Menu updated successfully!');
    }

    public function destroy(Menu $menu) {
        $menu->delete();
        return redirect()->route('menus.index')->with('success', 'Menu deleted successfully!');
    }
}



